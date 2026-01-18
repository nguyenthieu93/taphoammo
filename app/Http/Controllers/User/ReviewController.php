<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Order;
use App\Enums\OrderStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    public function store(Request $request, $orderId)
    {
        // 1. Validate
        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $validator->errors()
            ], 422);
        }

        // 2. Lấy order
        $order = Order::findOrFail($orderId);
        $userId = Auth::id();

        // 3. Kiểm tra quyền
        if ($order->user_id !== $userId) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền đánh giá đơn hàng này'
            ], 403);
        }

        // 4. Kiểm tra trạng thái
        if ($order->status !== OrderStatusEnum::COMPLETED) {
            return response()->json([
                'success' => false,
                'message' => 'Chỉ có thể đánh giá sau khi đơn hàng hoàn thành'
            ], 400);
        }

        // 5. Kiểm tra đã đánh giá chưa
        if (Review::where('order_id', $orderId)->where('reviewer_id', $userId)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn đã đánh giá đơn hàng này rồi'
            ], 400);
        }

        // 6. Tạo review
        $review = Review::create([
            'order_id' => $orderId,
            'product_id' => $order->product_id,
            'shop_id' => $order->shop_id,
            'reviewer_id' => $userId,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đánh giá thành công',
            'data' => $review
        ], 201);
    }
}