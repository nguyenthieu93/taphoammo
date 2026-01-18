<?php

namespace App\Notifications;

use App\Helpers\CommonHelper;
use App\Models\SellerTransaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class SellerBalanceUpdatedNotification extends Notification implements ShouldBroadcast, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60 * 1; // 10 minutes

    public int $backoff = 60;

    public array $data_notification;

    public function __construct(SellerTransaction $transaction)
    {
        CommonHelper::setLocaleByUser($transaction->user);
        $title = '';
        if ($transaction->transaction_type == SellerTransaction::$TRANSACTION_TYPE_INCOME) {
            if ($transaction->transaction_wallet_id) {
                $title = __('notification.aff-transaction-income', [
                    'amount' => $transaction->amount_formatted,
                    'transaction_wallet_id' => $transaction->transaction_wallet_id,
                    'note' => '',
                ]);
            }
            if ($transaction->note) {
                $title = __('notification.aff-transaction-income', [
                    'amount' => $transaction->amount_formatted,
                    'transaction_wallet_id' => $transaction->transaction_wallet_id,
                    'note' => $transaction->note,
                ]);
            }
        } elseif ($transaction->transaction_type == SellerTransaction::$TRANSACTION_TYPE_WITHDRAW) {
            if ($transaction->status == SellerTransaction::$STATUS_SUCCESS) {
//                $title = '[Affiliate] lệnh rút tiền #'.$transaction->id.' của bạn đã được xử lý thành công, số tiền '.$transaction->amount_formatted.' đã được chuyển vào tài khoản của bạn';
                $title = __('notification.aff-transaction-withdraw-success', [
                    'amount' => $transaction->amount_formatted,
                    'transaction_id' => $transaction->id,
                ]);
            } elseif ($transaction->status == SellerTransaction::$STATUS_PENDING) {
//                $title = '[Affiliate] Bạn đã yêu cầu rút '.$transaction->amount_formatted.' từ giao dịch rút tiền #'.$transaction->id.', chúng tôi sẽ xử lý trong thời gian sớm nhất';
                $title = __('notification.aff-transaction-withdraw-pending', [
                    'amount' => $transaction->amount_formatted,
                    'transaction_id' => $transaction->id,
                ]);
            } elseif ($transaction->status == SellerTransaction::$STATUS_CANCEL) {
//                $title = '[Affiliate] lệnh rút tiền #'.$transaction->id.' của bạn đã bị hủy, số tiền '.$transaction->amount_formatted.' đã được hoàn trả vào tài khoản của bạn';
                $title = __('notification.aff-transaction-withdraw-cancel', [
                    'amount' => $transaction->amount_formatted,
                    'transaction_id' => $transaction->id,
                ]);
            }
        }

        $this->data_notification = CommonHelper::getDataNotification(
            $title,
            '',
            'success',
            route('user.affiliate.transactions'),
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
