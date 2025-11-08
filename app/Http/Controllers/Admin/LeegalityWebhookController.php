<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EsignRequest;
use Illuminate\Support\Facades\Log;

class LeegalityWebhookController extends Controller
{
    public function handle(Request $request)
    {
        Log::info('Leegality Webhook received', $request->all());

        $data = $request->all();

        $esign = EsignRequest::where('document_id', $data['documentId'] ?? null)
                             ->orWhere('callback_token', $data['callbackToken'] ?? null)
                             ->first();
if ($esign) {
    $statusMap = [
        'SIGNED'   => 'signed',
        'REJECTED' => 'rejected',
        'FAILED'   => 'failed',
        'SENT'     => 'sent',
        'CREATED'  => 'created',
    ];

    $status = strtoupper($data['status'] ?? '');
    $meta = array_merge($esign->meta ?? [], $data);

    // Save signed document URL if available
    if (isset($data['signedUrl'])) {
        $meta['signedDocUrl'] = $data['signedUrl'];
    }

    $esign->update([
        'status' => $statusMap[$status] ?? $esign->status,
        'meta'   => $meta,
    ]);
}


        return response()->json(['status' => 'success']);
    }
}
