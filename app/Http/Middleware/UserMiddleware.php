<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('user.login');
        }

        Cache::put('user-online-' . auth()->id(), true, now()->addMinutes(3));
        auth()->user()->update(['last_activity' => now()]);
        return $next($request);
    }
}
