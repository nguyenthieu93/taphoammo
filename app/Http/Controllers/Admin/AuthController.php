<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use App\Http\Requests\User\ForgotPasswordRequest;
use App\Jobs\SendMailForgotPassword;
use App\Models\Admin;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function login()
    {
        return view('admin.auth.login');
    }

    public function posLoginWithEmail(LoginRequest $request)
    {
        $user = Admin::where('email', $request->email)->first();
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return redirect()->back()->withErrors(['email' => 'Email hoặc mật khẩu không chính xác']);
        }
        $remember = $request->has('remember');
        auth()->guard('admin')->login($user, $remember);

        return redirect()->route('admin.dashboard');
    }

    public function forgotPassword()
    {
        return view('admin.auth.forgot-password');
    }

    public function posForgotPassword(ForgotPasswordRequest $request)
    {
        $email = $request->get('email');
        $user = User::where('email', $email)->first();
        if (! $user) {
            return redirect()->back()->withErrors(['email' => 'Email không tồn tại']);
        }
        $token = time();
        $user->update(['remember_token' => $token]);
        $sendMailForgotPassword = new SendMailForgotPassword(auth()->user());
        $this->dispatch($sendMailForgotPassword);

        // send mail
        return redirect()->back()->with('success', 'Vui lòng kiểm tra email để lấy lại mật khẩu');
    }

    public function logout()
    {
        auth()->logout();

        return redirect()->route('admin.login');
    }
}
