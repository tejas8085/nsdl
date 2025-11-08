<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\EsignRequest;
use App\Services\LeegalityClient;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class DownloadSignedDocumentJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    protected $esignId;
    protected $documentId;

    public function __construct($esignId, $documentId)
    {
        $this->esignId = $esignId;
        $this->documentId = $documentId;
    }

    public function handle(LeegalityClient $client)
    {
        $esign = EsignRequest::find($this->esignId);
        if (! $esign) return;

        $resp = $client->getDocumentDetails($this->documentId, true);
        if ($resp->failed()) {
            Log::error('Failed to fetch signed document', ['resp'=>$resp->body()]);
            return;
        }

        $data = $resp->json('data', []);
        // Many Leegality responses put the file base64 under data.file
        $base64 = data_get($data, 'file') ?: data_get($data, 'documents.0.file');
        if (! $base64) {
            Log::error('No file returned in document details', ['documentId'=>$this->documentId]);
            return;
        }

        $decoded = base64_decode($base64);
        $path = "signed_agreements/signed_{$esign->user_id}_{$this->documentId}.pdf";
        Storage::put($path, $decoded);

        $esign->update([
            'signed_path' => $path,
            'status' => 'signed'
        ]);

        // optionally update user status
        $user = $esign->user;
        $user->status = 'signed';
        $user->save();
    }
}
