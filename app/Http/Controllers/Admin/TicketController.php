<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use \App\Helpers\CommonHelper;
use \App\Enums\TransactionTypeEnum;
use App\Services\OrderCompletionService;
use \App\Events\WalletTransactionCreatedEvent;
use App\Enums\OrderStatusEnum;
use App\Models\Ticket;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['user', 'order', 'order.product'])
            ->latest();
        
        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Lọc theo category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        // Lọc theo escalated
        if ($request->filled('escalated')) {
            $query->where('escalated', $request->escalated === '1');
        }
        
        // Lọc theo order_id
        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }
        
        $tickets = $query->paginate(20);
        
        $categories = Ticket::getCategories();
        $statuses = Ticket::getStatuses();
            
        return view('admin.ticket.index', compact('tickets', 'categories', 'statuses'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['user', 'order', 'order.product', 'escalatedBy']);
        return view('admin.ticket.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:5000',
        ], [
            'content.required' => 'Nội dung phản hồi không được bỏ trống',
            'content.max' => 'Nội dung không được vượt quá 5000 ký tự',
        ]);

        $ticket->addReply(auth()->id(), 'admin', $validated['content']);

        return back()->with('success', 'Đã gửi phản hồi thành công!');
    }

    public function close(Ticket $ticket)
    {
        if ($ticket->status === 'cancel') {
            return back()->with('error', 'Ticket đã được đóng trước đó!');
        }

        try {
            DB::beginTransaction();

            // Đóng ticket
            $ticket->update(['status' => 'cancel']);
            
            // Thêm log vào replies
            if($ticket->order)
            {
                $message = '✅ Admin đã đóng ticket này. Người bán không vi phạm - Đơn hàng được đánh dấu hoàn thành.';
            }
            else {
                $message = '✅ Vấn đề đã giải quyết xong. Ticket được đóng lại.';
            }
            $ticket->addReply(
                auth()->guard('admin')->id(), 
                'admin', 
                $message
            );

            // ✅ Sử dụng OrderCompletionService để hoàn thành đơn hàng
            if ($ticket->order && $ticket->order->status === OrderStatusEnum::PROCESSING) {
                $orderService = app(OrderCompletionService::class);
                $orderService->complete($ticket->order);
            }

            DB::commit();
            
            CommonHelper::flashSuccess('Đã đóng ticket thành công!');
            return back();

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Admin close ticket failed', [
                'ticket_id' => $ticket->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Chấp nhận khiếu nại - Buyer thắng
     * Hoàn tiền cho người mua
     */
    public function completed(Ticket $ticket)
    {
        // Kiểm tra trạng thái ticket
        if ($ticket->status === 'cancel') {
            return back()->with('error', 'Ticket đã đóng, không thể chấp nhận khiếu nại!');
        }
        
        if ($ticket->status === 'completed') {
            return back()->with('error', 'Ticket đã được xử lý trước đó!');
        }
        
        // Kiểm tra đơn hàng liên quan
        if (!$ticket->order) {
            return back()->with('error', 'Không tìm thấy đơn hàng liên quan!');
        }
        
        $order = $ticket->order;
        
        // Kiểm tra trạng thái đơn hàng
        if ($order->status === OrderStatusEnum::REFUNDED) {
            return back()->with('error', 'Đơn hàng đã được hoàn tiền trước đó!');
        }
        
        try {
            DB::beginTransaction();
            
            // 1. Cập nhật trạng thái ticket
            $ticket->addReply(
                auth()->guard('admin')->id(),
                'admin',
                '💰 Admin đã chấp nhận khiếu nại. Đã hoàn tiền ' . number_format($refundAmount, 0, ',', '.') . 'đ cho người mua.'
            );

            $ticket->update([
                'status' => 'completed',
            ]);
            
            // 2. Hoàn tiền vào ví người mua
            $buyer = $order->user;
            $refundAmount = $order->amount;
            
            // Lock wallet để tránh race condition
            $wallet = $buyer->wallet()->lockForUpdate()->first();
            if (!$wallet) {
                throw new \Exception('Không tìm thấy ví người mua');
            }
            
            $wallet->balance += $refundAmount;
            $wallet->save();
            
            // 3. Ghi log giao dịch hoàn tiền
            $transaction = Transaction::create([
                'transaction_hash' => CommonHelper::generateTransactionHash(),
                'user_id' => $buyer->id,
                'transaction_type' => TransactionTypeEnum::REFUND,
                'amount' => $refundAmount,
                'note' => "Hoàn tiền đơn hàng #{$order->id} - Admin chấp nhận khiếu nại",
                'status' => Transaction::$STATUS_SUCCESS,
            ]);
            
            // 4. Dispatch event
            WalletTransactionCreatedEvent::dispatch($transaction);
            
            // 5. Cập nhật trạng thái đơn hàng
            $order->update([
                'status' => OrderStatusEnum::REFUNDED,
            ]);
            
            // 6. Cập nhật lại số lượng bán và kho hàng sản phẩm
            $product = $order->product;
            if ($product) {
                $product->sold = max(0, $product->sold - $order->quantity);
                $product->stock += $order->quantity;
                $product->save();
                
                Log::info("Product #{$product->id} stock updated after admin refund", [
                    'stock' => $product->stock,
                    'sold' => $product->sold,
                ]);
            }
            
            
            DB::commit();
            
            Log::info("Admin completed ticket refund successfully", [
                'ticket_id' => $ticket->id,
                'order_id' => $order->id,
                'buyer_id' => $buyer->id,
                'refund_amount' => $refundAmount,
                'wallet_balance' => $wallet->balance,
            ]);
            
            CommonHelper::flashSuccess('Đã chấp nhận khiếu nại và hoàn tiền ' . number_format($refundAmount, 0, ',', '.') . 'đ cho khách hàng!');
            return back();
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Admin complete ticket refund failed', [
                'ticket_id' => $ticket->id,
                'order_id' => $order->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()->with('error', 'Có lỗi xảy ra khi xử lý hoàn tiền: ' . $e->getMessage());
        }
    }


}