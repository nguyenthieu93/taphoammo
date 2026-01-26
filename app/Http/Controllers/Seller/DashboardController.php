<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Enums\OrderStatusEnum;
use App\Http\Requests\User\UpdateShopRequest;
use App\Models\User;
use App\Models\Shop;
use App\Models\Product;
use App\Models\Bank;
use App\Models\Order;
use App\Models\Review;
use App\Models\Ticket;
use App\Models\WalletSeller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {   
        $user = User::currentUser();
        $shop = $user->shop;
        
        // Kiểm tra có shop chưa
        if (!$shop) {
            return redirect()->route('user.create-shop.index')->with('error', 'Bạn chưa có shop!');
        }
        
        // Kiểm tra shop chưa active
        if ($shop->status == Shop::STATUS_INACTIVE) {
            return view('seller.coming', compact('shop'));
        }
        
        // Kiểm tra shop bị ban
        if ($shop->status == Shop::STATUS_BANNED) {
            return view('seller.banned', compact('shop'));
        }
        
        $products = $user->products;
        
        // ===== Đơn hàng hôm nay =====
        $order_today = Order::where('seller_id', $user->id)
            ->whereIn('status', [OrderStatusEnum::PROCESSING, OrderStatusEnum::COMPLETED])
            ->whereDate('created_at', today())
            ->count();
            
        $order_yesterday = Order::where('seller_id', $user->id)
            ->whereIn('status', [OrderStatusEnum::PROCESSING, OrderStatusEnum::COMPLETED])
            ->whereDate('created_at', today()->subDay())
            ->count();
            
        $percent_order = $order_yesterday == 0 ? 100 : ($order_today * 100) / $order_yesterday - 100;
        $percent_order = round($percent_order, 2);

        // ===== Doanh số hôm nay =====
        $total_amount_today = Order::where('seller_id', $user->id)
            ->whereIn('status', [OrderStatusEnum::PROCESSING, OrderStatusEnum::COMPLETED])
            ->whereDate('created_at', today())
            ->sum('amount');
            
        $total_amount_yesterday = Order::where('seller_id', $user->id)
            ->whereIn('status', [OrderStatusEnum::PROCESSING, OrderStatusEnum::COMPLETED])
            ->whereDate('created_at', today()->subDay())
            ->sum('amount');
            
        $percent_sale = $total_amount_yesterday == 0 ? 100 : ($total_amount_today * 100) / $total_amount_yesterday - 100;
        $percent_sale = round($percent_sale, 2);

        // ===== Số tiền đang giữ =====
        $amount_holding = Order::where('seller_id', $user->id)
            ->where('status', OrderStatusEnum::PROCESSING)
            ->sum('amount');

        // ===== Đánh giá mới nhất (5 đánh giá) =====
        $latest_reviews = Review::where('shop_id', $shop->id)
            ->with(['reviewer', 'product'])
            ->latest()
            ->take(5)
            ->get();

        // ===== Tickets mới nhất (5 tickets) =====
        $latest_tickets = Ticket::whereHas('order', function($query) use ($user) {
                $query->where('seller_id', $user->id);
            })
            ->with(['user', 'order'])
            ->latest()
            ->take(5)
            ->get();

        // ===== Giao dịch mới (10 đơn hàng gần nhất) =====
        $latest_orders = Order::where('seller_id', $user->id)
            ->with(['user', 'product'])
            ->latest()
            ->take(10)
            ->get();

        // ===== Thống kê tổng quan =====
        $total_products = $products->count();
        $total_orders = Order::where('seller_id', $user->id)->count();
        $total_revenue = Order::where('seller_id', $user->id)
            ->whereIn('status', [OrderStatusEnum::COMPLETED])
            ->sum('amount');
        
        $pending_orders = Order::where('seller_id', $user->id)
            ->where('status', OrderStatusEnum::PENDING)
            ->count();

        return view('seller.dashboard', compact(
            'order_today', 
            'order_yesterday', 
            'percent_order', 
            'total_amount_today', 
            'total_amount_yesterday', 
            'percent_sale', 
            'amount_holding',
            'latest_reviews',
            'latest_tickets',
            'latest_orders',
            'total_products',
            'total_orders',
            'total_revenue',
            'pending_orders'
        ));
    }
    public function profile()
    {
        $user = User::currentUser();
        $shop = $user->shop;
        
        if (!$shop) {
            return redirect()->route('user.create-shop.index')->with('error', 'Bạn chưa có shop. Vui lòng đăng ký!');
        }
        
        return view('seller.profile', compact('shop'));
    }

    public function updateProfile(UpdateShopRequest $request)
    {
        $user = User::currentUser();
        $shop = $user->shop;
        
        if (!$shop) {
            return redirect()->route('user.create-shop.index')->with('error', 'Bạn chưa có shop!');
        }
        
        // Xử lý upload logo nếu có
        if ($request->hasFile('logo')) {
            // Xóa logo cũ nếu có
            if ($shop->logo && \Storage::disk('public')->exists($shop->logo)) {
                \Storage::disk('public')->delete($shop->logo);
            }
            
            // Upload logo mới
            $logoPath = $request->file('logo')->store('shops/logos', 'public');
        }
        
        // Update shop
        $shop->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'logo' => $logoPath ?? $shop->logo,
            'contact' => $request->contact ?? $shop->contact,
        ]);
        
        return redirect()->route('user.seller.profile')->with('success', 'Cập nhật thông tin shop thành công!');
    }
    public function changeStatus()
    {
        $user = User::currentUser();
        $shop = $user->shop;
        
        if (!$shop) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy shop'
            ], 404);
        }
        
        // Toggle status: 0 <-> 1
        $newStatus = $shop->status == 1 ? 0 : 1;
        $shop->update(['status' => $newStatus]);
        
        return response()->json([
            'success' => true,
            'status' => $newStatus,
            'message' => $newStatus == 1 ? 'Shop đã được kích hoạt' : 'Shop đã tạm ngưng hoạt động'
        ]);
    }
}
