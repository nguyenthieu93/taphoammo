<?php

namespace App\Http\Controllers\Api;

use App\Events\WalletTransactionCreatedEvent;
use App\Http\Controllers\Controller;
use App\Jobs\WebhookPaymentBankMateJob;
use App\Jobs\WebhookPaymentCryptoMusJob;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WalletController extends Controller
{
    public function callbackDepositBankMate(Request $request)
    {
        // Lấy dữ liệu JSON
        $jsonData = json_decode($request->getContent(), true);
        
        // Log::info('=== WEBHOOK START ===', [
        //     'method' => $request->method(),
        //     'url' => $request->fullUrl(),
        //     'all_data' => $request->all(), // Có thể rỗng với JSON
        //     'json_data' => $jsonData, // Dữ liệu thật từ JSON
        //     'raw_content' => $request->getContent()
        // ]);
        
        // Validate dữ liệu JSON thay vì request->all()
        $validator = \Validator::make($jsonData, [
            'transferAmount' => 'required|numeric|min:1000',
            'referenceCode' => 'required',
            'code' => 'required',
            'content' => 'required', // Thêm field này vì job cần
        ]);
        
        if ($validator->fails()) {
            Log::error('Webhook validation failed:', $validator->errors()->toArray());
            return [
                'status' => false,
                'message' => 'data invalid',
            ];
        }
        
        // Sử dụng toàn bộ dữ liệu JSON, không chỉ validated
        // Vì job cần nhiều field khác như 'gateway', 'transactionDate', etc.
        WebhookPaymentBankMateJob::dispatch($jsonData);
        
        return [
            'status' => true,
            'message' => 'success',
        ];
    }

    public function callbackCryptoMus(Request $request)
    {
        Log::debug('callbackCryptoMus', $request->all());
        $validator = \Validator::make($request->all(), [
            "uuid" => "required",
            "order_id" => "required",
            "payment_amount" => "required",
            "payment_amount_usd" => "required",
            "merchant_amount" => "required",
            "commission" => "required",
            "is_final" => 'required',
            "status" => "required",
            "from" => "required",
            "wallet_address_uuid" => "required",
            "network" => "required",
            "currency" => "required",
            "txid" => "required",
            "sign" => "required"
        ]);
        if ($validator->fails()) {
            return [
                'status' => false,
                'message' => 'data invalid',
            ];
        }
        $data = $validator->validated();
        WebhookPaymentCryptoMusJob::dispatch($data);
        return [
            'status' => true,
            'message' => 'success',
        ];
    }
}
