<?php

namespace App\Providers;

use App\Models\Notification;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('layout2.nav', function ($view) {
            $user = auth()->user();
            if (! $user) {
                $view->with([
                    'navNotifications' => collect(),
                    'navNotificationCount' => 0,
                ]);

                return;
            }

            $navNotifications = Notification::where('user_id', $user->id)
                ->orderByDesc('id')
                ->limit(5)
                ->get();

            $navNotificationCount = Notification::where('user_id', $user->id)
                ->unread()
                ->count();

            $view->with(compact('navNotifications', 'navNotificationCount'));
        });
    }
}
