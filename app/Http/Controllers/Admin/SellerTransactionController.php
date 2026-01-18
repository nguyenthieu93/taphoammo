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

    public function updateStatus($id, $status)
    {
        try {
            DB::beginTransaction();
            $admin_id = auth()->guard('admin')->user()->id;
            $transaction = SellerTransaction::where('id', $id)->where('transaction_type', SellerTransaction::TYPE_WITHDRAW)->firstOrFail();
            if ($transaction->status == SellerTransaction::STATUS_PENDING) {
                $transaction->status = $status;
                if ($status == SellerTransaction::STATUS_CANCEL) {
                    $transaction->user->sellerWallet->balance += $transaction->amount;
                    $transaction->user->sellerWallet->save();
                    $transaction->user->notify(new GeneralNotification("Lệnh rút tiền #{$transaction->id} của bạn đã bị hủy. Số tiền: {$transaction->amount_formatted} đã được hoàn trả vào tài khoản của bạn.", "Lệnh rút tiền #{$transaction->id} của bạn đã bị hủy. Số tiền: {$transaction->amount_formatted} đã được hoàn trả vào tài khoản của bạn.", 'error'));
                    CommonHelper::flashSuccess("Hủy lệnh rút tiền #{$transaction->id} thành công");
                } else {
                    $title_notification = "Lệnh rut tiền #{$transaction->id} của bạn đã được phê duyệt. Số tiền: {$transaction->amount_formatted} đã được chuyển vào tài khoản của bạn.";
                    $transaction->user->notify(new GeneralNotification($title_notification, $title_notification, 'success'));
                    CommonHelper::flashSuccess("Phê duyệt lệnh rút tiền #{$transaction->id} thành công");
                }
            }
            $transaction->updated_by = $admin_id;
            $transaction->save();
            DB::commit();
            CommonHelper::flashError("Lệnh rút tiền #{$transaction->id} đã được phê duyệt hoặc đã bị hủy");
            return redirect()->back();
        } catch (\Exception $e) {
            DB::rollBack();
            captureException($e);
            CommonHelper::flashError("Có lỗi xảy ra " . $e->getMessage());
            return redirect()->back();
        }
    }
}
