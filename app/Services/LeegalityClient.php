<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LeegalityClient
{
    protected $base;
    protected $token;

    public function __construct()
    {
        $this->base  = config('services.leegality.base_url'); // e.g. https://sandbox.leegality.com/api/v3.0
        $this->token = config('services.leegality.auth_token'); // X-Auth-Token
    }

protected function http()
{
    Log::info('Using Leegality token', ['token' => $this->token]);

    $h = Http::withHeaders([
        'X-Auth-Token' => $this->token, // ✅ Leegality requires this header
        'Content-Type' => 'application/json'
    ])->acceptJson()
      ->timeout(60);

    // Skip SSL verify only for sandbox
    if (config('services.leegality.sandbox')) {
        $h = $h->withOptions(['verify' => false]);
    }

    return $h;
}

    /** Create sign request (PDF workflow) */
    public function createSignRequest(array $payload)
    {
        $url = rtrim($this->base, '/') . '/sign/request';

        // ðŸ”Ž Debug log before sending
        Log::info('Sending Leegality payload', [
            'url'           => $url,
            'payload_keys'  => array_keys($payload),
            'has_invitees'  => isset($payload['invitees']),
            'invitee_count' => isset($payload['invitees']) ? count($payload['invitees']) : 0,
            'profileId'     => $payload['profileId'] ?? null,
            'file_name'     => $payload['file']['name'] ?? null,
        ]);

        return $this->http()->post($url, $payload);
    }

    /** Fetch document details (+signed PDF) */
    public function getDocumentDetails(string $documentId, $file = true)
    {
        $url = rtrim($this->base, '/') . '/v3.0/document/details';
        return $this->http()->get($url, [
            'documentId' => $documentId,
            'file'       => $file ? 'true' : 'false'
        ]);
    }

    /** Optional: fetch via /v3.3/document/fetchDocument */
    public function fetchDocumentV33(string $documentId)
    {
        $url = rtrim($this->base, '/') . '/v3.3/document/fetchDocument';
        return $this->http()->post($url, ['documentId' => $documentId]);
    }
}
