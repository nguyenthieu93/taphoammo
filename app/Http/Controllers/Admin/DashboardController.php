<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\TransactionTypeEnum;
use App\Enums\SellerTransactionTypeEnum;
use App\Models\User;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\SellerTransaction;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Today stats
        $today = [
            'orders' => Order::whereDate('created_at', today())->count(),
            'users' => User::whereDate('created_at', today())->count(),
            'deposit' => Transaction::where('transaction_type', TransactionTypeEnum::DEPOSIT)
                ->where('status', Transaction::$STATUS_SUCCESS)
                ->whereDate('created_at', today())
                ->sum('amount'),
            'withdraw' => SellerTransaction::where('transaction_type', SellerTransactionTypeEnum::WITHDRAW)
                ->where('status', SellerTransaction::$STATUS_SUCCESS)
                ->whereDate('created_at', today())
                ->sum('amount'),
        ];

        // This month stats
        $thisMonth = [
            'orders' => Order::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'users' => User::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
            'deposit' => Transaction::where('transaction_type', TransactionTypeEnum::DEPOSIT)
                ->where('status', Transaction::$STATUS_SUCCESS)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
            'withdraw' => SellerTransaction::where('transaction_type', SellerTransactionTypeEnum::WITHDRAW)
                ->where('status', SellerTransaction::$STATUS_SUCCESS)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
        ];

        // Yesterday stats for comparison
        $yesterday = [
            'orders' => Order::whereDate('created_at', today()->subDay())->count(),
            'users' => User::whereDate('created_at', today()->subDay())->count(),
            'deposit' => Transaction::where('transaction_type', TransactionTypeEnum::DEPOSIT) // ✅ SỬA: WITHDRAW → DEPOSIT
                ->where('status', Transaction::$STATUS_SUCCESS)
                ->whereDate('created_at', today()->subDay())
                ->sum('amount'),
            'withdraw' => SellerTransaction::where('transaction_type', SellerTransactionTypeEnum::WITHDRAW)
                ->where('status', SellerTransaction::$STATUS_SUCCESS)
                ->whereDate('created_at', today()->subDay())
                ->sum('amount'),
        ];

        // Last month stats for comparison
        $lastMonth = [
            'orders' => Order::whereMonth('created_at', now()->subMonth()->month)
                ->whereYear('created_at', now()->subMonth()->year)
                ->count(),
            'users' => User::whereMonth('created_at', now()->subMonth()->month)
                ->whereYear('created_at', now()->subMonth()->year)
                ->count(),
            'deposit' => Transaction::where('transaction_type', TransactionTypeEnum::DEPOSIT) // ✅ SỬA: WITHDRAW → DEPOSIT
                ->where('status', Transaction::$STATUS_SUCCESS)
                ->whereMonth('created_at', now()->subMonth()->month)
                ->whereYear('created_at', now()->subMonth()->year)
                ->sum('amount'),
            'withdraw' => SellerTransaction::where('transaction_type', SellerTransactionTypeEnum::WITHDRAW)
                ->where('status', SellerTransaction::$STATUS_SUCCESS)
                ->whereMonth('created_at', now()->subMonth()->month)
                ->whereYear('created_at', now()->subMonth()->year)
                ->sum('amount'),
        ];

        return view('admin.dashboard', compact('today', 'thisMonth', 'yesterday', 'lastMonth'));
    }
}