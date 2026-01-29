<?php

namespace App\Jobs;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ScanExpiredTickets implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 120; // ✅ 2 phút - đủ cho hàng ngàn tickets
    public $maxExceptions = 3; // ✅ Fail sau 3 exceptions

    public function __construct()
    {
        $this->onQueue('scan_expired_ticket');
    }

    public function handle(): void
    {
        Log::info('ScanExpiredTickets: Bắt đầu quét');

        $count = 0;

        Ticket::where('status', 'pending')
            ->where('escalated', false)
            ->whereNotNull('order_id')
            ->where('created_at', '<=', now()->subHours(24))
            ->lazyById(100, 'id')
            ->each(function (Ticket $ticket) use (&$count) {
                SyncExpiredTicket::dispatch($ticket->id)
                    ->onQueue('sync_expired_ticket');
                $count++;
            });

        Log::info("ScanExpiredTickets: Hoàn thành. Dispatched {$count} tickets");
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('ScanExpiredTickets failed: ' . $exception->getMessage());
    }
}