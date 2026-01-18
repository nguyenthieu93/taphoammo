<?php

namespace App\Http\Controllers\User;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Models\Bank;
use App\Models\User;
use App\Models\UserTelegram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Redirect;
use Laravel\Socialite\Facades\Socialite;
use Psy\Util\Str;

class AccountController extends Controller
{

    public function profile()
    {
        return view('user.account.profile');
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = User::currentUser();
        if (\Hash::check($request->password, $user->password) == false) {
            return redirect()->back()->withErrors(['password' => __('message.profile.password-wrong')]);
        }
        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->new_password) {
            $user->password = bcrypt($request->new_password);
        }
        $user->save();
        $user->updateOptions(['timezone' => $request->timezone]);

        return redirect()->route('user.profile')->with('success', __('message.profile.update-success'));
    }

    public function bank()
    {
        $bank = Bank::where('user_id', User::currentUser()->id)->first();
        $bank_name = $bank ? $bank->bank_name : '';
        $bank_number = $bank ? $bank->bank_number : '';
        $placeholder = $bank ? $bank->placeholder : '';

        return view('user.account.bank', compact('bank_name', 'bank_number', 'placeholder'));
    }

    public function bankStore(Request $request)
    {
        $request->validate([
            'bank_name' => 'required',
            'bank_number' => 'required',
            'placeholder' => 'required',
        ], [
            'bank_name.required' => __('message.profile.bank-name-required'),
            'bank_number.required' => __('message.profile.bank-number-required'),
            'placeholder.required' => __('message.profile.placeholder-required'),
        ]);
        $data = [
            'user_id' => User::currentUser()->id,
            'bank_name' => $request->bank_name,
            'bank_number' => $request->bank_number,
            'placeholder' => $request->placeholder,
        ];
        Bank::updateOrCreate(['user_id' => User::currentUser()->id], $data);

        return redirect()->route('user.bank')->with('success', __('message.profile.bank-update-success'));
    }

    public function completedTour()
    {
        User::currentUser()->updateOptions(['completed_tour' => true]);
        return ['status' => 'success'];
    }

    public function initNewUser(Request $request)
    {
        $timezone = $request->get('timezone', 'Asia/Ho_Chi_Minh');
        $country = $request->get('country', 'VN');
        $city = $request->get('city', '');
        $ip = $request->get('ip', '');
        $user = User::currentUser();
        if (strtolower($country) == 'vn') {
            $lang = 'vi';
        } else {
            $lang = 'en';
        }
        $new_options = [
            'timezone' => $timezone,
            'country' => $country,
            'lang' => $lang,
            'city' => $city,
            'ip' => $ip,
        ];
        $user->updateOptions($new_options);
        return ['status' => 'success'];
    }

}
