<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TransactionTypeEnum;
use App\Events\WalletTransactionCreatedEvent;
use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('wallet')->orderBy('created_at', 'desc');

        if ($request->has('filter')) {
            $filter = $request->get('filter');
            if (isset($filter['status']) && $filter['status'] !== null) {
                $users = $users->where('status', $filter['status']);
            }
            if (isset($filter['user_id']) && $filter['user_id'] !== null) {
                $users = $users->where('id', $filter['user_id']);
            }
        }
        $users = $users->paginate(20);

        return view('admin.member.index', compact('users'));
    }


    public function show($id)
    {
        $user = User::with('wallet')->findOrFail($id);
        $balance = Wallet::whereUserId($id)->sum('balance');
        $total_deposit = Transaction::whereUserId($id)->where('transaction_type', TransactionTypeEnum::DEPOSIT)->sum('amount');
        $transactions = Transaction::whereUserId($id)->orderBy('created_at', 'DESC')->limit(10)->get();

        return view('admin.member.show', compact('user', 'balance', 'total_deposit', 'transactions'));
    }

    public function resetPassword($id)
    {
        $newPass = Hash::make('123456');
        //echo $newPass;
        User::where('id', $id)->update(array('password' => $newPass));
        CommonHelper::flashSuccess('Mật khẩu của user đã được thay đổi');
        return redirect()->route('admin.members.show', $id);
    }

    public function update(Request $request, $id)
    {
    }

    public function edit($id)
    {
    }

    public function destroy($id)
    {
    }

    public function search(Request $request)
    {
        $name = $request->get('q');
        $users = User::where('name', 'like', '%' . $name . '%')
            ->orWhere('email', 'like', '%' . $name . '%')
            ->limit(30)
            ->select('id', 'name', 'email', 'avatar')
            ->get();

        $users = $users->map(function ($user) {
            $user->text = $user->name . ' (' . $user->email . ')';
            return $user;
        });

        return response()->json([
            'data' => $users
        ]);
    }

    public function updateBalance(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $amount = (int)$request->get('amount');
            if($amount == 0) {
                DB::commit();
                CommonHelper::flashError('Số tiền điều chỉnh không hợp lệ');
                return redirect()->route('admin.members.show', $id);
            }
            $note = $request->get('note', '');
            $wallet = Wallet::whereUserId($id)->lockForUpdate()->first();
            $balance_after = $wallet->balance + $amount;
            if ($balance_after < 0) {
                DB::commit();
                CommonHelper::flashError('Số tiền điều chỉnh không hợp lệ');
                return redirect()->route('admin.members.show', $id);
            }
            $wallet->balance = $balance_after;
            $wallet->total_deposit += $amount;
            $wallet->save();
            $transaction_hash = Str::uuid();
            $transaction_type = $amount < 0 ? TransactionTypeEnum::ADMIN_SUB_BALANCE : TransactionTypeEnum::ADMIN_ADD_BALANCE;
            $transaction = Transaction::create([
                'user_id' => $id,
                'transaction_hash' => $transaction_hash,
                'transaction_type' => $transaction_type,
                'amount' => abs($amount),
                'note' => $note,
                'status' => Transaction::$STATUS_SUCCESS,
            ]);
            WalletTransactionCreatedEvent::dispatch($transaction);

            DB::commit();
            CommonHelper::flashSuccess('Cập nhật số dư thành công');
            return redirect()->route('admin.members.show', $id);
        } catch (\Exception $e) {
            DB::rollBack();
            CommonHelper::flashError('Có lỗi xảy ra: ' . $e->getMessage());
            return redirect()->route('admin.members.show', $id);
        }
    }
}
