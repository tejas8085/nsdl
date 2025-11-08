<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\EndUserOnboarding;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class LegalUsersController extends Controller
{
    public function index()
    {
        $users = User::where('forwarded_to_legal', true)->paginate(20);
        return view('legal.endusers.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        $onboarding = EndUserOnboarding::where('user_id', $user->id)->first();
        $documents = $onboarding?->documents ?? collect();

        return view('legal.endusers.show', compact('user','onboarding','documents'));
    }

    public function decision(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:forward,reject',
            'remark' => $request->action === 'reject' ? 'required|string|max:500' : 'nullable|string|max:500',
        ]);

        $user = User::findOrFail($id);
        $onboarding = EndUserOnboarding::where('user_id', $user->id)->first();

        // ----- Set status + message -----
       if ($request->action === 'forward') {
    $user->status = 'pending-esign';
    $statusMessage = "Your application has been forwarded for eSign verification.";

    // 👉 Create the eSign request
    app(\App\Http\Controllers\Admin\EndUserEsignController::class)
        ->startForUser($request, $user->id);
}
 elseif ($request->action === 'reject') {
            $user->status = 'rejected';
            $statusMessage = "Your application has been rejected. Remark: {$request->remark}";

            DB::table('user_remarks')->insert([
                'user_id' => $user->id,
                'remark' => $request->remark,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $user->save();

        // ----- WhatsApp Notification -----
        $whatsappUrl   = config('services.whatsapp.url');
        $whatsappToken = config('services.whatsapp.token');

        if ($user->phone && $whatsappUrl && $whatsappToken) {
            $phone = strlen($user->phone) === 10 ? '91'.$user->phone : $user->phone;

            $whatsAppMessage = "Hello {$user->name},\n\n{$statusMessage}\n\nSupport:\nEmail: support@tpipay.ai\nPhone: +91 9040888400\nWebsite: https://nsdl.tpipay.ai/";
            $imageUrl = "https://i.ibb.co/DPZzVdFB/tpipay-nsdl-logo.jpg";

            try {
                $response = Http::timeout(10)->post($whatsappUrl, [
                    'api_token' => $whatsappToken,
                    'mobile'    => $phone,
                    'message'   => $whatsAppMessage,
                    'image'     => $imageUrl,
                ]);

                Log::info('WhatsApp message sent', [
                    'phone' => $phone,
                    'message' => $whatsAppMessage,
                    'response_status' => $response->status(),
                    'response_body' => $response->body(),
                ]);
            } catch (\Exception $e) {
                Log::error('WhatsApp API error', [
                    'message' => $e->getMessage(),
                    'phone' => $phone,
                    'content' => $whatsAppMessage
                ]);
            }
        }

        // ----- Email Notification -----
        if ($user->email) {
            try {
                Mail::send('emails.document_status', [
                    'user' => $user,
                    'statusMessage' => $statusMessage,
                ], function ($mail) use ($user, $request) {
                    $subject = $request->action === 'forward'
                        ? "Your application has been forwarded for eSign"
                        : "Your application has been rejected";

                    $mail->to($user->email)
                         ->subject($subject);
                });
            } catch (\Exception $e) {
                Log::error('Email sending error: '.$e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'Action saved and notification sent successfully.');
    }


    
}
