<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) { 
        // Lấy secret_code hiện tại của user
        $secretCode = auth()->user()->secret_code;
        
        // Kiểm tra, nếu có secret_code và chưa có session 2fa_verified
        // Thực hiện redirect tới màn hình nhập Authentication code
        if ($secretCode && !session("2fa_verified")) {
            return redirect()->route("user.two-factor-auth.verify");
        }

    }  

        return $next($request);
    }
}
