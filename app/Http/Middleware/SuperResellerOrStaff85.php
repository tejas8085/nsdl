<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperResellerOrStaff85
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (
            $user &&
            (in_array($user->role, ['superadmin', 'reseller']) ||
            ($user->role === 'staff' && $user->id == 144))
        ) {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}
