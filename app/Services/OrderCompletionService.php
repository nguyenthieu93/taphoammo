<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SellerTransaction;
use App\Enums\OrderStatusEnum;
use App\Enums\SellerTransactionTypeEnum;
use App\Events\SellerTransactionCreatedEvent;
use App\Helpers\CommonHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderCompletionService
{
    /**
     * Hoàn thành đơn hàng và cộng tiền cho seller
     */
    public function complete(Order $order): bool
    {
        try {
            DB::beginTransaction();
            
            // 1. Validate trạng thái
            if ($order->status !== OrderStatusEnum::PROCESSING) {
                throw new \Exception('Đơn hàng không ở trạng thái có thể hoàn thành');
            }
            
            // 2. Cập nhật đơn hàng
            $order->status = OrderStatusEnum::COMPLETED;
            $order->scan_at = now();
            $order->save();
            
            // 3. Cộng tiền cho seller
            if ($order->shop && $order->shop->walletSeller) {
                $this->processSellerPayment($order);
            }
            
            DB::commit();
            
            Log::info('Order completed', [
                'order_id' => $order->id,
                'amount' => $order->amount,
            ]);
            
            return true;
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Order completion failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
            ]);
            
            throw $e;
        }
    }
    
    /**
     * Xử lý thanh toán cho seller
     */
    private function processSellerPayment(Order $order): void
    {
        $feePercent = config('core.fee', 0);
        $feeAmount = $order->amount * $feePercent / 100;
        $netAmount = $order->amount - $feeAmount;
        
        // Cộng vào ví
        $order->shop->walletSeller->increment('balance', $netAmount);
        $order->shop->walletSeller->increment('total_revenue', $netAmount);
        
        // Tạo transaction
        $transaction = SellerTransaction::create([
            'transaction_hash' => CommonHelper::generateTransactionHash(),
            'user_id' => $order->seller_id,
            'shop_id' => $order->shop_id,
            'transaction_type' => SellerTransactionTypeEnum::SALE,
            'fee' => $feeAmount,
            'amount' => $netAmount,
            'note' => "Nhận tiền đơn hàng #{$order->id}",
            'status' => SellerTransaction::$STATUS_SUCCESS,
        ]);
        
        SellerTransactionCreatedEvent::dispatch($transaction);
    }
    
    /**
     * Kiểm tra có thể hoàn thành không
     */
    public function canComplete(Order $order, ?int $userId = null): array
    {
        $errors = [];
        
        if ($userId && $order->user_id !== $userId) {
            $errors[] = 'Bạn không có quyền xác nhận đơn hàng này';
        }
        
        if ($order->status !== OrderStatusEnum::PROCESSING) {
            $errors[] = 'Đơn hàng không ở trạng thái có thể xác nhận';
        }
        
        if ($order->tickets()->where('status', 'pending')->exists()) {
            $errors[] = 'Đơn hàng đang có khiếu nại';
        }
        
        return [
            'can_complete' => empty($errors),
            'errors' => $errors,
        ];
    }
}