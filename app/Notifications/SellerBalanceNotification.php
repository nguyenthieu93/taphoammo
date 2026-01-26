<?php

namespace App\Notifications;

use App\Enums\SellerTransactionTypeEnum;
use App\Helpers\CommonHelper;
use App\Models\SellerTransaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class SellerBalanceNotification extends Notification implements ShouldBroadcast, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60 * 1; // 10 minutes

    public int $backoff = 60;

    public array $data_notification;

    public function __construct(SellerTransaction $transaction)
    {
        CommonHelper::setLocaleByUser($transaction->user);
        $title = match ($transaction->transaction_type) {
            SellerTransactionTypeEnum::DEPOSIT => __('notification.deposit-success', ['amount' => $transaction->amount_formatted, 'transaction_id' => $transaction->id]),
            SellerTransactionTypeEnum::WITHDRAW => __('notification.withdraw-success', ['amount' => $transaction->amount_formatted, 'transaction_id' => $transaction->id]),
            SellerTransactionTypeEnum::SALE => __('notification.sale-receive', ['amount' => $transaction->amount_formatted, 'transaction_id' => $transaction->id]),
            SellerTransactionTypeEnum::REFUND => __('notification.refund-receive', ['amount' => $transaction->amount_formatted, 'transaction_id' => $transaction->id]),
            default => __('notification.balance-updated', ['transaction_id' => $transaction->id]),
        };
        $this->data_notification = CommonHelper::getDataNotification(
            $title,
            '',
            'success',
            route('user.seller.wallet'),
            [
                'transaction_type' => $transaction->transaction_type,
            ]
        );
        $this->onQueue('notification');
    }

    public function via($notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable): array
    {
        return $this->data_notification;
    }

    public function toArray($notifiable): array
    {
        return $this->data_notification;
    }

    public function toBroadcast($notifiable): BroadcastMessage
    {
        return (new BroadcastMessage($this->data_notification))->onConnection('sync');
    }
}
