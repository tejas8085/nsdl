<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\ServiceMiddleware; // <-- new middleware for service access

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your "home" route for your application.
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, etc.
     */
    public function boot(): void
    {
        // Register route middleware aliases
        Route::aliasMiddleware('role', RoleMiddleware::class);         // Role-based access
        Route::aliasMiddleware('service', ServiceMiddleware::class);   // Service-based access

        $this->routes(function () {
            // API routes
            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));

            // Web routes
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
