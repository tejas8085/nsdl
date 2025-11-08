<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Services\LeegalityClient;
use App\Models\EsignRequest;
use App\Models\User;

class EndUserEsignController extends Controller
{
    protected $leegality;

    public function __construct(LeegalityClient $leegality)
    {
        $this->leegality = $leegality;
    }

    /** Start eSign for authenticated user */
    public function start(Request $request)
    {
        $user = auth()->user();
        return $this->startForUser($request, $user->id);
    }

    /** Admin starts eSign for a user (server creates request on behalf of user) */
    public function startForUser(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        // 1) Create PDF
        $pdf = Pdf::loadView('agreements.agreement', compact('user'));
        $fileName = "agreement_user_{$user->id}_" . time() . ".pdf";
        $tmpPath = "tmp/{$fileName}";
        Storage::put($tmpPath, $pdf->output());
        $fileBase64 = base64_encode(Storage::get($tmpPath));

        // 2) Save DB record
        $token = Str::random(48);
        $esign = EsignRequest::create([
            'user_id' => $user->id,
            'status'  => 'created',
            'callback_token' => $token,
            'meta'    => ['file_name' => $fileName],
        ]);

        // 3) Prepare Leegality payload
        $redirectUrl = route('leegality.redirect', ['token' => $token], true);
        $payload = [
            'profileId' => config('services.leegality.profile_id'),
            'file' => ['name' => $fileName, 'file' => $fileBase64],
            'invitees' => [[
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->mobile ?? $user->phone,
                'signType' => 'AADHAAR_ESIGN',
                // optionally: 'aadhaarConfig' => ['aadhaar' => $user->aadhaar, 'authMode' => 'OTP'],
                'webhookURL' => route('leegality.webhook', [], true),
                'redirectUrl' => $redirectUrl,
            ]],
        ];

        // 4) Call Leegality
        $resp = $this->leegality->createSignRequest($payload);

        if ($resp->failed()) {
            Log::error("Leegality createSignRequest failed", [
                'user'    => $user->id,
                'status'  => $resp->status(),
                'headers' => $resp->headers(),
                'body'    => $resp->body(),
            ]);
            return back()->with('error', 'Failed to initiate eSign. Check logs.');
        }

        // 5) Extract data
        $data = $resp->json('data', []);
        $documentId = data_get($data, 'documentId') ?: data_get($data, 'documents.0.documentId');
        $signUrl = data_get($data, 'invitees.0.signUrl');

        if (!$signUrl) {
            Log::error('Leegality response missing signUrl', ['data' => $data]);
            return back()->with('error', 'Sign URL not returned by Leegality. Check logs.');
        }

        // 6) Update DB
        $esign->update([
            'document_id' => $documentId,
            'sign_url'    => $signUrl,
            'status'      => 'sent'
        ]);

        // 7) Redirect to sign URL
        return redirect()->away($signUrl);
    }

    /** Redirect landing: user returns after signing (UX only) */
    public function redirect(Request $request)
    {
        $token = $request->get('token');
        $esign = EsignRequest::where('callback_token', $token)->first();
        return view('agreements.thanks', compact('esign'));
    }

    /** Webhook endpoint to receive status updates from Leegality */
    public function webhook(Request $request)
    {
        $data = $request->all();
        Log::info('Leegality webhook received', $data);

        $documentId = $data['documentId'] ?? null;
        $status = $data['status'] ?? null; // SIGNED, REJECTED, etc.

        if ($documentId && $status) {
            $esign = EsignRequest::where('document_id', $documentId)->first();
            if ($esign) {
                // Map Leegality status to DB status
                $dbStatus = match(strtoupper($status)) {
                    'SIGNED'   => 'signed',
                    'REJECTED' => 'rejected',
                    default    => $esign->status,
                };

                $esign->update([
                    'status' => $dbStatus,
                ]);
            }
        }

        return response()->json(['message' => 'ok']);
    }
}
