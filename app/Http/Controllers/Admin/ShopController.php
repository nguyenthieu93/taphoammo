<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request) 
    {
        $query = Shop::with(['user', 'products', 'orders'])
            ->orderBy('id', 'desc');
        
        $filter = $request->get('filter', []);
        
        // Filter theo ID
        $query->when(isset($filter['id']) && $filter['id'] !== null, function ($q) use ($filter) {
            return $q->where('id', $filter['id']);
        });
        
        // Filter theo tên shop
        $query->when(isset($filter['name']) && $filter['name'] !== null, function ($q) use ($filter) {
            return $q->where('name', 'like', '%' . $filter['name'] . '%');
        });
        
        // Filter theo user_id
        $query->when(isset($filter['user_id']) && $filter['user_id'] !== null, function ($q) use ($filter) {
            return $q->where('user_id', $filter['user_id']);
        });
        
        // Filter theo status
        $query->when(isset($filter['status']) && is_array($filter['status']) && count($filter['status']) > 0, function ($q) use ($filter) {
            return $q->whereIn('status', $filter['status']);
        });
        
        $shops = $query->paginate(20);
        
        return view('admin.shop.index', compact('shops'));
    }
    
    public function detail($id) // ✅ Đổi từ show thành detail
    {
        $shop = Shop::with([
            'user',
            'products' => function($query) {
                $query->latest()->limit(10);
            },
            'orders' => function($query) {
                $query->latest()->limit(10);
            },
            'reviews' => function($query) {
                $query->with('reviewer')->latest()->limit(10);
            }
        ])->findOrFail($id);
        
        // Thống kê
        $stats = [
            'total_products' => $shop->products()->count(),
            'total_orders' => $shop->orders()->count(),
            'total_revenue' => $shop->orders()->where('status', 'completed')->sum('amount'),
            'total_reviews' => $shop->reviews()->count(),
            'avg_rating' => $shop->rating_avg,
        ];
        
        return view('admin.shop.show', compact('shop', 'stats'));
    }
    
    public function updateStatus(Request $request, $id)
    {
        $shop = Shop::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:' . Shop::STATUS_INACTIVE . ',' . Shop::STATUS_ACTIVE . ',' . Shop::STATUS_BANNED,
        ]);
        
        $shop->status = $request->status;
        $shop->save();
        
        return redirect()->back()->with('success', 'Cập nhật trạng thái shop thành công!');
    }
}