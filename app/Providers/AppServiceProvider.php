<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use App\Models\Order;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('resend-confirmation-email', function (Request $request) {
            $userId = $request->user()->id;
            $orderId = $request->route('order');
            if ($orderId instanceof Order) {
                $orderId = $orderId->id;
            }
            return Limit::perMinute(3)->by($userId . ':' . $orderId);
        });

        RateLimiter::for('api-login', function (Request $request) {
            $email = $request->input('email');
            $email = is_string($email) ? strtolower($email) : '';
            return Limit::perMinute(5)->by($email . '|' . $request->ip());
        });

        RateLimiter::for('api-register', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
    }
}
