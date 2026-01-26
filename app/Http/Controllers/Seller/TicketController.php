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