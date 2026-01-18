<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use function Sentry\captureException;

class CommonController extends Controller
{
    public function changeLanguage($lang)
    {
        if (auth()->check()) {
            $user = auth()->user();
            $options = $user->options;
            $options['lang'] = $lang;
            $user->options = $options;
            $user->save();
        } else {
            session()->put('lang', $lang);
        }
        return back();
    }


    public function coming()
    {
        return view('user.common.coming');
    }
    public function privacy()
    {
        return view('user.common.privacy');
    }
    public function term()
    {
        return view('user.common.term');
    }
    public function contact()
    {
        return view('user.common.contact');
    }
}
