<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Helpers\CommonHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use PragmaRX\Google2FA\Google2FA;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TwoFactorAuthController extends Controller
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * Hiển thị trang setup 2FA
     */
    public function enable()
    {
        $user = User::currentUser();
        
        // Kiểm tra đã bật 2FA chưa
        if ($user->secret_code) {
            CommonHelper::flashWarning(__('account.2fa.2fa-activated'));
            return redirect()->route('user.dashboard');
        }

        // Tạo secret key mới
        $secretKey = $this->google2fa->generateSecretKey();

        // Tạo QR Code URL
        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secretKey
        );

        // Generate QR Code SVG
        $qrCodeSvg = QrCode::format('svg')
            ->size(200)
            ->generate($qrCodeUrl);

        return view('user.account.two-factor-setup', compact('qrCodeSvg', 'secretKey'));
    }

    /**
     * Xử lý bật 2FA
     */
    public function postEnable(Request $request)
    {
        // Validation
        $validator = Validator::make($request->all(), [
            'secret' => 'required|string',
            'code' => 'required|string|size:6|regex:/^[0-9]{6}$/',
        ], [
            'secret.required' => __('account.2fa.error-secret-required'),
            'code.required' => __('account.2fa.error-code-required'),
            'code.size' => __('account.2fa.error-code-length'),
            'code.regex' => __('account.2fa.error-code-format'),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::currentUser();
            $secretKey = $request->input('secret');
            $verificationCode = $request->input('code');

            // Verify mã xác thực
            $valid = $this->google2fa->verifyKey($secretKey, $verificationCode);

            if (!$valid) {
                return response()->json([
                    'success' => false,
                    'message' => __('account.2fa.error-wrong-code'),
                ], 400);
            }

            // Lưu secret key vào database
            DB::beginTransaction();
            try {
                $user->secret_code = $secretKey;
                $user->save();
                
                // Đánh dấu session đã verify 2FA
                session(['2fa_verified' => true]);
                
                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => __('account.2fa.notification-success'),
                    'redirect' => route('user.dashboard')
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('2FA Enable Error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => __('account.2fa.occurred-error'),
            ], 500);
        }
    }

    /**
     * Hiển thị trang verify 2FA
     */
    public function verify()
    {
        $user = User::currentUser();
        
        if (!$user->secret_code) {
            CommonHelper::flashError(__('account.2fa.2fa-not-active'));
            return redirect()->route('user.dashboard');
        }

        // Nếu đã verify rồi thì redirect
        if (session('2fa_verified')) {
            return redirect()->route('user.dashboard');
        }

        return view('user.account.two-factor-verify');
    }

    /**
     * Xử lý verify 2FA
     */
    public function postVerify(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'code' => 'required|string|size:6|regex:/^[0-9]{6}$/',
            ], [
                'code.required' => __('account.2fa.error-code-required'),
                'code.size' => __('account.2fa.error-code-length'),
                'code.regex' => __('account.2fa.error-code-format'),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first(),
                'errors' => $e->errors()
            ], 422);
        }

        try {
            $user = User::currentUser();
            $verificationCode = $request->input('code');

            // Verify mã xác thực
            $valid = $this->google2fa->verifyKey($user->secret_code, $verificationCode);

            if (!$valid) {
                return response()->json([
                    'success' => false,
                    'message' => __('account.2fa.error-wrong-code'),
                ], 400);
            }

            // Đánh dấu session đã verify 2FA
            session(['2fa_verified' => true]);

            // Cập nhật last_activity
            $user->last_activity = now();
            $user->save();

            return response()->json([
                'success' => true,
                'message' => __('account.2fa.notification-verify-success'),
                'redirect' => route('user.dashboard')
            ]);

        } catch (\Exception $e) {
            Log::error('2FA Verify Error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => __('account.2fa.occurred-error'),
            ], 500);
        }
    }

    /**
     * Tắt 2FA
     */
    public function disable(Request $request)
    {
        $user = User::currentUser();

        if (!$user->secret_code) {
            CommonHelper::flashError(__('account.2fa.2fa-not-active'));
            return redirect()->route('user.profile');
        }

        // Yêu cầu verify mã 2FA trước khi tắt (bảo mật hơn)
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|size:6|regex:/^[0-9]{6}$/',
        ], [
            'code.required' => __('account.2fa.error-code-required'),
            'code.size' => __('account.2fa.error-code-length'),
            'code.regex' => __('account.2fa.error-code-format'),
        ]);

        if ($validator->fails()) {
            CommonHelper::flashError($validator->errors()->first());
            return redirect()->back();
        }

        // Verify mã xác thực
        $valid = $this->google2fa->verifyKey($user->secret_code, $request->input('code'));

        if (!$valid) {
            CommonHelper::flashError(__('account.2fa.error-wrong-code'));
            return redirect()->back();
        }

        try {
            DB::beginTransaction();

            // Xóa secret code
            $user->secret_code = null;
            $user->save();

            // Xóa session 2fa_verified
            session()->forget('2fa_verified');

            DB::commit();

            CommonHelper::flashSuccess(__('account.2fa.notification-disabled'));
            return redirect()->route('user.profile');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('2FA Disable Error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'trace' => $e->getTraceAsString()
            ]);

            CommonHelper::flashError(__('account.2fa.occurred-error'));
            return redirect()->back();
        }
    }
}