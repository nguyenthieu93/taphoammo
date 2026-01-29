<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminDomain
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // dd([
        //     'Middleware đang chạy!' => true,
        //     'Admin Domain từ config' => config('custom.admin_domain'),
        //     'Domain hiện tại' => $request->getHost(),
        //     'Full URL' => $request->fullUrl()
        // ]);
        $adminDomain = config('custom.admin_domain');
        $currentHost = $request->getHost();

        // Kiểm tra xem có đang truy cập từ admin domain không
        if ($currentHost !== $adminDomain) {
            // Nếu không phải admin domain, chặn hoặc redirect
            abort(404);
            
            // Hoặc redirect về trang chủ
            // return redirect()->to(config('app.url'));
        }

        return $next($request);
    }
}