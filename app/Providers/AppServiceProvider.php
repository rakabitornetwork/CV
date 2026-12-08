<?php

namespace App\Providers;

use App\Models\Message;
use App\Models\Profile;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        RateLimiter::for('contact', fn (Request $request): Limit => Limit::perMinutes(10, 3)->by($request->ip()));
        RateLimiter::for('login', fn (Request $request): Limit => Limit::perMinute(5)->by($request->ip()));

        View::composer('admin.*', function ($view): void {
            $view->with('unreadMessagesCount', Message::query()->unread()->count());
        });

        View::composer(['admin.*', 'auth.*'], function ($view): void {
            $view->with('siteProfile', Profile::query()->first());
        });
    }
}
