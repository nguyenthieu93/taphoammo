<?php

namespace App\Http\Controllers\User;

use App\Enums\TransactionTypeEnum;
use App\Helpers\CryptoMusHelper;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Shop;
use App\Models\Category;
use App\Models\Product;
use App\Models\Banner;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->check() ? auth()->user() : User::getGuest();
        $options = $user->options;
        $is_completed_tour = $options['completed_tour'] ?? false;
        $isset_country = $options['country'] ?? false;
        
        // Nếu user đã login
        if (auth()->check()) {
            $wallet = $user->wallet;
            $balance = $wallet->balance;
            $total_order = $user->orders()->count();
            $total_deposit = Transaction::where('user_id', $user->id)
                ->where('transaction_type', TransactionTypeEnum::DEPOSIT)
                ->sum('amount');
            $transactions = Transaction::orderBy('created_at', 'DESC')
                ->where('user_id', $user->id)
                ->paginate(10);
        } else {
            $wallet = null;
            $balance = 0;
            $total_order = 0;
            $total_deposit = 0;
            $transactions = collect();
        }

        // Data cho trang chủ
        $banners = Banner::where('is_active', true)
            ->where('type', 'main')
            ->orderBy('sort_order')
            ->take(5)
            ->get();
        
        $thumbBanners = Banner::where('is_active', true)
            ->where('type', 'thumb')
            ->orderBy('sort_order')
            ->take(2)
            ->get();
        
        // ✅ BỎ withAvg và withCount cho Product
        $newProducts = Product::where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        // ✅ GIỮ NGUYÊN cho Shop (vì Shop vẫn dùng real-time)
        $topSellers = Shop::where('status', Shop::STATUS_ACTIVE)
            ->withCount(['products as total_sold' => function($q) {
                $q->selectRaw('SUM(sold)');
            }])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews') 
            ->orderBy('total_sold', 'desc')
            ->take(6)
            ->get();

        $featuredCategories = Category::whereHas('products')
            ->withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(4)
            ->get();

        // ✅ BỎ withAvg và withCount cho Product trong category
        foreach ($featuredCategories as $category) {
            $category->load(['products' => function($q) {
                $q->where('stock', '>', 0)
                ->orderBy('created_at', 'desc')
                ->take(4);
            }]);
        }

    return view('user.dashboard', compact(
        'wallet',
        'balance',
        'total_order',
        'total_deposit',
        'transactions',
        'is_completed_tour',
        'isset_country',
        'banners',
        'thumbBanners',
        'newProducts',
        'topSellers',
        'featuredCategories'
    ));
    }
}