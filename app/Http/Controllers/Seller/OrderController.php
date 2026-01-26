<?php

namespace App\Http\Controllers\Seller;

use App\Enums\OrderStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // dd([
        //     'step' => 'DEBUG 2 - Enum items',
        //     'enum_items' => OrderStatusEnum::items(),
        //     'enum_cases' => OrderStatusEnum::cases(),
        // ]);
        $shop = auth()->user()->shop;
        
        if (!$shop) {
            return redirect()
                ->route('user.shop.create')
                ->with('error', 'Bạn cần tạo shop trước!');
        }
        
        $orders = Order::where('shop_id', $shop->id)->orderBy('id', 'desc');
        $filter = $request->get('filter', []);
        
        $orders->when(isset($filter['id']) && $filter['id'] !== null, function ($query) use ($filter) {
            return $query->where('id', $filter['id']);
        })->when(isset($filter['product_name']) && $filter['product_name'] !== null, function ($query) use ($filter) {
            return $query->where('product_name', 'like', "%{$filter['product_name']}%");
        })->when(isset($filter['status']) && $filter['status'] !== null, function ($query) use ($filter) {
            return $query->whereIn('status', $filter['status']);
        })->when(isset($filter['from_date']) && $filter['from_date'] !== null, function ($query) use ($filter) {
            return $query->whereDate('created_at', '>=', $filter['from_date']);
        })->when(isset($filter['to_date']) && $filter['to_date'] !== null, function ($query) use ($filter) {
            return $query->whereDate('created_at', '<=', $filter['to_date']);
        });
        
        $orders = $orders->with(['user', 'product', 'tickets' => function($q) {
            $q->where('status', 'pending');
        }])->paginate(20);
        
        $stats = [
            'total' => Order::where('shop_id', $shop->id)->count(),
            'pending' => Order::where('shop_id', $shop->id)->where('status', OrderStatusEnum::PENDING)->count(),
            'processing' => Order::where('shop_id', $shop->id)->where('status', OrderStatusEnum::PROCESSING)->count(),
            'completed' => Order::where('shop_id', $shop->id)->where('status', OrderStatusEnum::COMPLETED)->count(),
            'has_complaint' => Order::where('shop_id', $shop->id)
                ->whereHas('tickets', function($q) {
                    $q->where('status', 'pending');
                })->count(),
        ];
        
        return view('seller.order.index', compact('orders', 'stats'));
    }


    public function show($id)
    {
        // Lấy user hiện tại (seller)
        $seller = auth()->user();
        
        // Lấy order với các quan hệ cần thiết
        $order = Order::with([
            'user',              // Người mua
            'seller',            // Người bán (chính là seller hiện tại)
            'shop',              // Shop
            'category',          // Danh mục
            'product',           // Sản phẩm
            'productItems',      // Các item đã bán (tài khoản)
            'tickets',           // Khiếu nại (nếu có)
            'review',            // Đánh giá (nếu có)
        ])->findOrFail($id);

        // Kiểm tra quyền: Order phải thuộc về seller hoặc shop của seller
        if ($order->seller_id !== $seller->id && $order->shop_id !== $seller->shop_id) {
            abort(403, 'Bạn không có quyền xem đơn hàng này.');
        }

        // Lấy thông tin ví seller (nếu cần hiển thị)
        $walletSeller = $seller->walletSeller;

        // Tính toán thông tin bổ sung
        $commissionRate = config('core.fee', 5); // % phí sàn
        $commissionAmount = $order->amount * ($commissionRate / 100);
        $sellerRevenue = $order->amount - $commissionAmount;
        $data = [
            'order' => $order,
            'buyer' => $order->user,
            'shop' => $order->shop,
            'product' => $order->product,
            'productItems' => $order->productItems,
            'tickets' => $order->tickets,
            'review' => $order->review,
            'walletSeller' => $walletSeller,
            
            // Thông tin tài chính
            'commission_rate' => $commissionRate, // % phí sàn
            'commission_amount' => $commissionAmount,
            'seller_revenue' => $sellerRevenue,
            
            // Trạng thái
            'can_cancel' => $order->status->value === 'pending',
            'can_process' => $order->status->value === 'pending',
            'can_complete' => $order->status->value === 'processing',
            'can_refund' => in_array($order->status->value, ['completed', 'processing']),
            
            // Thời gian
            'is_expired' => $order->expired_at && now()->greaterThan($order->expired_at),
            'time_remaining' => $order->expired_at ? now()->diffInMinutes($order->expired_at, false) : null,
        ];

        return view('seller.order.show', $data);
    }
}