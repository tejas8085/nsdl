<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\EndUserOnboarding;
use App\Models\EndUserOnboardingDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use ZipArchive;
use Illuminate\Support\Str; // add at top of controller

class StaffController extends Controller
{
    public function dashboard(Request $request)
    {
        $this->authorizeRole();

        $query = User::with('endUserOnboarding')
            ->where('role', 'enduser');

        if ($request->filled('search')) {
            $query->where('phone', 'like', '%' . $request->search . '%');
        }

        $sort = $request->get('sort', 'latest');
        $query->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');

        $endusers = $query->paginate(10)->appends($request->query());

        return view('staff.dashboard', compact('endusers', 'sort'));
    }

    public function index(Request $request)
    {
        $this->authorizeRole();

        $query = User::with('endUserOnboarding')
            ->where('role', 'enduser');

        if ($request->filled('search')) {
            $query->where('phone', 'like', '%' . $request->search . '%');
        }

        $sort = $request->get('sort', 'latest');
        $query->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');

        $endusers = $query->paginate(10)->appends($request->query());

        return view('staff.dashboard', compact('endusers', 'sort'));
    }

    public function table(Request $request)
    {
        $this->authorizeRole();

        $query = User::with('endUserOnboarding')
            ->where('role', 'enduser');

        if ($request->filled('search')) {
            $query->where('phone', 'like', '%' . $request->search . '%');
        }

        $sort = $request->get('sort', 'latest');
        $query->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');

        $endusers = $query->take(50)->get();

        $html = view('staff.partials.endusers_rows', compact('endusers'))->render();

        return response()->json(['html' => $html]);
    }

    public function suggest(Request $request)
    {
        $this->authorizeRole();

        $q = trim($request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json(['items' => []]);
        }

        $items = User::where('role', 'enduser')
            ->whereNotNull('phone')
            ->where('phone', 'like', $q . '%')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get(['id', 'name', 'email', 'phone', 'created_at'])
            ->map(function ($u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'phone' => $u->phone,
                    'when' => $u->created_at->format('d M Y, h:i A'),
                ];
            });

        return response()->json(['items' => $items]);
    }


public function viewEnduserResponses($id)
{
    // optional: ensure only staff can access (if you use authorizeRole helper)
    if (method_exists($this, 'authorizeRole')) {
        $this->authorizeRole();
    }

    $enduser = User::with('endUserOnboarding')->findOrFail($id);
    $onboarding = $enduser->endUserOnboarding;

    if (!$onboarding) {
        return redirect()->back()->with('error', 'No onboarding found for this user.');
    }

    // Get latest document record per document_type (latest by id)
    $rawLatestDocs = EndUserOnboardingDocument::where('end_user_onboarding_id', $onboarding->id)
        ->whereIn('id', function ($query) use ($onboarding) {
            $query->selectRaw('MAX(id)')
                ->from('end_user_onboarding_documents')
                ->where('end_user_onboarding_id', $onboarding->id)
                ->groupBy('document_type');
        })
        ->get();

    // Map document labels to onboarding fields (same as admin)
    $docs = [
        'Payment Receipt'            => $onboarding->payment_receipt,
        'Business PAN Doc'           => $onboarding->business_pan_doc,
        'Business Address Proof'     => $onboarding->business_address_proof,
        'MOA Copy'                   => $onboarding->moa_copy,
        'AOA Copy'                   => $onboarding->aoa_copy,
        'Registration Certificate'   => $onboarding->registration_certificate,
        'GST Registration Document'  => $onboarding->gst_registration_document,
        'Business Licence Document'  => $onboarding->business_licence_document,
        'Store Inside Image'         => $onboarding->store_inside_image,
        'Store Outside Image'        => $onboarding->store_outside_image,
        'NSDL Declaration'           => $onboarding->nsdl_declaration,
        'NSDL MA Declaration'        => $onboarding->nsdl_ma_declaration,
        'Board Resolution'           => $onboarding->board_resolution,
        'Ind Address Proof'          => $onboarding->ind_address_proof,
        'Individual Pan Card'        => $onboarding->ind_pan_card,
        'kyc_doc_front_page'         => $onboarding->kyc_doc_front_page,
        'kyc_doc_back_page'          => $onboarding->kyc_doc_back_page,
        'ind_photo'                  => $onboarding->ind_photo,
        'bank_account_proof_type'    => $onboarding->bank_account_proof_type,
        'bank_account_proof'         => $onboarding->bank_account_proof,
    ];

    // Normalize keys so blade's $latestDocuments->get($label) works using the same labels
    $latestDocuments = collect();
    foreach ($docs as $label => $fallback) {
        // try possible variants of document_type stored in DB
        $doc = $rawLatestDocs->firstWhere('document_type', $label)
            ?: $rawLatestDocs->firstWhere('document_type', Str::snake($label))         // Payment Receipt -> payment_receipt
            ?: $rawLatestDocs->firstWhere('document_type', Str::lower($label))         // Payment Receipt -> payment receipt (lower)
            ?: $rawLatestDocs->firstWhere('document_type', str_replace(' ', '_', Str::lower($label))); // payment_receipt

        if ($doc) {
            $latestDocuments->put($label, $doc);
        }
    }

    return view('staff.enduser.responses', [
        'enduser' => $enduser,
        'docs' => $docs,
        'latestDocuments' => $latestDocuments,
    ]);
}

    public function verifyDocument($enduserId, $docType, Request $request)
    {
        $this->authorizeRole();

        $onboarding = EndUserOnboarding::where('user_id', $enduserId)->firstOrFail();

        $document = EndUserOnboardingDocument::firstOrCreate([
            'end_user_onboarding_id' => $onboarding->id,
            'document_type' => $docType,
        ]);

        $action = $request->input('action');
        if (!in_array($action, ['approved', 'rejected'])) {
            $action = 'pending';
        }

        $document->status = $action;
        $document->remark = $request->input('remark', null);
        $document->save();

        return back()->with('success', ucfirst(str_replace('_', ' ', $docType)) . " {$action} successfully.");
    }

    public function downloadVerifiedDocuments($enduserId)
    {
        $this->authorizeRole();

        $onboarding = EndUserOnboarding::with(['user', 'documents'])
            ->where('user_id', $enduserId)
            ->firstOrFail();

        $user = $onboarding->user;
        $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $user->name);
        $zipFileName = "{$safeName}_verified_documents.zip";
        $zipDir = storage_path("app/temp");
        $zipPath = "{$zipDir}/{$zipFileName}";

        if (!file_exists($zipDir)) {
            mkdir($zipDir, 0777, true);
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            $added = false;

            foreach ($onboarding->documents as $doc) {
                if (strtolower($doc->status) === 'approved' && $doc->file_path && Storage::exists($doc->file_path)) {
                    $filePath = Storage::path($doc->file_path);
                    $ext = pathinfo($filePath, PATHINFO_EXTENSION);
                    $docSafeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $doc->document_type);
                    $docName = "{$safeName}_{$docSafeName}.{$ext}";
                    $zip->addFile($filePath, $docName);
                    $added = true;
                }
            }

            $zip->close();

            if (!$added) {
                @unlink($zipPath);
                return back()->with('error', 'No verified documents found to download.');
            }
        } else {
            return back()->with('error', 'Could not create ZIP file.');
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    private function authorizeRole()
    {
        if (auth()->user()->role !== 'staff') {
            abort(403, 'Unauthorized');
        }
    }

    public function updateDesignation(Request $request, $id)
{
    $request->validate([
        'designation' => 'required|string|max:255',
    ]);

    $staff = User::findOrFail($id);
    $staff->designation = $request->designation;
    $staff->save();

    return redirect()->back()->with('success', 'Designation updated successfully.');
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name'      => 'required|string|max:255',
        'email'     => 'required|email|unique:users,email,' . $id,
        'phone'     => 'required|digits:10',
        'designation' => 'nullable|string|max:255',
        'password'  => 'nullable|min:6'
    ]);

    $user->name        = $request->name;
    $user->email       = $request->email;
    $user->phone       = $request->phone;
    $user->designation = $request->designation;

    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }

    $user->save();

    return back()->with('success', 'Staff details updated successfully!');
}


}
