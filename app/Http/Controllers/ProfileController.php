<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    // Step 1: Request OTP
    public function requestOtp(Request $request)
    {
        $user = auth()->user();

        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:15',
            'password' => ['nullable', Password::defaults()],
        ]);

        // Store pending data in cache with OTP
        $otp = rand(100000, 999999);
        Cache::put("profile_update_otp_{$user->id}", [
            'otp' => $otp,
            'data' => $request->only('name','email','phone','password')
        ], now()->addMinutes(5));

        $statusMessage = "Your OTP to update profile is: {$otp}. Valid for 5 minutes.";

        // WhatsApp
        $whatsappUrl = config('services.whatsapp.url');
        $whatsappToken = config('services.whatsapp.token');
        if ($user->phone && $whatsappUrl && $whatsappToken) {
            $phone = strlen($user->phone) === 10 ? '91' . $user->phone : $user->phone;
            $message = "Hello {$user->name},\n\n{$statusMessage}\nSupport: support@tpipay.ai";
            try {
                Http::timeout(10)->post($whatsappUrl, [
                    'api_token' => $whatsappToken,
                    'mobile' => $phone,
                    'message' => $message,
                ]);
            } catch (\Exception $e) {
                Log::error('WhatsApp API error', ['message'=>$e->getMessage()]);
            }
        }

        // Email
        if ($user->email) {
            try {
                Mail::raw($statusMessage, function($mail) use ($user) {
                    $mail->to($user->email)
                        ->subject("OTP for updating your profile");
                });
            } catch (\Exception $e) {
                Log::error('Email sending error: ' . $e->getMessage());
            }
        }

        return redirect()->route('profile.edit')->with('otp_required', true)->with('success', 'OTP sent to your WhatsApp and Email.');
    }

    // Step 2: Confirm OTP and update profile
    public function confirmOtp(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'otp' => 'required|numeric',
        ]);

        $cache = Cache::get("profile_update_otp_{$user->id}");
        if (!$cache || $request->otp != $cache['otp']) {
            return back()->with('error', 'Invalid or expired OTP.');
        }

        $data = $cache['data'];
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? $user->phone;

        if(!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();
        Cache::forget("profile_update_otp_{$user->id}");

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }
}
