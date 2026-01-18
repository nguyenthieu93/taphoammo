<?php

namespace App\Http\Controllers\User;

use App\Enums\OrderStatusEnum;
use App\Enums\TransactionTypeEnum;
use App\Events\OrderCreatedEvent;
use App\Events\WalletTransactionCreatedEvent;
use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreOrderRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductItem;
use App\Models\Shop;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use function Sentry\captureException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = User::currentUser();
        $check_new_user = !Order::whereUserId($user->id)->exists();
        $orders = Order::where('user_id', $user->id)->orderBy('id', 'desc');
        $filter = $request->get('filter', []);
        $orders->when(isset($filter['id']) && $filter['id'] !== null, function ($query) use ($filter) {
            return $query->where('id', $filter['id']);
        })->when(isset($filter['status']) && $filter['status'] !== null, function ($query) use ($filter) {
            return $query->whereIn('status', $filter['status']);
        })->when(isset($filter['category_id']) && $filter['category_id'] !== null, function ($query) use ($filter) {
            return $query->where('category_id', $filter['category_id']);
        });
        $orders = $orders->paginate(10);
        return view('user.order.index', compact('orders', 'check_new_user'));
    }

    /**
     * @throws \Throwable
     */

     public function storeOrder(StoreOrderRequest $request)
     {
         $user = User::currentUser();
         
         // Kiểm tra đã login chưa
         if (!auth()->check()) {
             CommonHelper::flashWarning('Vui lòng đăng nhập để mua hàng');
             return redirect()->route('login');
         }
         
         try {
             DB::beginTransaction();
             
             // Lấy product để kiểm tra
             $product = Product::findOrFail($request->product_id);
             
             // Kiểm tra stock
             if ($product->stock < $request->quantity) {
                DB::rollBack();
                 CommonHelper::flashWarning('Sản phẩm không đủ số lượng. Chỉ còn ' . $product->stock . ' sản phẩm.');
                 return back()->withInput();
             }
             
             // Kiểm tra product_items có đủ không
             $availableItems = ProductItem::where('product_id', $request->product_id)
                 ->whereNull('buyer_id')
                 ->whereNull('order_id')
                 ->limit($request->quantity)
                 ->lockForUpdate()
                 ->get();
             
             if ($availableItems->count() < $request->quantity) {
                DB::rollBack();
                 CommonHelper::flashWarning('Không đủ sản phẩm có sẵn. Chỉ còn ' . $availableItems->count() . ' sản phẩm.');
                 return back()->withInput();
             }
             
             // Tính amount
             $amount = $request->quantity * $request->price;
             
             // Lock wallet để tránh race condition
             $wallet = $user->wallet()->lockForUpdate()->first();
             
             if (!$wallet) {
                DB::rollBack();
                 CommonHelper::flashWarning('Không tìm thấy ví của bạn');
                 return back();
             }
     
             if ($amount > $wallet->balance) {
                DB::rollBack();
                //\Log::error('so du khong du');
                CommonHelper::flashWarning('Số dư của bạn không đủ.');
                return redirect()->back();
             }
             
             // Tạo order
             $order = Order::create([
                 'user_id' => $user->id,
                 'seller_id' => $request->seller_id,
                 'shop_id' => $request->shop_id,
                 'category_id' => $request->category_id,
                 'category_name' => $request->category_name,
                 'product_id' => $request->product_id,
                 'product_name' => $request->product_name,
                 'quantity' => $request->quantity,
                 'price' => $request->price,
                 'amount' => $amount,
                 'status' => OrderStatusEnum::PROCESSING,
                 'note' => $request->note,
             ]);
             
             // Gán product_items cho order và buyer
             foreach ($availableItems as $item) {
                 $item->update([
                     'buyer_id' => $user->id,
                     'order_id' => $order->id,
                 ]);
             }
             
             // Trừ stock sản phẩm
             $product->decrement('stock', $request->quantity);
             
             // Tăng sold
             $product->increment('sold', $request->quantity);
     
             // Trừ tiền wallet người mua
             $wallet->decrement('balance', $amount);
             
             // Tạo transaction cho người mua
             $transaction = Transaction::create([
                 'transaction_hash' => CommonHelper::generateTransactionHash(),
                 'user_id' => $user->id,
                 'transaction_type' => TransactionTypeEnum::PURCHASE,
                 'amount' => $amount, 
                 'note' => "Thanh toán đơn hàng #{$order->id} - {$product->name}",
                 'status' => Transaction::$STATUS_SUCCESS,
             ]);
             
             // Dispatch event
             WalletTransactionCreatedEvent::dispatch($transaction);
             
             DB::commit();
             
             // Gửi notification/email nếu có
             if ($request->email) {
                 // TODO: Gửi email thông báo đơn hàng kèm product items
                 // Mail::to($request->email)->send(new OrderCreated($order, $availableItems));
             }
             
             CommonHelper::flashSuccess('Đặt hàng thành công! Mã đơn hàng: #' . $order->id);
             return redirect()->route('user.orders.show', $order->id);
                 
         } catch (\Exception $e) {
             DB::rollBack();
             \Log::error('Order creation failed: ' . $e->getMessage());
             captureException($e);
             
             CommonHelper::flashError('Có lỗi xảy ra. Vui lòng thử lại!');
             return back()->withInput();
         }
     }

     public function show($id)
     {
        $user = User::currentUser();
        $order = Order::findOrFail($id);

        return view('user.order.show', compact('order'));
     }

     public function confirmOrder($id)
     {
         try {
             DB::beginTransaction();
             
             $order = Order::with('shop')->findOrFail($id);
             
             // 1. Kiểm tra quyền
             if ($order->user_id !== auth()->id()) {
                 CommonHelper::flashError('Bạn không có quyền xác nhận đơn hàng này');
                 return back();
             }
             
             // 2. Kiểm tra trạng thái
             if ($order->status !== OrderStatusEnum::PROCESSING) {
                 CommonHelper::flashError('Đơn hàng không ở trạng thái có thể xác nhận');
                 return back();
             }
             
             // 3. Cập nhật trạng thái đơn hàng
             $order->status = OrderStatusEnum::COMPLETED;
             $order->scan_at = now();
             $order->save();
             
             // ✅ CỘNG TIỀN VÀO VÍ SHOP
            if ($order->shop && $order->shop->walletSeller) {
                // 1. Cộng số dư
                $order->shop->walletSeller->increment('balance', $order->amount);
                
                // 2. Cộng tổng doanh thu
                $order->shop->walletSeller->increment('total_revenue', $order->amount);
                
                // 3. Tạo transaction log
                $transaction = Transaction::create([
                    'transaction_hash' => CommonHelper::generateTransactionHash(),
                    'user_id' => $order->shop_id,
                    'transaction_type' => TransactionTypeEnum::SALE,
                    'amount' => $order->amount, 
                    'note' => "Nhận tiền đơn hàng #{$order->id}",
                    'status' => Transaction::$STATUS_SUCCESS,
                ]);

                // 4. Dispatch event (notification...)
                WalletTransactionCreatedEvent::dispatch($transaction);
            }
             
             DB::commit();
             
             CommonHelper::flashSuccess('Đã xác nhận nhận hàng thành công! Bạn có thể đánh giá đơn hàng này.');
             return back();
             
         } catch (\Exception $e) {
             DB::rollBack();
             
             Log::error('Confirm order failed', [
                 'order_id' => $id,
                 'user_id' => auth()->id(),
                 'error' => $e->getMessage(),
             ]);
             
             CommonHelper::flashError('Có lỗi xảy ra, vui lòng thử lại sau');
             return back();
         }
     }
     
     
     /**
      * Khiếu nại đơn hàng
      */
     public function reportOrder(Request $request, $id)
     {
         $order = Order::findOrFail($id);
         
         // Kiểm tra quyền
         if ($order->user_id !== auth()->id()) {
             CommonHelper::flashError('Bạn không có quyền khiếu nại đơn hàng này');
             return back();
         }
         
         // Validate
         $request->validate([
             'reason' => 'required|string|max:500',
         ]);
         
         try {
             // Tạo khiếu nại
             // TODO: Implement report model
             // OrderReport::create([
             //     'order_id' => $order->id,
             //     'user_id' => auth()->id(),
             //     'reason' => $request->reason,
             //     'status' => 'pending',
             // ]);
             
             // Gửi thông báo cho admin
             // TODO: Implement notification
             
             CommonHelper::flashSuccess('Đã gửi khiếu nại thành công. Chúng tôi sẽ xem xét và phản hồi sớm nhất.');
             return back();
             
         } catch (\Exception $e) {
             Log::error('Report order failed', [
                 'order_id' => $id,
                 'error' => $e->getMessage(),
             ]);
             
             CommonHelper::flashError('Có lỗi xảy ra, vui lòng thử lại');
             return back();
         }
     }
}
