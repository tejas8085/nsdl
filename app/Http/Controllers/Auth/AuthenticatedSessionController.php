<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
{
    $host = request()->getHost();
    $user = DB::table('users')->where('domain_name', $host)->first();
    $companyName = $user ? $user->company_name : 'TPiPay';

    // ✅ Prevent logged-in users from seeing login page
    if (auth()->check()) {
        $loggedInUser = auth()->user();
        switch ($loggedInUser->role) {
            case 'superadmin':
            case 'reseller':
            case 'staff':
            case 'legal':
            case 'account':
            case 'support':
                return redirect()->route('admin.dashboard.stats');
            case 'enduser':
                return redirect()->route('enduser.dashboard');
            default:
                Auth::logout();
                abort(403, 'Unauthorized');
        }
    }

    return view('auth.login', compact('companyName'));
}



    /**
     * Handle an incoming authentication request.
     */
   public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate(); // This will validate credentials
    $request->session()->regenerate();

    $user = Auth::user();

    // ✅ Step 1: Get the domain of the current request
    $currentDomain = $request->getHost(); // e.g., nsdl.tpipay.ai
    \Log::info("Login attempt from domain: {$currentDomain}");

    // ✅ Step 2: Check that user's domain matches the current domain
    if ($user->domain_name !== $currentDomain) {
        Auth::logout();
        return redirect()->route('login')
            ->withErrors(['domain' => 'You are not allowed to login from this domain.']);
    }

    // ✅ Step 3: Optional: Check company name if needed
    // if ($user->company_name !== 'ExpectedCompanyName') {
    //     Auth::logout();
    //     return redirect()->route('login')
    //         ->withErrors(['company' => 'Unauthorized company.']);
    // }

    // ✅ Step 4: Redirect based on role
    if ($user->role === 'superadmin') {
        return redirect()->route('admin.dashboard.stats');
    } elseif ($user->role === 'reseller') {
        return redirect()->route('admin.dashboard.stats');
    }
    elseif ($user->role === 'staff') {
        return redirect()->route('admin.dashboard.stats');
    }elseif ($user->role === 'legal') {
        return redirect()->route('admin.dashboard.stats');
    }elseif ($user->role === 'account') {
        return redirect()->route('admin.dashboard.stats');
    } elseif ($user->role === 'support') {
        return redirect()->route('admin.dashboard.stats');
    }
    elseif ($user->role === 'enduser') {
        if (!$user->endUserOnboarding || $user->endUserOnboarding->status === null) {
            return redirect()->route('enduser.dashboard');
        }
        return redirect()->route('enduser.dashboard');
    }

    // Fallback
    Auth::logout();
    abort(403, 'Unauthorized');
}
 /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
