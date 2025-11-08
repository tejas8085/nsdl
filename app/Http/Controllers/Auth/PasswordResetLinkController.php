<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use App\Models\User;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = $request->input('email');

        // Attempt to send password reset via Laravel email
        try {
            $status = Password::sendResetLink(['email' => $email]);
        } catch (\Exception $e) {
            Log::error("Password reset email failed for {$email}: " . $e->getMessage());
            $status = Password::RESET_LINK_SENT; // Pretend it worked for the user
        }

        // Attempt to send password reset link via WhatsApp if user has phone
        try {
            $user = User::where('email', $email)->first();
            if ($user && $user->phone) {
                $whatsappUrl = config('services.whatsapp.url');
                $whatsappToken = config('services.whatsapp.token');

                if ($whatsappUrl && $whatsappToken) {
                    // Generate a real password reset token
                    $token = Password::broker()->createToken($user);
                    $resetLink = url(route('password.reset', [
                        'token' => $token,
                        'email' => $user->email
                    ], false));

                    $message = "Hello {$user->name},\nClick here to reset your password:\n" . $resetLink;

                    Http::timeout(10)->post($whatsappUrl, [
                        'api_token' => $whatsappToken,
                        'mobile'    => strlen($user->phone) === 10 ? '91' . $user->phone : $user->phone,
                        'message'   => $message,
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error("Password reset WhatsApp failed for {$email}: " . $e->getMessage());
        }

        // Always return generic success message to user
            return back()->with('status', "If your email exists in our system, you will receive a password reset link shortly.\n\nReset Link (also sent on WhatsApp if available)");
    }
}
