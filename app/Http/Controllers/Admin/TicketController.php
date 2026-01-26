<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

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
            $query->where('escalated', $request->escalated === 'yes');
        }
        
        // Lọc theo order_id
        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }
        
        // Tìm kiếm theo tiêu đề
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function($userQuery) use ($request) {
                      $userQuery->where('name', 'like', '%' . $request->search . '%');
                  });
            });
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

        $ticket->update(['status' => 'cancel']);
        
        // Thêm log vào replies
        $ticket->addReply(
            auth()->id(), 
            'admin', 
            '🔒 Admin đã đóng ticket này.'
        );
        
        return back()->with('success', 'Đã đóng ticket thành công!');
    }

    public function reopen(Ticket $ticket)
    {
        if ($ticket->status !== 'cancel') {
            return back()->with('error', 'Chỉ có thể mở lại ticket đã đóng!');
        }

        $ticket->update([
            'status' => 'pending',
            'escalated' => false,
        ]);
        
        // Thêm log vào replies
        $ticket->addReply(
            auth()->id(), 
            'admin', 
            '🔓 Admin đã mở lại ticket này.'
        );
        
        return back()->with('success', 'Đã mở lại ticket thành công!');
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', Ticket::getStatusKeys()),
        ]);

        $oldStatus = $ticket->status;
        $ticket->update(['status' => $validated['status']]);
        
        $statusName = Ticket::getStatuses()[$validated['status']];
        
        $ticket->addReply(
            auth()->id(), 
            'admin', 
            "📝 Admin đã thay đổi trạng thái từ '{$oldStatus}' sang '{$statusName}'."
        );
        
        return back()->with('success', 'Đã cập nhật trạng thái!');
    }

    public function resolveEscalation(Ticket $ticket)
    {
        if (!$ticket->escalated) {
            return back()->with('error', 'Ticket này không được yêu cầu hỗ trợ!');
        }

        $ticket->update([
            'escalated' => false,
            'escalated_at' => null,
            'escalated_by' => null,
        ]);
        
        $ticket->addReply(
            auth()->id(), 
            'admin', 
            '✅ Admin đã giải quyết yêu cầu hỗ trợ.'
        );
        
        return back()->with('success', 'Đã giải quyết yêu cầu hỗ trợ!');
    }
}