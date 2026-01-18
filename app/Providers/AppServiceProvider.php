<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Review;
use App\Observers\ReviewObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Register any application services.
     */
    public function register(): void
    {
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // if (config('app.APP_DEBUG')) {
        //     \Debugbar::enable();
        // }
        Review::observe(ReviewObserver::class);
        Paginator::useBootstrapFive();
        \View::composer(['user.layout', 'user.dashboard', 'seller.layout', 'seller.dashboard'], function ($view) {
            $alerts = [];
            if (auth()->check()) {
                $alerts = \App\Models\Alert::where('is_active', true)
                    ->where(function ($query) {
                        $query->where('user_id', auth()->id())
                            ->orWhereNull('user_id');
                    })
                    ->orderBy('id', 'desc')
                    ->get();
            }
            \View::share('alerts', $alerts);
        });

        Gate::define('viewPulse', function (User $user) {
            return in_array($user->email, [
                'nguyenthieu9076@gmail.com'
            ]);
        });

        URL::forceScheme(env('REVERB_SCHEME', 'https'));

    }

}
