<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Danh sách tickets của seller
     */
    public function index(Request $request)
    {
        $seller = auth()->user();
        
        $tickets = Ticket::whereHas('order', function($query) use ($seller) {
            $query->where('seller_id', $seller->id)
                  ->orWhere('shop_id', $seller->shop_id);
        })
        ->with(['user', 'order', 'order.product'])
        ->when($request->status, function($query, $status) {
            $query->where('status', $status);
        })
        ->when($request->order_id, function($query, $orderId) {
            $query->where('order_id', $orderId);
        })
        ->latest()
        ->paginate(20);
        
        $categories = Ticket::getCategories();
        $statuses = Ticket::getStatuses();
        
        return view('seller.tickets.index', compact('tickets', 'categories', 'statuses'));
    }

    /**
     * Chi tiết ticket
     */
    public function show(Ticket $ticket)
    {
        $seller = auth()->user();
        
        // Kiểm tra quyền: phải là seller của order hoặc chủ shop
        if ($ticket->order->seller_id !== $seller->id && 
            $ticket->order->shop_id !== $seller->shop_id) {
            abort(403, 'Bạn không có quyền xem ticket này');
        }
        
        // Load relationships
        $ticket->load(['user', 'order', 'order.product']);
        
        return view('seller.tickets.show', compact('ticket'));
    }

    /**
     * Trả lời ticket
     */
    public function reply(Request $request, Ticket $ticket)
    {
        $seller = auth()->user();
        
        // Kiểm tra quyền
        if ($ticket->order->seller_id !== $seller->id && 
            $ticket->order->shop_id !== $seller->shop_id) {
            abort(403, 'Bạn không có quyền trả lời ticket này');
        }

        if ($ticket->status === 'cancel') {
            return back()->with('error', 'Ticket đã đóng, không thể trả lời!');
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ], [
            'content.required' => 'Nội dung trả lời không được bỏ trống',
            'content.max' => 'Nội dung không được vượt quá 1000 ký tự',
        ]);

        // Thêm reply với user_type = 'seller'
        $ticket->addReply($seller->id, 'seller', $validated['content']);
        
        return back()->with('success', 'Đã gửi phản hồi thành công!');
    }

    /**
     * Chấp nhận khiếu nại và hoàn tiền cho khách hàng
     */
    public function completed(Ticket $ticket)
    {
        $seller = auth()->user();
        
        // Kiểm tra quyền
        if ($ticket->order->seller_id !== $seller->id && 
            $ticket->order->shop_id !== $seller->shop_id) {
            return redirect()
                ->back()
                ->with('error', 'Bạn không có quyền thực hiện hành động này!');
        }
        
        // Kiểm tra trạng thái ticket
        if ($ticket->status === 'cancel') {
            return redirect()
                ->back()
                ->with('error', 'Ticket đã đóng, không thể chấp nhận khiếu nại!');
        }
        
        if ($ticket->status === 'completed') {
            return redirect()
                ->back()
                ->with('error', 'Ticket đã được xử lý trước đó!');
        }
        
        // Kiểm tra đơn hàng liên quan
        if (!$ticket->order) {
            return redirect()
                ->back()
                ->with('error', 'Không tìm thấy đơn hàng liên quan!');
        }
        
        $order = $ticket->order;
        
        // Kiểm tra trạng thái đơn hàng
        if ($order->status === OrderStatusEnum::REFUNDED) {
            return redirect()
                ->back()
                ->with('error', 'Đơn hàng đã được hoàn tiền trước đó!');
        }
        
        try {
            DB::beginTransaction();
            
            // Lấy thông tin trước
            $buyer = $order->user;
            $refundAmount = $order->amount;
            
            // 1. Thêm reply thông báo
            $ticket->addReply(
                $seller->id,
                'seller',
                'Đã hoàn tiền ' . number_format($refundAmount, 0, ',', '.') . 'đ cho người mua.'
            );
            
            // 2. Cập nhật trạng thái ticket
            $ticket->update([
                'status' => 'completed',
            ]);
            
            // 3. Hoàn tiền vào ví người mua
            // Lock wallet để tránh race condition
            $wallet = $buyer->wallet()->lockForUpdate()->first();
            if (!$wallet) {
                throw new \Exception('Không tìm thấy ví người mua');
            }
            
            $wallet->balance += $refundAmount;
            $wallet->save();
            
            // 4. Ghi log giao dịch hoàn tiền
            $transaction = Transaction::create([
                'transaction_hash' => \App\Helpers\CommonHelper::generateTransactionHash(),
                'user_id' => $buyer->id,
                'transaction_type' => \App\Enums\TransactionTypeEnum::REFUND,
                'amount' => $refundAmount,
                'note' => "Hoàn tiền đơn hàng #{$order->id} - Shop chấp nhận khiếu nại",
                'status' => Transaction::$STATUS_SUCCESS,
            ]);
            
            // 5. Dispatch event
            \App\Events\WalletTransactionCreatedEvent::dispatch($transaction);
            
            // 6. Cập nhật trạng thái đơn hàng
            $order->update([
                'status' => OrderStatusEnum::REFUNDED,
            ]);
            
            // 7. Cập nhật lại số lượng bán và kho hàng sản phẩm
            $product = $order->product;
            if ($product) {
                $product->sold = max(0, $product->sold - $order->quantity);
                $product->stock += $order->quantity;
                $product->save();
                
                Log::info("Product #{$product->id} stock updated after seller refund", [
                    'stock' => $product->stock,
                    'sold' => $product->sold,
                ]);
            }
            
            DB::commit();
            
            Log::info("Seller completed ticket refund successfully", [
                'ticket_id' => $ticket->id,
                'order_id' => $order->id,
                'seller_id' => $seller->id,
                'buyer_id' => $buyer->id,
                'refund_amount' => $refundAmount,
                'wallet_balance' => $wallet->balance,
            ]);
            
            return redirect()
                ->back()
                ->with('success', 'Đã chấp nhận khiếu nại và hoàn tiền ' . number_format($refundAmount, 0, ',', '.') . 'đ cho khách hàng!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Seller accept complaint failed', [
                'ticket_id' => $ticket->id,
                'order_id' => $order->id,
                'seller_id' => $seller->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return redirect()
                ->back()
                ->with('error', 'Có lỗi xảy ra khi xử lý hoàn tiền: ' . $e->getMessage());
        }
    }

    /**
     * Yêu cầu Admin hỗ trợ (escalate)
     */
    public function escalate(Request $request, Ticket $ticket)
    {
        $seller = auth()->user();
        
        // Kiểm tra quyền
        if ($ticket->order->seller_id !== $seller->id && 
            $ticket->order->shop_id !== $seller->shop_id) {
            abort(403, 'Bạn không có quyền thực hiện hành động này');
        }

        // Kiểm tra đã escalate chưa
        if ($ticket->escalated) {
            return back()->with('error', 'Ticket này đã được chuyển lên Admin xử lý!');
        }
        
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ], [
            'reason.required' => 'Vui lòng nhập lý do cần Admin hỗ trợ',
            'reason.max' => 'Lý do không được vượt quá 500 ký tự',
        ]);
        
        // Cập nhật trạng thái escalated
        $ticket->update([
            'escalated' => true,
            'escalated_at' => now(),
            'escalated_by' => $seller->id,
        ]);
        
        // Thêm reply ghi nhận
        $ticket->addReply(
            $seller->id, 
            'seller', 
            '🔔 Đã yêu cầu Admin hỗ trợ. Lý do: ' . $validated['reason']
        );
        
        return redirect()->back()->with('success', 'Đã gửi yêu cầu hỗ trợ đến Admin. Vui lòng chờ phản hồi.');
    }
}