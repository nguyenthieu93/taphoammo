<?php

namespace App\Listeners;

use App\Events\WalletTransactionCreatedEvent;
use App\Notifications\BalanceUpdatedNotification;

class WalletTransactionCreatedListener
{
    public function __construct()
    {
    }

    public function handle(WalletTransactionCreatedEvent $event): void
    {
        $transaction = $event->transaction;
        $transaction->user->notify(new BalanceUpdatedNotification($transaction));
    }
}
