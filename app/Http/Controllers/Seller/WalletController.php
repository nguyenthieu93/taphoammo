<?php

namespace App\Http\Controllers\Seller;

use App\Helpers\CommonHelper;
use App\Enums\SellerTransactionTypeEnum;
use App\Events\SellerTransactionCreatedEvent;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\SellerTransaction;
use App\Models\SellerWallet;
use App\Models\Bank;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index(Request $request)
    {   
        $user = User::currentUser();
        $shop = $user->shop->firstOrFail();
        
        if($shop->isInactive()) {
            return view('seller.coming', compact('shop'));
        }
    
        $wallet_seller = $shop->walletSeller;
        $balance_seller = $wallet_seller->balance;
        $revenue_seller = $wallet_seller->total_revenue;
        $total_withdraw = $wallet_seller->total_withdraw;
    
        // Query giao dịch với filter
        $query = SellerTransaction::where('shop_id', $shop->id)
            ->orderBy('created_at', 'desc');
    
        // Lọc theo loại giao dịch
        if ($request->input('filter.transaction_type')) {
            $query->where('transaction_type', $request->input('filter.transaction_type'));
        }
    
        // Lọc theo trạng thái
        if ($request->input('filter.status') !== null && $request->input('filter.status') !== '') {
            $query->where('status', $request->input('filter.status'));
        }
    
        // Lọc theo ngày
        if ($request->input('filter.created_at')) {
            $dates = explode(' - ', $request->input('filter.created_at'));
            if (count($dates) == 2) {
                $query->whereBetween('created_at', [
                    \Carbon\Carbon::parse($dates[0])->startOfDay(),
                    \Carbon\Carbon::parse($dates[1])->endOfDay()
                ]);
            }
        }
    
        $transactions = $query->paginate(20);
    
        return view('seller.wallet.index', compact(
            'wallet_seller',
            'balance_seller',
            'revenue_seller',
            'total_withdraw',
            'transactions'
        ));
    }
    public function createPin()
    {
        $user = auth()->user();
        $wallet = $user->shop?->walletSeller;
        
        if (!$wallet) {
            return redirect()->back()->with('error', 'Không tìm thấy ví');
        }
        
        // Nếu đã có PIN rồi thì redirect về dashboard
        if ($wallet->pin) {
            return redirect()->route('user.seller.dashboard')->with('error', 'Bạn đã thiết lập mã PIN rồi');
        }
        
        return view('seller.wallet.create-pin');
    }

    public function storePin(Request $request)
    {
        $request->validate([
            'pin' => 'required|digits:6|confirmed',
        ], [
            'pin.required' => 'Vui lòng nhập mã PIN',
            'pin.digits' => 'Mã PIN phải có đúng 6 chữ số',
            'pin.confirmed' => 'Mã PIN xác nhận không khớp',
        ]);
        
        $user = auth()->user();
        $wallet = $user->shop?->walletSeller;
        
        if (!$wallet) {
            return redirect()->back()->with('error', 'Không tìm thấy ví');
        }
        
        if ($wallet->pin) {
            return redirect()->route('user.seller.dashboard')->with('error', 'Bạn đã thiết lập mã PIN rồi');
        }
        
        // Hash và lưu PIN
        $wallet->pin = Hash::make($request->pin);
        $wallet->save();

        CommonHelper::flashSuccess(__('Thiết lập mã PIN thành công!'));
        return redirect()->route('user.seller.dashboard');
    }

    public function verifyPin(Request $request)
    {
        $request->validate([
            'pin' => 'required|digits:6',
        ]);
        
        $user = auth()->user();
        $wallet = $user->shop?->walletSeller;
        
        // Kiểm tra có wallet không
        if (!$wallet) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy ví'
            ], 404);
        }
        
        // Kiểm tra đã có PIN chưa
        if (!$wallet->pin) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn chưa thiết lập mã PIN. Vui lòng thiết lập mã PIN trước.'
            ], 400);
        }
        
        // Verify PIN
        if (!Hash::check($request->pin, $wallet->pin)) {
            return response()->json([
                'success' => false,
                'message' => 'Mã PIN không đúng. Vui lòng thử lại.'
            ], 401);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Xác thực thành công'
        ]);
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:50000',
        ]);
        
        $user = User::currentUser();
        
        try {
            // 1. Kiểm tra bank
            $bank = Bank::where('user_id', $user->id)->first();
            if (!$bank) {
                return response()->json([
                    'success' => false,
                    'message' => __('message.seller.must-update-bank-info'),
                ]);
            }
            
            // 2. Kiểm tra wallet
            $wallet = $user->shop?->walletSeller;
            if (!$wallet) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy ví',
                ], 404);
            }
            
            // 3. Xử lý số tiền
            $amount = $request->amount;
            $amount = str_replace(',', '', $amount);
            $amount = (int) $amount;
            
            $balance = $wallet->balance;
            
            if ($balance < $amount) {
                return response()->json([
                    'success' => false,
                    'message' => __('message.seller.over-balance', ['balance' => number_format($balance)]),
                ]);
            }
            
            if ($amount < config('core.seller.min_withdraw')) {
                return response()->json([
                    'success' => false,
                    'message' => __('message.seller.min-withdraw', ['amount' => number_format(config('core.seller.min_withdraw'))]),
                ]);
            }
            
            // 4. Trừ tiền wallet
            $wallet->balance -= $amount;
            $wallet->save();
            
            // 5. Tạo transaction
            $transaction = SellerTransaction::create([
                'user_id' => $user->id,
                'shop_id' => $user->shop->id,
                'transaction_type' => SellerTransactionTypeEnum::WITHDRAW,
                'amount' => $amount,
                'status' => SellerTransaction::$STATUS_PENDING,
                'note' => 'Rút tiền về ngân hàng: '.$bank->bank_name.' - '.$bank->bank_number.' - '.$bank->placeholder,
            ]);
            
            // 6. Dispatch event
            SellerTransactionCreatedEvent::dispatch($transaction);

            return response()->json([
                'success' => true,
                'message' => __('message.seller.withdraw-success'),
            ]);
            
        } catch (\Exception $e) {
            captureException($e);
            
            return response()->json([
                'success' => false,
                'message' => __('message.seller.withdraw-fail'),
            ], 500);
        }
    }
}
