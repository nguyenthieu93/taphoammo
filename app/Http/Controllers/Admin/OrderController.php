<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatusEnum;
use App\Events\OrderCreatedEvent;
use App\Events\WalletTransactionCreatedEvent;
use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreOrderRequest;
use App\Models\Order;
use App\Models\Transaction;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::orderBy('id', 'desc');
        $filter = $request->get('filter', []);
        
        $orders->when(isset($filter['id']) && $filter['id'] !== null, function ($query) use ($filter) {
            return $query->where('id', $filter['id']);
        })->when(isset($filter['status']) && $filter['status'] !== null, function ($query) use ($filter) {
            return $query->whereIn('status', $filter['status']);
        })->when(isset($filter['category']) && $filter['category'] !== null, function ($query) use ($filter) {
            return $query->where('category_id', $filter['category']);
        })->when(isset($filter['user_id']) && $filter['user_id'] !== null, function ($query) use ($filter) {
            return $query->where('user_id', $filter['user_id']);
        })->when(isset($filter['link']) && $filter['link'] !== null, function ($query) use ($filter) {
            return $query->where('link', 'like', '%' . $filter['link'] . '%');
        });
        
        $orders = $orders->paginate(20);
        
        return view('admin.order.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with([
            'buyer', 
            'seller', 
            'shop', 
            'product', 
            'category', 
            'productItems', 
            'review',
            'tickets'
        ])->findOrFail($id);
        
        return view('admin.order.show', compact('order'));
    }
}
