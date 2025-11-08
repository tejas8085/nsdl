<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Helpers\AESHelper;

class NSDLApiService
{
    public function initiateIntent(array $payload)
    {
        $epoch = time();

        $headerData = [
            'client_id' => env('NSDL_CLIENT_ID'),
            'client_secret' => env('NSDL_CLIENT_SECRET'),
            'epoch' => (string)$epoch,
        ];

        $aesKey = env('NSDL_BODY_KEY');

        $encryptedHeader = AESHelper::encrypt($headerData, $aesKey);
        $encryptedBody = AESHelper::encrypt($payload, $aesKey);

        $headers = [
            'Content-Type'   => 'application/json',
            'pass_key'       => env('NSDL_PASS_KEY'),
            'header_secrets' => $encryptedHeader,
        ];

        $body = [
            'RequestData' => $encryptedBody,
        ];

        $response = Http::withHeaders($headers)->post(env('NSDL_INTENT_URL'), $body);

        return $response->body();
    }
}
