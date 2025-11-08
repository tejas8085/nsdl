<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;



class EnsurePayment
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if ($user && $user->role === 'enduser' && $user->is_paid == 0) {
            return redirect()->route('payment.page');
        }

        return $next($request);
    }
}
