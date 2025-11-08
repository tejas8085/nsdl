<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Alert;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Attach active alerts to every view
        View::composer('*', function ($view) {
            $user = Auth::user();
            $alerts = collect();

            if ($user && $user->role === 'enduser') {
                $now = now();

                $alerts = Alert::where('status', 'active')
                    ->whereJsonContains('target_roles', 'enduser')
                    ->whereJsonContains('type', 'web')
                    ->where(function ($query) use ($now) {
                        $query->whereNull('start_time')->orWhere('start_time', '<=', $now);
                    })
                    ->where(function ($query) use ($now) {
                        $query->whereNull('end_time')->orWhere('end_time', '>=', $now);
                    })
                    ->orderByDesc('start_time')
                    ->get();
            }

            $view->with('activeAlerts', $alerts);
        });
    }
}
