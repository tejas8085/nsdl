<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckDomain
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if ($user && $user->domain_name !== $request->getHost()) {
            abort(403, 'Unauthorized access for this domain.');
        }

        return $next($request);
    }
}
