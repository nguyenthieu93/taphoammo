<?php

namespace App\Events;

use App\Models\SellerTransaction;
use Illuminate\Foundation\Events\Dispatchable;

class SellerTransactionCreatedEvent
{
    use Dispatchable;

    public SellerTransaction $transaction;

    public function __construct(SellerTransaction $transaction)
    {
        $this->transaction = $transaction;
    }
}
