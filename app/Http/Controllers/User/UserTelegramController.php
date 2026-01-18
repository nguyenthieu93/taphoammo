<?php

namespace App\Http\Controllers\User;
 use App\Helpers\CommonHelper;
 use App\Http\Controllers\Controller;
 use App\Models\User;
 use App\Models\UserTelegram;
 use App\Notifications\GeneralNotification;
 use Illuminate\Http\Request;
 use Illuminate\Support\Facades\Crypt;
 use Illuminate\Support\Facades\Redirect;
 use Laravel\Socialite\Facades\Socialite;
 use Illuminate\Support\Str;
class UserTelegramController extends Controller
{
    public function linkTelegram(Request $request)
    {
        $user = User::currentUser();
        $token = Str::uuid();
        $url = 'https://telegram.me/addlikenet_bot?start='.$token;
        $telegram_chat_id;
        $telegram_name;
        $telegram_username;
        
            $userTelegram = UserTelegram::where('user_id', $user->id)->first();
            if(!$userTelegram) {
                $data['user_id'] = $user->id;
                $data['user_site'] = $user->site_id;
                $userTelegram = UserTelegram::create($data);
            }
            //UserTelegram::where('user_id', $user->id)->update(array('' => $value));
        
        //return redirect()->away($url);
    }

    public function unlinkTelegram() {
        $user = User::currentUser();
        $userTelegram = UserTelegram::where('user_id', $user->id)->first();
        if($userTelegram) {
            UserTelegram::where('user_id', $user->id)->update(array($userTelegram->chat_id => NULL, $userTelegram->telegram_name => NULL, $userTelegram->telegram_username => NULL));
        }
    }

}
