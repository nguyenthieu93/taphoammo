<?php

namespace App\Jobs;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncExpiredTicket implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 30;
    public $backoff = [10, 30, 60];
    
    public function __construct(public int $ticketId)
    {
        $this->onQueue('sync_expired_ticket');
    }

    public function handle(): void
    {
        $ticket = Ticket::with(['order.product', 'order.user'])->find($this->ticketId);

        if (!$this->validateTicket($ticket)) {
            return;
        }

        $order = $ticket->order;
        $buyer = $order->user;

        try {
            // 1. Cập nhật ticket
            $ticket->update(['status' => 'completed']);

            $adminId = \App\Models\Admin::where('id', 1)->first()->id ?? 1;

            $ticket->addReply(
                $adminId,
                'admin',
                'Hệ thống tự động hoàn tiền cho người mua, do Shop không phản hồi trong 24h. Số tiền ' . 
                number_format($order->amount, 0, ',', '.') . ' VNĐ đã được hoàn vào ví người mua.'
            );
            $refunded = $order->refund();

            Log::info("Ticket #{$this->ticketId} xử lý thành công");

        } catch (\Exception $e) {
            Log::error("Ticket #{$this->ticketId} lỗi: " . $e->getMessage());
            throw $e;
        }
    }

    private function validateTicket(?Ticket $ticket): bool
    {
        if (!$ticket) {
            Log::info("Ticket #{$this->ticketId} không tồn tại");
            return false;
        }

        if ($ticket->status !== 'pending') {
            Log::info("Ticket #{$this->ticketId} status: {$ticket->status}");
            return false;
        }

        if ($ticket->escalated) {
            Log::info("Ticket #{$this->ticketId} đã escalate");
            return false;
        }

        if (!$ticket->order || !$ticket->order->canRefund()) {
            Log::info("Order không thể refund");
            return false;
        }

        return true;
    }

    public function failed(\Throwable $exception): void
    {
        Log::error("Ticket #{$this->ticketId} failed: " . $exception->getMessage());
    }
}