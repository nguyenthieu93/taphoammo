<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TransactionTypeEnum;
use App\Enums\OrderStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Order;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::orderBy('created_at', 'DESC');
        $user = null;
        $balance = Wallet::sum('balance');
        $total_deposit = Transaction::where('transaction_type', TransactionTypeEnum::DEPOSIT)->sum('amount');
        $deposit_this_month = Transaction::whereIn('transaction_type', [TransactionTypeEnum::DEPOSIT, TransactionTypeEnum::ADMIN_ADD_BALANCE])->whereBetween('created_at', [now()->startOfMonth(),now()->endOfMonth()])->sum('amount');
        $cost_this_month = Order::whereIn('status', [OrderStatusEnum::PENDING, OrderStatusEnum::PROCESSING, OrderStatusEnum::COMPLETED, OrderStatusEnum::INPROGRESS, OrderStatusEnum::PARTIAL])->whereBetween('created_at', [now()->startOfMonth(),now()->endOfMonth()])->sum('amount');
        if ($request->has('filter')) {
            $filter = $request->get('filter');
            if (isset($filter['transaction_type']) && $filter['transaction_type'] !== null) {
                $transactions = $transactions->where('transaction_type', $filter['transaction_type']);
            }
            if (isset($filter['status']) && $filter['status'] !== null) {
                $transactions = $transactions->where('status', $filter['status']);
            }
            if (isset($filter['id']) && $filter['id'] !== null) {
                $transactions = $transactions->where('id', $filter['id']);
            }
            if (isset($filter['created_at']) && $filter['created_at']) {
                $transactions = $transactions->whereDate('created_at', $filter['created_at']);
            }
            if (isset($filter['user_id']) && $filter['user_id']) {
                $transactions = $transactions->where('user_id', $filter['user_id']);
                $total_deposit = Transaction::where('transaction_type', TransactionTypeEnum::DEPOSIT)->where('user_id', $filter['user_id'])->sum('amount');
                $user = User::where('id', $filter['user_id'])->first();
                $balance = Wallet::where('user_id', $filter['user_id'])->sum('balance');
            }
        }
        $transactions = $transactions->paginate(15);

        return view('admin.wallet.index', compact('transactions', 'balance', 'total_deposit', 'user', 'deposit_this_month', 'cost_this_month'));
    }

}
