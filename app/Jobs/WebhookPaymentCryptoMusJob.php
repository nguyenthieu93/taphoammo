<?php

namespace App\Jobs;

use App\Enums\TransactionTypeEnum;
use App\Events\WalletTransactionCreatedEvent;
use App\Helpers\CommonHelper;
use App\Helpers\CryptoMusHelper;
use App\Models\Transaction;
use App\Models\User;
use App\Traits\CaptureException;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class WebhookPaymentCryptoMusJob implements ShouldQueue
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
        $this->onQueue('webhook_payment_crypto');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $amount = $this->data['payment_amount'];
        $amount_usd = $this->data['payment_amount_usd'];
        $transaction_hash = $this->data['txid'];
        $status = $this->data['status'];
        $cryptoMus = new CryptoMusHelper();
        $network = strtoupper($this->data['network']);
        $currency = strtoupper($this->data['currency']);
        $service = $cryptoMus->getService($currency, $network);
        $commission_percent = $service['commission']['percent'];
        $final_amount_usd = $amount_usd * (100 - $commission_percent) / 100;
        $commission_amount = $this->data['commission'];
        $final_amount_vnd = CommonHelper::convertInUSDToVND($final_amount_usd);
        $commission_amount_vnd = CommonHelper::convertInUSDToVND($commission_amount);
        $link_txid = CommonHelper::getLinkTXByChain($network, $transaction_hash);
//        $transaction_content = "{$amount} {$currency} - {$network} - <a href='{$link_txid}'>Check TXID</a> - fee: $commission_percent% ({$commission_amount} USD)";
        $transaction_content = "{$amount}{$currency} ($amount_usd$) - {$network} - <a href='{$link_txid}'>Check TXID</a>";

        if ($status != 'paid') {
            Log::debug('[WebhookPaymentCryptoMusJob@handle] Status not paid: ' . $transaction_hash, $this->data);
            return;
        }
        if (Transaction::where('transaction_hash', $transaction_hash)->exists()) {
            Log::debug('[WebhookPaymentCryptoMusJob@handle] Transaction already exists: ' . $transaction_hash, $this->data);
            return;
        }

        $order_id = explode('-', $this->data['order_id']);
        $user_id = end($order_id);
        if ($user_id) {
            $user = User::find($user_id);
            if ($user) {
                $user->wallet->increment('balance', $final_amount_vnd);
                $user->wallet->increment('total_deposit', $final_amount_vnd);
                $user->wallet->save();

                $cryptoWallet = $user->cryptoWallets()->where('currency', $currency)->where('network', $network)->first();
                $cryptoWallet->increment('total_deposit', $amount);
                $cryptoWallet->increment('total_deposit_usd', $final_amount_usd);
                $cryptoWallet->save();

                $transaction = Transaction::create([
                    'user_id' => $user_id,
                    'transaction_hash' => $transaction_hash,
                    'transaction_type' => TransactionTypeEnum::DEPOSIT,
                    'amount' => $final_amount_vnd,
                    'note' => $transaction_content,
                    'status' => Transaction::$STATUS_SUCCESS,
                    'extra' => [
                        'amount' => $amount,
                        'amount_usd' => $amount_usd,
                        'commission_percent' => $commission_percent,
                        'commission_amount_usd' => $commission_amount,
                        'commission_amount_vnd' => $commission_amount_vnd,
                        'final_amount_usd' => $final_amount_usd,
                        'final_amount_vnd' => $final_amount_vnd,
                        'network' => $network,
                        'currency' => $currency,
                        'txid' => $transaction_hash,
                        'from' => $this->data['from'],
                    ]
                ]);
                WalletTransactionCreatedEvent::dispatch($transaction);

                Log::debug('[WebhookPaymentCryptoMusJob@handle] Deposit success: ' . $transaction_hash, $this->data);
            } else {
                Log::debug('[WebhookPaymentCryptoMusJob@handle] User not found: ' . $user_id, $this->data);
            }
        } else {
            Log::debug('[WebhookPaymentCryptoMusJob@handle] User ID not found: ' . $transaction_content, $this->data);
        }
    }
}
