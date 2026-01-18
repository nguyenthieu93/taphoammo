<?php

namespace App\Http\Controllers\User;

use App\Enums\TransactionTypeEnum;
use App\Helpers\CommonHelper;
use App\Helpers\CryptoMusHelper;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\WalletSeller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        $user = User::currentUser();
        $check_new_user = !Transaction::whereUserId($user->id)->exists();
        $wallet = $user->wallet;
        $balance_shop = 0; 
        if($user->role == 'seller') {
            $wallet_shop = WalletSeller::where('user_id', $user->id)->first(); 
            
            if ($wallet_shop) {
                $balance_shop = $wallet_shop->balance;
            }
        }
        $balance = $wallet->balance;
        $total_deposit = Transaction::where('user_id', $user->id)->where('transaction_type', TransactionTypeEnum::DEPOSIT)->sum('amount');
        $transactions = Transaction::orderBy('created_at', 'DESC');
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
        }
        $transactions = $transactions->where('user_id', $user->id)->paginate(10);

        return view('user.wallet.index', compact('wallet', 'transactions', 'balance', 'balance_shop', 'total_deposit', 'check_new_user'));
    }

    public function createWalletCrypto($currency, $network)
    {
        $user = User::currentUser();
        $crypto_wallet = $user->cryptoWallets()->where('currency', $currency)->where('network', $network)->first();
        if (!$crypto_wallet) {
            $crypto_mus_helper = new \App\Helpers\CryptoMusHelper();
            $wallet = $crypto_mus_helper->createWallet($user->id, $currency, $network);
            Log::debug('createWalletCrypto', $wallet);
            $user->cryptoWallets()->create([
                'currency' => $currency,
                'network' => $network,
                'address' => $wallet['address'],
                'uuid' => $wallet['uuid'],
            ]);
        }
        $wallet = $user->cryptoWallets()->where('currency', $currency)->where('network', $network)->select('address', 'uuid', 'currency', 'network')->first();
        $qr = 'data:image/png;base64, ' . base64_encode($qrcode = QrCode::size(150)
                ->format('png')
                ->merge('/public/assets/img/icon/' . $currency . '.png')
                ->generate($wallet->address));
        return ['status' => 'success', 'wallet' => $wallet, 'qr' => $qr];
    }
}
