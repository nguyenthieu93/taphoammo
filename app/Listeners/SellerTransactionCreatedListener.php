<?php

namespace App\Listeners;

use App\Events\SellerTransactionCreatedEvent;
use App\Notifications\SellerBalanceNotification;

class SellerTransactionCreatedListener
{
    public function __construct()
    {
    }

    public function handle(SellerTransactionCreatedEvent $event): void
    {
        $transaction = $event->transaction;
        $transaction->user->notify(new SellerBalanceNotification($transaction));
    }
}
