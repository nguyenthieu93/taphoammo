<?php

namespace App\Http\Controllers\Admin;

use App\Events\SellerWalletTransactionCreatedEvent;
use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Models\SellerTransaction;
use App\Models\WalletSeller;
use App\Models\User;
use App\Notifications\GeneralNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use function Sentry\captureException;

class SellerTransactionController extends Controller
{
    public function getTransactionsWithdraw(Request $request)
    {
        $transactions = SellerTransaction::orderBy('id', 'DESC');
        $filter = $request->get('filter', []);
        $transactions->when(isset($filter['status']) && $filter['status'] !== null, function ($query) use ($filter) {
            return $query->where('status', $filter['status']);
        });
        $transactions->when(isset($filter['user_id']) && $filter['user_id'] !== null, function ($query) use ($filter) {
            return $query->where('user_id', $filter['user_id']);
        });
        $transactions->when(isset($filter['created_at']) && $filter['created_at'], function ($query) use ($filter) {
            return $query->whereDate('created_at', $filter['created_at']);
        });
        $transactions->when(isset($filter['transaction_type']) && $filter['transaction_type'] !== null, function ($query) use ($filter) {
            return $query->where('transaction_type', $filter['transaction_type']);
        });
        $transactions = $transactions->paginate(20);
        return view('admin.seller.transactions-withdraw', compact('transactions'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:' . SellerTransaction::$STATUS_SUCCESS . ',' . SellerTransaction::$STATUS_CANCEL
            ]);
            
            DB::beginTransaction();
            
            $admin_id = auth()->guard('admin')->user()->id;
            $status = $request->status;
            
            $transaction = SellerTransaction::where('id', $id)
                ->where('transaction_type', SellerTransaction::TYPE_WITHDRAW)
                ->firstOrFail();
            
            // ✅ Kiểm tra status trước
            if ($transaction->status != SellerTransaction::$STATUS_PENDING) {
                CommonHelper::flashError("Lệnh rút tiền #{$transaction->id} đã được xử lý trước đó");
                return redirect()->back();
            }
            
            $transaction->status = $status;
            $transaction->approver_id = $admin_id;
            
            if ($status == SellerTransaction::$STATUS_CANCEL) {
                // Hoàn tiền về ví seller
                $walletSeller = $transaction->user->shop->walletSeller;
                
                if (!$walletSeller) {
                    throw new \Exception("Không tìm thấy ví seller");
                }
                
                $walletSeller->balance += $transaction->amount;
                $walletSeller->save();
                
                $transaction->user->notify(new GeneralNotification(
                    "Lệnh rút tiền #{$transaction->id} của bạn đã bị hủy. Số tiền: {$transaction->amount_formatted} đã được hoàn trả vào tài khoản của bạn.", 
                    "Lệnh rút tiền #{$transaction->id} của bạn đã bị hủy. Số tiền: {$transaction->amount_formatted} đã được hoàn trả vào tài khoản của bạn.", 
                    'error'
                ));
                
                CommonHelper::flashSuccess("Hủy lệnh rút tiền #{$transaction->id} thành công");
                
            } elseif ($status == SellerTransaction::$STATUS_SUCCESS) {
                $title_notification = "Lệnh rút tiền #{$transaction->id} của bạn đã được phê duyệt. Số tiền: {$transaction->amount_formatted} đã được chuyển vào tài khoản của bạn.";
                
                $transaction->user->notify(new GeneralNotification(
                    $title_notification, 
                    $title_notification, 
                    'success'
                ));
                
                CommonHelper::flashSuccess("Phê duyệt lệnh rút tiền #{$transaction->id} thành công");
            }
            
            $transaction->save();
            DB::commit();
            
            return redirect()->back();
            
        } catch (\Exception $e) {
            DB::rollBack();
            captureException($e);
            CommonHelper::flashError("Có lỗi xảy ra: " . $e->getMessage());
            return redirect()->back();
        }
    }
}
