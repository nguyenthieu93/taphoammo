<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Enums\TransactionTypeEnum;
use App\Events\WalletTransactionCreatedEvent;
use App\Http\Requests\User\CreateShopRequest;
use App\Http\Requests\User\UpdateShopRequest;
use App\Helpers\CommonHelper;
use App\Models\Shop;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletSeller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ShopController extends Controller
{
    public function index()
    {
        $user = User::currentUser();
        $shop = $user->shop;
        if($shop) {
            CommonHelper::flashSuccess('Bạn đã có gian hàng rồi');
            return redirect()->route('user.seller.dashboard');
        }
        return view('user.shop.index');
    }

    public function create()
    {
        $user = User::currentUser();
        $shop = $user->shop;
        if($shop) {
            CommonHelper::flashSuccess('Bạn đã có gian hàng rồi');
            return redirect()->route('user.seller.dashboard');
        }
        return view('user.shop.create');
    }

    public function store(CreateShopRequest $request)
    {
        try {
            $user = User::currentUser();
            $wallet = $user->wallet()->lockForUpdate()->first();
            $minWallet = config('core.min_wallet');
            
            DB::beginTransaction();
            
            if($minWallet > $wallet->balance) {
                CommonHelper::flashWarning(__('Số dư của bạn cần có 200.000VND'));
                return redirect()->route('user.shop.index');
            }

            // Xử lý upload logo
            $logoPath = null;
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $logoPath = $file->store('shops/logos', 'public');
            } else {
                //dd('No file uploaded');
            }

            // Xử lý contact - loại bỏ các contact trống
            $contacts = [];
            if ($request->has('contact')) {
                foreach ($request->contact as $contact) {
                    if (!empty($contact['type']) && !empty($contact['value'])) {
                        $contacts[] = [
                            'type' => $contact['type'],
                            'value' => $contact['value']
                        ];
                    }
                }
            }

            $shop = Shop::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'slug' => $request->slug,
                'description' => $request->description,
                'logo' => $logoPath,
                'contact' => !empty($contacts) ? json_encode($contacts) : null,
                'status' => Shop::STATUS_INACTIVE,
            ]);

            $wallet_shop = WalletSeller::create([
                'user_id' => $user->id,
                'shop_id' => $shop->id,
                'balance' => 0,
                'total_revenue' => 0,
                'total_withdraw' => 0,
            ]);
            $wallet->update([
                'balance' => $wallet->balance - $minWallet,
                'hold_balance' => $minWallet,
            ]);

            $transaction = Transaction::create([
                'transaction_hash' => CommonHelper::generateTransactionHash(),
                'user_id' => $user->id,
                'transaction_type' => TransactionTypeEnum::ESCROW,
                'amount' => $minWallet,
                'note' => "Mở shop: $shop->name",
                'status' => Transaction::$STATUS_SUCCESS,
            ]);
            WalletTransactionCreatedEvent::dispatch($transaction);

            // Update role user thành seller
            $user->update(['role' => 'seller']);

            DB::commit();

            CommonHelper::flashSuccess('Đăng ký gian hàng thành công! Vui lòng chờ admin duyệt.');
            return redirect()->route('user.seller.dashboard');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Xóa logo nếu đã upload
            if (isset($logoPath) && $logoPath) {
                Storage::disk('public')->delete($logoPath);
            }
            
            CommonHelper::flashError('Có lỗi xảy ra: ' . $e->getMessage());
            return back()->withInput();
        }
    }

        /**
     * Edit shop
     */
    public function edit($id)
    {
        $user = User::currentUser();
        $shop = Shop::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();
        
        return view('user.shop.edit', compact('shop'));
    }

    /**
     * Update shop
     */
    public function update(UpdateShopRequest $request, $id)
{
    try {
        $user = User::currentUser();
        $shop = Shop::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();
        
        DB::beginTransaction();

        $oldLogoPath = $shop->logo;
        $logoPath = $oldLogoPath;
        
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            
            if ($file->isValid()) {
                // Upload
                $logoPath = $file->store('shops/logos', 'public');
                
                // Log::info('After upload', [
                //     'logo_path' => $logoPath,
                //     'full_path' => storage_path('app/public/' . $logoPath),
                //     'file_exists' => file_exists(storage_path('app/public/' . $logoPath)),
                //     'storage_exists' => Storage::disk('public')->exists($logoPath),
                // ]);
                
                // Xóa logo cũ
                if ($oldLogoPath && Storage::disk('public')->exists($oldLogoPath)) {
                    Storage::disk('public')->delete($oldLogoPath);
                    //Log::info('Old logo deleted', ['path' => $oldLogoPath]);
                }
            } else {
                Log::error('File invalid', ['error' => $file->getError()]);
            }
        }

        // Xử lý contact
        $contactData = $shop->contact;
        
        if ($request->has('contact')) {
            $contacts = [];
            foreach ($request->contact as $contact) {
                if (!empty($contact['type']) && !empty($contact['value'])) {
                    $contacts[] = [
                        'type' => $contact['type'],
                        'value' => $contact['value']
                    ];
                }
            }
            
            if (!empty($contacts)) {
                $contactData = json_encode($contacts);
            } elseif ($request->input('contact') !== null) {
                $contactData = null;
            }
        }

        // Update shop
        $shop->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'logo' => $logoPath,
            'contact' => $contactData,
        ]);

        DB::commit();

        // Log::info('Shop updated', [
        //     'shop_id' => $shop->id,
        //     'logo_in_db' => $logoPath,
        // ]);

        CommonHelper::flashSuccess('Cập nhật thông tin shop thành công!');
        return redirect()->route('user.seller.dashboard');

    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('Shop update failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        
        if (isset($logoPath) && $logoPath !== $oldLogoPath && Storage::disk('public')->exists($logoPath)) {
            Storage::disk('public')->delete($logoPath);
        }
        
        CommonHelper::flashError('Có lỗi xảy ra: ' . $e->getMessage());
        return back()->withInput();
    }
}

    /**
     * Stop/Pause shop
     */
    public function stop($id)
    {
        try {
            $user = User::currentUser();
            $shop = Shop::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();
            
            // Toggle status giữa active và inactive
            if ($shop->isActive()) {
                $shop->update(['status' => Shop::STATUS_INACTIVE]);
                CommonHelper::flashSuccess('Đã tạm dừng shop');
            } else {
                $shop->update(['status' => Shop::STATUS_ACTIVE]);
                CommonHelper::flashSuccess('Đã kích hoạt lại shop');
            }
            
            return back();
        } catch (\Exception $e) {
            CommonHelper::flashError('Có lỗi xảy ra: ' . $e->getMessage());
            return back();
        }
    }

    /**
     * Xóa logo shop
     */
    public function deleteLogo()
{
    try {
        $user = User::currentUser();
        $shop = $user->shop()->firstOrFail();
        
        if (!$shop->logo) {
            CommonHelper::flashWarning('Shop không có logo');
            return back();
        }
        
        // Xóa file nếu tồn tại (an toàn)
        if (Storage::disk('public')->exists($shop->logo)) {
            Storage::disk('public')->delete($shop->logo);
        }
        
        // Xóa logo trong database
        $shop->update(['logo' => null]);
        
        CommonHelper::flashSuccess('Đã xóa logo shop thành công! ✅');
        
        return back();
        
    } catch (\Exception $e) {
        CommonHelper::flashError('Có lỗi xảy ra: ' . $e->getMessage());
        return back();
    }
}
}