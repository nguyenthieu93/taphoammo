<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\OrderCompletionService;
use App\Enums\OrderStatusEnum;
use App\Models\Ticket;
use App\Models\Order;
use App\Http\Requests\StoreTicketRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        
        // Sử dụng static method từ Model
        $categories = Ticket::getCategories();
            
        return view('user.ticket.index', compact('tickets', 'categories'));
    }

    public function store(StoreTicketRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        
        // Xử lý upload files
        if ($request->hasFile('attachments_file')) {
            $filePaths = [];
            foreach ($request->file('attachments_file') as $file) {
                $path = $file->store('tickets/attachments', 'public');
                $filePaths[] = $path;
            }
            $data['attachments_file'] = $filePaths;
        }
        
        // Xử lý khiếu nại đơn hàng
        if ($request->order_id) {
            $order = Order::findOrFail($request->order_id);
            
            // Kiểm tra quyền sở hữu đơn hàng
            if ($order->user_id !== auth()->id()) {
                return redirect()
                    ->back()
                    ->with('error', 'Bạn không có quyền khiếu nại đơn hàng này!');
            }
            
            // Kiểm tra trạng thái đơn hàng
            if (in_array($order->status, [OrderStatusEnum::PENDING, OrderStatusEnum::PROCESSING])) {
                return redirect()
                    ->back()
                    ->with('error', 'Không thể khiếu nại đơn hàng đã hoàn thành!');
            }
            
            // Kiểm tra thời hạn khiếu nại
            if ($order->expired_at && $order->expired_at->isPast()) {
                return redirect()
                    ->back()
                    ->with('error', 'Đơn hàng đã hết hạn khiếu nại!');
            }
            
            // Tạo ticket
            Ticket::create($data);
            
            // Gia hạn thêm 24h
            $order->update([
                'expired_at' => $order->expired_at->addHours(24)
            ]);
            
            return redirect()
                ->route('user.orders.index')
                ->with('success', 'Gửi khiếu nại thành công! Đơn hàng đã được gia hạn thêm 24h. Chúng tôi sẽ xem xét và phản hồi sớm nhất.');
        }
        
        // Ticket thông thường (không liên quan đơn hàng)
        Ticket::create($data);
        
        return redirect()
            ->route('ticket')
            ->with('success', 'Gửi ticket thành công! Chúng tôi sẽ phản hồi sớm nhất.');
    }

    public function show(Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            abort(403, 'Bạn không có quyền xem ticket này');
        }
        
        return view('user.ticket.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) {
            abort(403);
        }

        if ($ticket->status === 'cancel') {
            return back()->with('error', 'Ticket đã đóng, không thể trả lời!');
        }

        $validated = $request->validate([
            'content' => 'required|string',
        ], [
            'content.required' => 'Nội dung trả lời không được bỏ trống',
        ]);

        $ticket->addReply(auth()->id(), 'user', $validated['content']);

        return back()->with('success', 'Đã gửi phản hồi!');
    }

    public function cancel(Ticket $ticket)
    {
        $user = auth()->user();
        
        // Kiểm tra quyền
        if ($ticket->user_id !== $user->id) {
            return redirect()
                ->back()
                ->with('error', 'Chỉ người tạo ticket mới có quyền đóng ticket này!');
        }
        
        // Kiểm tra đã đóng chưa
        if ($ticket->status === 'cancel') {
            return redirect()
                ->back()
                ->with('error', 'Ticket đã được đóng trước đó!');
        }
        
        try {
            DB::beginTransaction();
            
            // Đóng ticket
            $ticket->status = 'cancel';
            $ticket->save();
            
            $ticket->addReply(
                $user->id,
                'user',
                '✅ Ticket đã được đóng bởi người tạo.'
            );
            
            // Tự động hoàn thành đơn nếu đang processing
            if ($ticket->order && $ticket->order->status === OrderStatusEnum::PROCESSING) {
                $orderService = app(OrderCompletionService::class);
                $orderService->complete($ticket->order);
                
                $ticket->addReply(
                    $user->id,
                    'system',
                    '🎉 Đơn hàng đã được tự động hoàn thành do đóng ticket.'
                );
            }
            
            DB::commit();
            
            return redirect()
                ->back()
                ->with('success', 'Đã đóng ticket thành công!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Cancel ticket failed', [
                'ticket_id' => $ticket->id,
                'error' => $e->getMessage(),
            ]);
            
            return redirect()
                ->back()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function escalate(Request $request, Ticket $ticket)
    {
        $user = auth()->user();
        
        // Kiểm tra quyền: User phải là chủ ticket HOẶC Seller của order
        $isOwner = $ticket->user_id === $user->id;
        $isSeller = $ticket->order && (
            $ticket->order->seller_id === $user->id || 
            $ticket->order->shop_id === optional($user->shop)->id
        );
        
        if (!$isOwner && !$isSeller) {
            return response()->json([
                'message' => 'Bạn không có quyền thực hiện hành động này'
            ], 403);
        }
    
        // Kiểm tra đã escalate chưa
        if ($ticket->escalated) {
            return response()->json([
                'message' => 'Ticket này đã được chuyển lên Admin xử lý!'
            ], 400);
        }
        
        // Cập nhật trạng thái escalated
        $ticket->update([
            'escalated' => true,
            'escalated_at' => now(),
            'escalated_by' => $user->id,
        ]);
        
        // Xác định user_type
        $userType = $isSeller ? 'seller' : 'user';
        
        // Thêm reply ghi nhận
        $ticket->addReply(
            $user->id, 
            $userType, 
            '🔔 Đã yêu cầu Admin hỗ trợ để giải quyết vấn đề.'
        );
        
        return response()->json([
            'message' => 'Đã gửi yêu cầu hỗ trợ đến Admin'
        ], 200);
    }

    public function getRepliesWithUserAttribute()
    {
        if (empty($this->replies)) {
            return [];
        }

        // Lấy tất cả user một lần để tránh N+1
        $userIds = array_unique(array_column($this->replies, 'user_id'));
        $users = \App\Models\User::whereIn('id', $userIds)->get()->keyBy('id');

        return collect($this->replies)->map(function ($reply) use ($users) {
            $user = $users->get($reply['user_id']);
            return [
                'user_id' => $reply['user_id'],
                'user_type' => $reply['user_type'] ?? 'user', // ✅ Thêm fallback
                'user_name' => $user->name ?? 'Người dùng đã xóa',
                'content' => $reply['content'],
                'created_at' => Carbon::parse($reply['created_at']),
            ];
        });
    }
}