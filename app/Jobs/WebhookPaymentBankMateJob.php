<?php

namespace App\Jobs;

use App\Enums\TransactionTypeEnum;
use App\Events\WalletTransactionCreatedEvent;
use App\Models\Transaction;
use App\Models\User;
use App\Traits\CaptureException;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class WebhookPaymentBankMateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, CaptureException;

    public int $tries = 10;

    public int $timeout = 60 * 2; // 2 minutes

    public int $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(private readonly array $data)
    {
        $this->onQueue('webhook_payment_bank_mate');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $amount = $this->data['transferAmount'];
        $transaction_hash = $this->data['referenceCode'];
        $transaction_content = $this->data['content'];
        if (Transaction::where('transaction_hash', $transaction_hash)->exists()) {
            Log::debug('[WebhookPaymentBankMateJob@handle] Transaction already exists: ' . $transaction_hash, $this->data);
            return;
        }
        $prefix = 'otpnow';
        $transaction_content_lower = strtolower($transaction_content);
        $re = '/' . $prefix . '([0-9]+)/mi';
        preg_match_all($re, $transaction_content_lower, $matches, PREG_SET_ORDER, 0);
        if (isset($matches[0])) {
            $user_id = end($matches[0]);
            $user = User::find($user_id);

            if ($user) {
                $user->wallet->increment('balance', $amount);
                $user->wallet->increment('total_deposit', $amount);
                $user->wallet->save();
                $transaction = Transaction::create([
                    'user_id' => $user_id,
                    'transaction_hash' => $transaction_hash,
                    'transaction_type' => TransactionTypeEnum::DEPOSIT,
                    'amount' => $amount,
                    'note' => $transaction_content,
                    'status' => Transaction::$STATUS_SUCCESS,
                ]);
                WalletTransactionCreatedEvent::dispatch($transaction);
                Log::debug('[WebhookPaymentBankMateJob@handle] Deposit success: ' . $transaction_hash, $this->data);
            } else {
                Log::debug('[WebhookPaymentBankMateJob@handle] User not found: ' . $user_id, $this->data);
            }
        } else {
            Log::debug('[WebhookPaymentBankMateJob@handle] User ID not found: ' . $transaction_content, $this->data);
        }
    }
}
