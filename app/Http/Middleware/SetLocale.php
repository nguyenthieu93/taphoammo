<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $lang = auth()->user()->options['lang'] ?? config('app.locale');
        } else {
            $lang = session()->get('lang', config('app.locale'));
        }
        app()->setLocale($lang);
        return $next($request);
    }
}
