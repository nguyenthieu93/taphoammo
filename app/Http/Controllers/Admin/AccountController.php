<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateProfileRequest;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class AccountController extends Controller
{

    public function profile()
    {
        return view('admin.account.profile');
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = auth()->guard('admin')->user();
        if (\Hash::check($request->password, $user->password) == false) {
            return redirect()->back()->withErrors(['password' => 'Mật khẩu không chính xác']);
        }
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->new_password) {
            $user->password = bcrypt($request->new_password);
        }
        $user->save();

        return redirect()->route('admin.profile')->with('success', 'Cập nhật thông tin thành công');
    }



}
