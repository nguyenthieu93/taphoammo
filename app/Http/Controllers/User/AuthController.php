<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\ForgotPasswordRequest;
use App\Http\Requests\User\LoginRequest;
use App\Http\Requests\User\RegisterRequest;
use App\Jobs\SendMailForgotPassword;
use App\Mail\ResetPasswordMail;
use App\Models\User;
use App\Models\Wallet;
use App\Rules\ValidateTurnstileRule;
use App\Rules\ValidateRecaptchaRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use function Sentry\captureException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $link_register_google = route('user.login.provider', ['provider' => 'google']);

        return view('user.auth.register', ['link_register_google' => $link_register_google]);
    }

    public function posRegister(RegisterRequest $request)
    {
        try {
            DB::beginTransaction();
            $data = $request->except('_token', 'password_confirmation');
            $data['password'] = Hash::make($request->get('password'));
            $data['avatar'] = 'https://api.dicebear.com/9.x/pixel-art/svg?seed=' . str_replace(' ', '+', $request->get('name'));
            $data['options'] = [

            ];
            $user = User::create($data);
            Wallet::create([
                'user_id' => $user->id,
                'balance' => 0,
            ]);
            $user->initOptions();
            auth()->login($user, true);
            DB::commit();

            return redirect()->route('user.dashboard');
        } catch (\Exception $e) {
            DB::rollBack();
            captureException($e);
            return redirect()->route('user.register')->withErrors(['email' => __('message.general.occurred-error')]);
        }

    }

    public function login()
    {
        return view('user.auth.login');
    }

    public function posLoginWithEmail(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return redirect()->back()->withErrors(['email' => __('message.auth.credentials-wrong')]);
        }
        $remember = $request->has('remember');
        auth()->login($user, $remember);

        return redirect()->route('user.profile');
    }

    public function loginProvider(Request $request, $provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function loginProviderCallback(Request $request, $provider)
    {
        try {
            DB::beginTransaction();
            $user_provider = Socialite::driver($provider)->user();
            $email = trim($user_provider->email);
            $user = User::where('provider_user_id', $user_provider->id);
            if (!empty($email)) {
                $user = $user->orWhere('email', $email);
            }
            $user = $user->first();
            if (!$user) {
                $user = User::create([
                    'provider_user_id' => $user_provider->id,
                    'avatar' => $user_provider->avatar,
                    'name' => $user_provider->name,
                    'email' => $user_provider->email,
                    'password' => Hash::make(time()),
                    'options' => [],
                ]);
                Wallet::create([
                    'user_id' => $user->id,
                    'balance' => 0,
                ]);
                $user->initOptions();
            }
            auth()->login($user, true);
            $user->update([
                'avatar' => $user_provider->avatar,
            ]);
            DB::commit();

            return redirect()->route('user.dashboard');
        } catch (\Exception $e) {
            DB::rollBack();
            captureException($e);
            return redirect()->route('user.login')->withErrors(['email' => __('message.general.occurred-error')]);
        }

    }

    public function forgotPassword()
    {
        return view('user.auth.forgot-password');
    }

    public function sendResetPasswordEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            //'g-recaptcha-response' => ['required', new ValidateRecaptchaRule()],
            'cf-turnstile-response' => ['required', new ValidateTurnstileRule()],
        ], [
            'cf-turnstile-response.required' => __('message.auth.not-robot'),
            'email.required' => __('message.general.required-email'),
            'email.email' => __('message.general.email-invalid'),
        ]);
        $email = $request->get('email');
        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->back()->withErrors(['email' => __('message.general.email-not-exist')]);
        }
        $token = Str::uuid();
        $user->update(['reset_password_token' => $token, 'reset_password_token_expired_at' => now()->addMinutes(30)]);
        Mail::to($email)->send(new ResetPasswordMail($token));
        return redirect()->route('user.forgot-password.success');
    }

    public function showSuccessSendMail()
    {
        return view('user.auth.success-send-link-reset-password');
    }

    public function resetPassword($token)
    {
        $user = User::where('reset_password_token', $token)->where('reset_password_token_expired_at', '>', now())->first();
        if (!$user) {
            return redirect()->route('user.login')->withErrors(['token' => __('message.auth.link-reset-password-invalid')]);
        }
        return view('user.auth.reset-password', ['token' => $token]);
    }

    public function postResetPassword(Request $request, $token)
    {
        $user = User::where('reset_password_token', $token)->where('reset_password_token_expired_at', '>', now())->first();
        if (!$user) {
            return redirect()->route('user.login')->withErrors(['token' => __('message.auth.link-reset-password-invalid')]);
        }
        $request->validate([
            'password' => 'required|min:6|confirmed',
            //'g-recaptcha-response' => ['required', new ValidateRecaptchaRule()],
            'cf-turnstile-response' => ['required', new ValidateTurnstileRule()],
        ], [
            'password.required' => __('message.auth.password-required'),
            'password.min' => __('message.auth.password-min'),
            'password.confirmed' => __('message.auth.password-confirmed'),
            'cf-turnstile-response.required' => __('message.auth.not-robot'),
        ]);
        $user->update(['password' => Hash::make($request->get('password')), 'reset_password_token' => null, 'reset_password_token_expired_at' => null]);
        return redirect()->route('user.login')->with('success', __('message.auth.password-reset-success'));
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('user.dashboard');
    }
}
