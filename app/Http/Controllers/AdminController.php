<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\EndUserOnboarding;
use App\Models\Service;
use App\Models\EndUserOnboardingDocument;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http; 
use Illuminate\Support\Facades\Mail;
use ZipArchive;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\EnduserNote;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Exports\EndUsersExport;
use Maatwebsite\Excel\Facades\Excel;



use Illuminate\Support\Facades\Cache;




class AdminController extends Controller
{
    
    
    
 public function export()
{
    $fileName = 'EndUsers_' . now()->format('Y_m_d_H_i') . '.xlsx';
    return Excel::download(new EndUsersExport, $fileName);
}



    // Remove __construct() entirely — no middleware here
public function dashboard(Request $request)
{
    $currentUser = auth()->user();
 $query = User::with(['endUserOnboarding', 'permissions','rm', 'kycExecutive']) // 👈 include permissions
        ->where('role', 'enduser');


    // 🔒 Role-based visibility
    if ($currentUser->role === 'reseller') {
        // Reseller: only see their own users
        $query->where('parent_id', $currentUser->id);

    } elseif (in_array($currentUser->role, ['staff', 'support'])) {
        // Staff/Support: show users assigned as their RM or KYC Exec; 
        // if none assigned, show only unassigned end users
        $hasAssignments = User::where('role', 'enduser')
            ->where(function ($q) use ($currentUser) {
                $q->where('rm_id', $currentUser->id)
                  ->orWhere('kyc_exec_id', $currentUser->id);
            })
            ->exists();

        if ($hasAssignments) {
            $query->where(function ($q) use ($currentUser) {
                $q->where('rm_id', $currentUser->id)
                  ->orWhere('kyc_exec_id', $currentUser->id);
            });
        } else {
            // Show only unassigned end users if none are assigned
            $query->whereNull('rm_id')
                  ->whereNull('kyc_exec_id');
        }

    } elseif ($currentUser->role === 'staff' && $currentUser->parent_id) {
        // Staff under another parent (edge case)
        $query->where('rm_id', $currentUser->parent_id);

    } elseif (!in_array($currentUser->role, ['superadmin', 'reseller', 'staff', 'support'])) {
        // Restrict other roles
        $query->whereRaw('1=0');
    }

    // 🔍 Search
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('phone', 'like', "%{$search}%")
              ->orWhere('name', 'like', "%{$search}%");
        });
    }

    // ⬆️⬇️ Sorting / Filtering
    switch ($request->sort) {
        case 'oldest':
            $query->orderBy('created_at', 'asc');
            break;

        case 'unpaid':
            $query->where(function ($q) {
                $q->whereNull('payment_status')
                  ->orWhere('payment_status', 'unpaid')
                  ->orWhere('payment_status', '!=', 'paid');
            })->orderBy('created_at', 'desc');
            break;

        case 'not_started':
            $query->whereDoesntHave('endUserOnboarding')
                  ->orderBy('created_at', 'desc');
            break;

        case 'no_rm':
            $query->whereNull('rm_id')
                  ->orWhere('rm_id', 0)
                  ->orderBy('created_at', 'desc');
            break;

        default:
            $query->orderBy('created_at', 'desc');
    }

    // ✅ Paginate and return
    $endusers = $query->paginate(50)->appends($request->query());

    return view('admin.dashboard', compact('endusers'));
}



    public function approve($id)
    {
        // Your approve logic
    }

    public function reject($id)
    {
        // Your reject logic
    }

    public function requestMoreDocs($id)
    {
        // Your request more docs logic
    }
public function stats()
{
    $user = auth()->user();

    $totalResellers = 0;
    $totalStaff     = 0;
    $totalEndUsers  = 0;
    $totalTickets  = 0;

    if ($user->role === 'superadmin') {

        $totalResellers = \App\Models\User::where('role', 'reseller')->count();
        $totalStaff     = \App\Models\User::where('role', 'staff')->count();
        $totalEndUsers  = \App\Models\User::where('role', 'enduser')->count();

    } elseif ($user->role === 'reseller') {

        $totalResellers = 1;
        $totalStaff = \App\Models\User::where('role', 'staff')
            ->where('parent_id', $user->id)
            ->count();
        $totalEndUsers = \App\Models\User::where('role', 'enduser')
            ->where('parent_id', $user->id)
            ->count();

    } elseif ($user->role === 'staff') {

        $parentId = $user->parent_id;
        $totalEndUsers = \App\Models\User::where('role', 'enduser')
            ->where('parent_id', $parentId)
            ->count();

    } elseif ($user->role === 'legal' || $user->role === 'account') {
        // Example: count endusers accessible to legal/account
        $totalEndUsers = \App\Models\User::where('role', 'enduser')->count();
        // or leave at 0 if you only need the dashboard title
    }elseif ($user->role === 'support') {
        // Count total tickets for support role
        $totalTickets = \App\Models\Ticket::count();
    } 
    elseif ($user->role === 'support') {
        // Count total tickets for support role
        $totalTickets = \App\Models\Ticket::count();
    }
    else {
        abort(403, 'Unauthorized');
    }

    $allNotifications = $user->notifications()->latest()->get();
    $notifications = $allNotifications->take(5);

    return view('admin.stats', compact(
        'totalResellers',
        'totalStaff',
        'totalEndUsers',
        'notifications',
        'allNotifications',
        'totalTickets'
    ));
}



public function editReseller($id)
{
    $reseller = \App\Models\User::where('role','reseller')->findOrFail($id);
    return view('admin.resellers.edit', compact('reseller'));
}

public function updateReseller(Request $request, $id)
{
    $reseller = \App\Models\User::where('role','reseller')->findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'company_name' => 'nullable|string',
        'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048'
    ]);

    $reseller->name = $request->name;
    $reseller->email = $request->email;
    $reseller->company_name = $request->company_name;

    if ($request->hasFile('logo')) {
        $path = $request->file('logo')->store('logos', 'public');
        $reseller->logo = $path;
    }

    $reseller->save();

    return redirect()->route('admin.resellers.index')->with('success','Reseller updated');
}


  public function viewEnduserResponses($id)
{
    $enduser = User::with('endUserOnboarding')->findOrFail($id);
    $onboarding = $enduser->endUserOnboarding;

    if (!$onboarding) {
        // handle if no onboarding record
        return redirect()->back()->with('error', 'No onboarding found for this user.');
    }

    // Get the latest document record per document_type using subquery on max id (assuming higher id = newer)
    $latestDocuments = EndUserOnboardingDocument::where('end_user_onboarding_id', $onboarding->id)
        ->whereIn('id', function ($query) use ($onboarding) {
            $query->selectRaw('MAX(id)')
                ->from('end_user_onboarding_documents')
                ->where('end_user_onboarding_id', $onboarding->id)
                ->groupBy('document_type');
        })
        ->get()
        ->keyBy('document_type');
            $businessType = $onboarding->business_entity_type; // or however you store it in DB


    // Define labels and map to onboarding fields for file path fallback
    $docs = [
    'payment_receipt'          => $onboarding->payment_receipt,
    'business_pan_doc'         => $onboarding->business_pan_doc,
    'business_address_proof'   => $onboarding->business_address_proof,
    'moa_copy'                 => $onboarding->moa_copy,
    'aoa_copy'                 => $onboarding->aoa_copy,
    'registration_certificate' => $onboarding->registration_certificate,
    'gst_registration_document'=> $onboarding->gst_registration_document,
    'business_licence_document'=> $onboarding->business_licence_document,
    'store_inside_image'       => $onboarding->store_inside_image,
    'store_outside_image'      => $onboarding->store_outside_image,
    'nsdl_declaration'         => $onboarding->nsdl_declaration,
    'nsdl_ma_declaration'      => $onboarding->nsdl_ma_declaration,
    'board_resolution'         => $onboarding->board_resolution,
    'ind_address_proof'        => $onboarding->ind_address_proof,
    'ind_pan_card'             => $onboarding->ind_pan_card,
    'kyc_doc_front_page'       => $onboarding->kyc_doc_front_page,
    'kyc_doc_back_page'        => $onboarding->kyc_doc_back_page,
    'ind_photo'                => $onboarding->ind_photo,
    'bank_account_proof'       => $onboarding->bank_account_proof,
    'partnership_deed'         => $onboarding->partnership_deed,
    'itr_file'                 => $onboarding->itr_file,
];

$onboarding = EndUserOnboarding::where('user_id', $id)->firstOrFail();

    // Pass both to the view
    return view('admin.enduser.responses', [
        'enduser' => $enduser,
        'docs' => $docs,
        'latestDocuments' => $latestDocuments,
        'businessType' => $businessType,
        'onboarding' => $onboarding,
    ]);
}

 public function index(Request $request)
    {
        $query = User::with('endUserOnboarding')
            ->where('role', 'enduser');

        if ($request->filled('search')) {
    $search = $request->search;
    $query->where(function ($q) use ($search) {
        $q->where('phone', 'like', "%{$search}%")
          ->orWhere('name', 'like', "%{$search}%");
    });
}


        $sort = $request->get('sort', 'latest');
        $query->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');

        // ✅ Use pagination
        $endusers = $query->paginate(10)->appends($request->query());

        // Staff may need document overview
        $docs = [];
        if (auth()->user()->role === 'staff') {
            $docs = EndUserOnboardingDocument::latest()->take(50)->get();
        }

        $view = auth()->user()->role === 'staff'
            ? 'staff.dashboard'
            : 'admin.dashboard';

        return view($view, compact('endusers', 'sort', 'docs'));
    }
    // Returns rendered rows HTML for live updates
    public function table(Request $request)
    {
        $query = User::with('endUserOnboarding')
            ->where('role', 'enduser');

        if ($request->filled('search')) {
    $search = $request->search;
    $query->where(function ($q) use ($search) {
        $q->where('phone', 'like', "%{$search}%")
          ->orWhere('name', 'like', "%{$search}%");
    });
}

        $sort = $request->get('sort', 'latest');
        $query->orderBy('created_at', $sort === 'oldest' ? 'asc' : 'desc');

        // No pagination for live table (client can paginate with full page)
        $endusers = $query->take(50)->get(); // cap for speed

        $html = view('admin.partials.endusers_rows', compact('endusers'))->render();

        return response()->json(['html' => $html]);
    }

// Returns top name suggestions after 2+ characters
public function suggest(Request $request)
{
    $q = trim($request->get('q', ''));
    if (strlen($q) < 2) {
        return response()->json(['items' => []]);
    }

    $items = User::where('role', 'enduser')
        ->where(function ($query) use ($q) {
            $query->where('phone', 'like', $q.'%')
                  ->orWhere('name', 'like', '%'.$q.'%');
        })
        ->orderBy('created_at', 'desc')
        ->limit(8)
        ->get(['id', 'name', 'created_at']) // only fetch what you need
        ->map(function ($u) {
            return [
                'id'   => $u->id,
                'name' => $u->name,
                'when' => $u->created_at->format('d M Y, h:i A'),
            ];
        });

    return response()->json(['items' => $items]);
}



public function verifyDocument($enduserId, $docType, Request $request)
{
    $onboarding = EndUserOnboarding::where('user_id', $enduserId)->firstOrFail();

    $action = $request->input('action');
    if (!in_array($action, ['approved', 'rejected'])) {
        $action = 'pending';
    }

    // ✅ Always update or create the document record
    $document = EndUserOnboardingDocument::updateOrCreate(
        [
            'end_user_onboarding_id' => $onboarding->id,
            'document_type' => $docType,
        ],
        [
            'status'       => $action,
            'remark'       => $request->input('remark', null),
            'verified_by'  => auth()->id(),
            'verified_at'  => now(),
        ]
    );

    $user = $onboarding->user;

    // Prepare status message
    if ($action === 'approved') {
        $statusMessage = "Your document '{$docType}' has been approved.";
    } elseif ($action === 'rejected') {
        $statusMessage = "Your document '{$docType}' has been rejected. Please re-upload a valid document.";
    } else {
        $statusMessage = "The status of your document '{$docType}' is pending.";
    }

    // --- WhatsApp Notification ---
    $whatsappUrl = config('services.whatsapp.url');
    $whatsappToken = config('services.whatsapp.token');

    if ($user->phone && $whatsappUrl && $whatsappToken) {
        $phone = strlen($user->phone) === 10 ? '91' . $user->phone : $user->phone;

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
                'phone'   => $phone,
                'content' => $whatsAppMessage,
            ]);
        }
    }

    // --- Email Notification ---
    if ($user->email) {
        try {
            Mail::send('emails.document_status', [
                'user'          => $user,
                'statusMessage' => $statusMessage,
            ], function ($mail) use ($user, $docType, $action) {
                $mail->to($user->email)
                     ->subject("Your document '{$docType}' has been {$action}");
            });
        } catch (\Exception $e) {
            Log::error('Email sending error: ' . $e->getMessage());
        }
    }

    return back()->with('success', ucfirst(str_replace('_', ' ', $docType)) . " {$action} successfully.");
}


public function resellers() {
    $resellers = User::where('role', 'reseller')->get();
    return view('admin.resellers.index', compact('resellers'));
}

public function staff()
{
    $staffByRole = User::whereIn('role', ['support', 'legal', 'account', 'staff'])
        ->with(['assignedEndUsers' => function($q) {
            $q->select('id', 'name', 'email', 'phone', 'rm_id');
        }])
        ->get()
        ->groupBy('role'); // Group by role

    return view('admin.staff.index', compact('staffByRole'));
}

public function deleteReseller($id)
{
    $reseller = User::where('role', 'reseller')->findOrFail($id);
    $reseller->delete();

    return redirect()->route('admin.resellers.index')->with('success', 'Reseller deleted successfully.');
}

public function deleteStaff($id)
{
    $staff = User::where('role', 'staff')->findOrFail($id);
    $staff->delete();

    return redirect()->route('admin.staff.index')->with('success', 'Staff deleted successfully.');
}



public function downloadVerifiedDocuments($enduserId)
{
    $onboarding = EndUserOnboarding::with(['user', 'documents'])
        ->where('user_id', $enduserId)
        ->firstOrFail();

    $user = $onboarding->user;

    // Safe filename
    $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $user->name);
    $zipFileName = "{$safeName}_verified_documents.zip";
    $zipDir = storage_path("app/temp");
    $zipPath = "{$zipDir}/{$zipFileName}";

    if (!file_exists($zipDir)) {
        mkdir($zipDir, 0777, true);
    }

    // Map document labels to DB fields
    $docFieldMap = [
        'Payment Receipt' => 'payment_receipt',
        'Business PAN Doc' => 'business_pan_doc',
        'Business Address Proof' => 'business_address_proof',
        'MOA Copy' => 'moa_copy',
        'AOA Copy' => 'aoa_copy',
        'Registration Certificate' => 'registration_certificate',
        'GST Registration Document' => 'gst_registration_document',
        'Business Licence Document' => 'business_licence_document',
        'Store Inside Image' => 'store_inside_image',
        'Store Outside Image' => 'store_outside_image',
        'NSDL Declaration' => 'nsdl_declaration',
        'NSDL MA Declaration' => 'nsdl_ma_declaration',
        'Board Resolution' => 'board_resolution',
        'Ind Address Proof' => 'ind_address_proof',
        'Individual Pan Card'        =>'ind_pan_card',
        'kyc_doc_front_page' => 'kyc_doc_front_page',
        'kyc_doc_back_page' => 'kyc_doc_back_page',
        'ind_photo' => 'ind_photo',
        'bank_account_proof_type' => 'bank_account_proof_type',
        'bank_account_proof' =>'bank_account_proof',
        'partnership_deed'=>'partnership_deed',
        'ITR file'=>'itr_file',

    ];

    $zip = new \ZipArchive;
    if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
        $added = false;

        foreach ($onboarding->documents as $doc) {
            $label = $doc->document_type;
            $field = $docFieldMap[$label] ?? null;
            $storedFile = $field ? $onboarding->{$field} : null;

            \Log::info("Checking doc for zip", [
                'label'      => $label,
                'field'      => $field,
                'status'     => $doc->status,
                'storedFile' => $storedFile,
            ]);

            if (strtolower($doc->status) === 'approved' && $storedFile) {
                if (Storage::exists($storedFile)) {
                    $filePath = Storage::path($storedFile);
                    $ext = pathinfo($filePath, PATHINFO_EXTENSION);
                    $docSafeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $label);
                    $docName = "{$safeName}_{$docSafeName}.{$ext}";
                    $zip->addFile($filePath, $docName);
                    $added = true;
                } else {
                    \Log::warning("File not found for {$label}: {$storedFile}");
                }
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
public function show($userId)
    {
        $user = User::findOrFail($userId);
        $onboarding = EndUserOnboarding::where('user_id', $userId)->first();

        return view('admin.enduser.show', compact('user', 'onboarding'));
    }




    public function editStaffPermissions($id)
{
    $staff = User::findOrFail($id);

    // example: permissions stored as JSON column `permissions` on users table
    $permissions = $staff->permissions ?? [];

    return view('admin.staff.permissions', compact('staff', 'permissions'));
}

public function updateStaffPermissions(Request $request, $id)
{
    $staff = User::findOrFail($id);

    // Save permissions from form
    $staff->permissions = [
        'view_docs' => $request->has('view_docs'),
        'verify_docs'  => $request->has('verify_docs'),
    ];

    $staff->save();

    return redirect()->route('admin.staff.index')->with('success', 'Permissions updated successfully.');
}
 public function approveWithServices(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'services' => 'nullable|array',
            'services.*' => 'integer|exists:services,id',
        ]);

        $user = User::findOrFail($request->user_id);

        // Approve onboarding if exists
        $onboarding = $user->endUserOnboarding;
        if ($onboarding) {
            $onboarding->status = 'approved';
            $onboarding->save();
        }

        // Attach selected services
        $serviceIds = $request->input('services', []);
        $user->services()->sync($serviceIds);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success'=>true, 'message'=>'User approved and services assigned.']);
        }

        return redirect()->back()->with('success','User approved and services assigned.');
    }

    // Fetch assigned services for a user
    public function userServices(User $user)
    {
        $service_ids = $user->services()->pluck('services.id')->toArray();
        return response()->json(['service_ids' => $service_ids]);
    }

    public function forwardToLegal($id)
{
    $enduser = User::where('role', 'enduser')->findOrFail($id);

    $enduser->forwarded_to_legal = true;
    $enduser->save();

    // Optional: send notification/email to legal team
    // e.g., Notification::route('mail', 'legal@company.com')->notify(new NewEnduserForLegal($enduser));

    return back()->with('success', "User forwarded to legal team successfully.");
}


public function supportTickets()
{
    $this->authorizeSupport(); // ensure only support can access

    $user = auth()->user();

    if ($user->role === 'superadmin') {
        // Superadmin sees all tickets
        $tickets = Ticket::with('user')->latest()->paginate(10);
    } else {
        // Support (RM) sees tickets from users assigned to them
        $tickets = Ticket::whereHas('user', function($q) use ($user) {
            $q->where('rm_id', $user->id); // only users assigned to this support
        })->with('user')->latest()->paginate(10);
    }

    return view('admin.support.tickets', compact('tickets'));
}

public function viewTicket($id)
{
    $user = auth()->user();

    if ($user->role === 'superadmin') {
        $ticket = Ticket::with('user')->findOrFail($id);
    } else {
        $this->authorizeSupport(); // ensure only support can view
        $ticket = Ticket::where('id', $id)
            ->whereHas('user', function($q) use ($user) {
                $q->where('rm_id', $user->id); // only tickets of assigned users
            })->with('user')
            ->firstOrFail();
    }

    return view('admin.support.view_ticket', compact('ticket'));
}

public function replyTicket(Request $request, $id)
{
    $this->authorizeSupport();

    $request->validate([
        'message' => 'required|string|max:2000',
    ]);

    $ticket = Ticket::with('user')->findOrFail($id);
    $user   = $ticket->user;

    // save reply (you can store in ticket_replies table if exists)
    $ticket->update([
        'status' => 'replied',
        'admin_reply' => $request->message,
    ]);

    // --- Send WhatsApp ---
    if ($user->phone) {
        $phone = strlen($user->phone) === 10 ? '91'.$user->phone : $user->phone;
        try {
            Http::post(config('services.whatsapp.url'), [
                'api_token' => config('services.whatsapp.token'),
                'mobile'    => $phone,
                'message'   => "Support Reply to Ticket #{$ticket->id}:\n\n".$request->message,
            ]);
        } catch (\Exception $e) {
            \Log::error('WhatsApp reply error: '.$e->getMessage());
        }
    }

    // --- Send Email ---
    if ($user->email) {
        try {
            Mail::raw("Support Reply to your Ticket #{$ticket->id}:\n\n".$request->message, function($mail) use ($user, $ticket) {
                $mail->to($user->email)
                     ->subject("Reply to Ticket #{$ticket->id}");
            });
        } catch (\Exception $e) {
            \Log::error('Email reply error: '.$e->getMessage());
        }
    }

    return back()->with('success', 'Reply sent successfully!');
}

// small helper for role-check
protected function authorizeSupport()
{
    $role = auth()->user()->role;
    if (!in_array($role, ['superadmin', 'support'])) {
        abort(403, 'Unauthorized');
    }
}


public function sendDeleteOtp($id)
{
    $superadmin = User::where('role', 'superadmin')->first();

    if (!$superadmin || !$superadmin->phone) {
        return back()->with('error', 'Superadmin phone number not set.');
    }

    $otp = rand(100000, 999999);
    Cache::put("delete_user_otp_{$id}", $otp, now()->addMinutes(5));

    $phone = strlen($superadmin->phone) === 10 ? '91' . $superadmin->phone : $superadmin->phone;
    $message = "OTP for deleting user ID {$id} is: {$otp}. Valid for 5 minutes.";

    try {
        Http::post(config('services.whatsapp.url'), [
            'api_token' => config('services.whatsapp.token'),
            'mobile'    => $phone,
            'message'   => $message,
        ]);
    } catch (\Exception $e) {
        \Log::error('WhatsApp OTP send error: '.$e->getMessage());
        return back()->with('error', 'Failed to send OTP via WhatsApp.');
    }

    return view('admin.confirm_delete', ['userId' => $id]);
}


public function confirmDeleteUser(Request $request, $id)
{
    $request->validate([
        'otp' => 'required|numeric',
    ]);

    $cachedOtp = Cache::get("delete_user_otp_{$id}");

    if (!$cachedOtp || $request->otp != $cachedOtp) {
        return back()->with('error', 'Invalid or expired OTP.');
    }

    $user = User::where('role', 'enduser')->findOrFail($id);
    $user->delete();

    Cache::forget("delete_user_otp_{$id}");

    return redirect()->route('admin.dashboard')->with('success', 'User deleted successfully.');
}

public function updateStaff(Request $request, $id)
{
    $staff = User::whereIn('role', ['support', 'legal', 'account', 'staff'])
                 ->findOrFail($id);

    $request->validate([
        'name'        => 'required|string|max:255',
        'email'       => 'required|email|unique:users,email,' . $id,
        'phone'       => 'required|digits:10',
        'designation' => 'nullable|string|max:255',
        'password'    => 'nullable|min:6'
    ]);

    $staff->name        = $request->name;
    $staff->email       = $request->email;
    $staff->phone       = $request->phone;
    $staff->designation = $request->designation;

    if ($request->filled('password')) {
        $staff->password = bcrypt($request->password);
    }

    $staff->save();

    return redirect()->route('admin.staff.index')->with('success', 'Staff details updated successfully!');
}


public function edit($id)
{
    $enduser = User::findOrFail($id); // or your EndUser model
    return view('admin.enduser.edit', compact('enduser'));
}

public function updateenduser(Request $request, $id)
{
    $enduser = User::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'iname' => 'nullable|string|max:255',
        'email' => 'required|email|unique:users,email,' . $enduser->id,
        'phone' => 'nullable|string|max:20',
        'designation' => 'nullable|string|max:255',
        'company_name' => 'nullable|string|max:255',
        'domain_name' => 'nullable|string|max:255',
        'role' => 'required|in:enduser,reseller,superadmin',
        'status' => 'required|in:active,inactive',
        'parent_id' => 'nullable|integer|exists:users,id',
        'setup_cost' => 'nullable|numeric',
        'advance_payment' => 'nullable|numeric',
        'discount_type' => 'nullable|in:flat,percent',
        'discount_value' => 'nullable|numeric',
        'payable_amount' => 'nullable|numeric',
        'tenure' => 'nullable|string|max:100',
        'scheme_id' => 'nullable|integer',
        'is_paid' => 'nullable|boolean',
        'forwarded_to_legal' => 'nullable|boolean',
    ]);

    $enduser->update($validated);

    return redirect()->route('admin.dashboard')->with('success', 'User updated successfully!');
}



public function assignRm(Request $request, $id)
{
    $request->validate([
        'rm_id' => 'required|exists:users,id',
    ]);

    $enduser = User::findOrFail($id);
    $rm = User::findOrFail($request->rm_id);

    $enduser->rm_id = $rm->id;
    $enduser->save();

    // --- WhatsApp notification to RM ---
    if ($rm->phone && config('services.whatsapp.url') && config('services.whatsapp.token')) {
        $rmPhone = strlen($rm->phone) === 10 ? '91'.$rm->phone : $rm->phone;
        $rmMessage = "Hello {$rm->name},\n\nYou have a new assigned end user: '{$enduser->name}'. Please contact them for further details.";

        try {
            Http::post(config('services.whatsapp.url'), [
                'api_token' => config('services.whatsapp.token'),
                'mobile'    => $rmPhone,
                'message'   => $rmMessage,
            ]);
        } catch (\Exception $e) {
            \Log::error('WhatsApp notification to RM failed: '.$e->getMessage());
        }
    }

    // --- WhatsApp notification to End User ---
    if ($enduser->phone && $rm->phone) {
        $enduserPhone = strlen($enduser->phone) === 10 ? '91'.$enduser->phone : $enduser->phone;
        $rmPhoneLink = strlen($rm->phone) === 10 ? '91'.$rm->phone : $rm->phone;

        $enduserMessage = "Hello {$enduser->name},\n\nYour RM is '{$rm->name}'. You can contact them here: https://wa.me/{$rmPhoneLink}";

        try {
            Http::post(config('services.whatsapp.url'), [
                'api_token' => config('services.whatsapp.token'),
                'mobile'    => $enduserPhone,
                'message'   => $enduserMessage,
            ]);
        } catch (\Exception $e) {
            \Log::error('WhatsApp notification to End User failed: '.$e->getMessage());
        }
    }
    
    // --- Email notification to RM ---
if ($rm->email) {
    try {
        Mail::raw("Hello {$rm->name},\n\nYou have been assigned a new end user:\n\nEnd User Name: {$enduser->name}\nPhone: {$enduser->phone}\n\nPlease contact them for further onboarding.\n\nBest regards,\nSupport Team", function($mail) use ($rm) {
            $mail->to($rm->email)
                 ->subject("New End User Assigned: {$enduser->name}");
        });
    } catch (\Exception $e) {
        \Log::error('Email to RM failed: '.$e->getMessage());
    }
}

// --- Email notification to End User ---
if ($enduser->email) {
    try {
        Mail::raw("Hello {$enduser->name},\n\nYour Relationship Manager has been assigned:\n\nRM Name: {$rm->name}\nRM Phone: {$rm->phone}\n\nYou can also contact them on WhatsApp: https://wa.me/{$rm->phone}\n\nBest regards,\nSupport Team", function($mail) use ($enduser) {
            $mail->to($enduser->email)
                 ->subject("Your Relationship Manager Assigned");
        });
    } catch (\Exception $e) {
        \Log::error('Email to End User failed: '.$e->getMessage());
    }
}


    return back()->with('success', '✅ RM assigned successfully and notifications sent!');
}


public function assignKycExec(Request $request, $id)
{
    $request->validate([
        'kyc_exec_id' => 'required|exists:users,id',
    ]);

    $enduser = User::findOrFail($id);
    $kycExec = User::findOrFail($request->kyc_exec_id);

    $enduser->kyc_exec_id = $kycExec->id;
    $enduser->save();

    // WhatsApp Notification
    if ($kycExec->phone && config('services.whatsapp.url') && config('services.whatsapp.token')) {
        $execPhone = strlen($kycExec->phone) === 10 ? '91' . $kycExec->phone : $kycExec->phone;
        $execMessage = "Hello {$kycExec->name},\n\nYou have been assigned a new End User for KYC verification:\n\nName: {$enduser->name}";

        try {
            Http::post(config('services.whatsapp.url'), [
                'api_token' => config('services.whatsapp.token'),
                'mobile'    => $execPhone,
                'message'   => $execMessage,
            ]);
        } catch (\Exception $e) {
            \Log::error('WhatsApp notification to KYC Executive failed: ' . $e->getMessage());
        }
    }

    // Email Notification
    if ($kycExec->email) {
        try {
            Mail::raw("Hello {$kycExec->name},\n\nYou have been assigned a new end user for KYC verification:\n\nEnd User: {$enduser->name}\nPhone: {$enduser->phone}\n\nBest regards,\nSupport Team", function ($mail) use ($kycExec, $enduser) {
                $mail->to($kycExec->email)
                    ->subject("New KYC Assignment: {$enduser->name}");
            });
        } catch (\Exception $e) {
            \Log::error('Email to KYC Executive failed: ' . $e->getMessage());
        }
    }

    return back()->with('success', '✅ KYC Executive assigned successfully.');
}



public function loginAsUser($id)
{
    $user = \App\Models\User::findOrFail($id);

    // Store superadmin ID to allow reverting
    session(['impersonator_id' => auth()->id()]);

    // Log in as the selected user
    auth()->login($user);

    return redirect()->route('enduser.dashboard')
        ->with('success', "You are now logged in as {$user->name}");
}

public function shiftUser(Request $request, $id)
{
    $request->validate([
        'reseller_id' => 'required|exists:users,id',
    ]);

    $enduser = User::findOrFail($id);
    $newReseller = User::findOrFail($request->reseller_id);

    // Generate a temporary password
    $tempPassword = str()->random(8);

    // Update enduser's parent_id, domain_name, and password
    $enduser->update([
        'parent_id'   => $newReseller->id,
        'domain_name' => $newReseller->domain_name,
        'password'    => bcrypt($tempPassword),
    ]);

    // Build login URL based on new reseller's domain
    $loginUrl = "https://{$newReseller->domain_name}/login";

    // Prepare message for WhatsApp and Email
    $message = "Hello {$enduser->name},\n\n"
             . "Your account has been shifted to a new portal.\n\n"
             . "Login Link: {$loginUrl}\n"
             . "Regards,\nTPIPAY Team";

    // --- WhatsApp Notification ---
    if ($enduser->phone && config('services.whatsapp.url') && config('services.whatsapp.token')) {
        $phone = strlen($enduser->phone) === 10 ? '91'.$enduser->phone : $enduser->phone;

        try {
            Http::post(config('services.whatsapp.url'), [
                'api_token' => config('services.whatsapp.token'),
                'mobile'    => $phone,
                'message'   => $message,
            ]);
        } catch (\Exception $e) {
            \Log::error('WhatsApp notification failed for shiftUser: '.$e->getMessage());
        }
    }

    // --- Email Notification ---
    if ($enduser->email) {
        try {
            Mail::raw($message, function ($mail) use ($enduser) {
                $mail->to($enduser->email)
                     ->subject("Your account has been shifted to a new portal");
            });
        } catch (\Exception $e) {
            \Log::error('Email notification failed for shiftUser: '.$e->getMessage());
        }
    }

    return back()->with('success', 'User successfully shifted to new reseller and notified.');
}



public function sendPaymentOtp($id)
{
    $superadmin = User::where('role', 'superadmin')->first();

    if (!$superadmin || !$superadmin->phone) {
        return back()->with('error', 'Superadmin phone number not set.');
    }

    $enduser = User::where('role', 'enduser')->findOrFail($id);

    $otp = rand(100000, 999999);
    Cache::put("payment_otp_{$id}", $otp, now()->addMinutes(5));

    $phone = strlen($superadmin->phone) === 10 ? '91'.$superadmin->phone : $superadmin->phone;
    $message = "OTP for marking payment status of user ID {$id} is: {$otp}. Valid for 5 minutes.";

    try {
        Http::post(config('services.whatsapp.url'), [
            'api_token' => config('services.whatsapp.token'),
            'mobile'    => $phone,
            'message'   => $message,
        ]);
    } catch (\Exception $e) {
        \Log::error('WhatsApp OTP send error: '.$e->getMessage());
        return back()->with('error', 'Failed to send OTP via WhatsApp.');
    }

    // Determine action text
    $currentStatus = $enduser->is_paid ? 'Paid' : 'Unpaid';
    $newStatus = $enduser->is_paid ? 'Mark as Unpaid' : 'Mark as Paid';

    return view('admin.confirm_payment', [
        'userId' => $id,
        'enduser' => $enduser,
        'currentStatus' => $currentStatus,
        'newStatus' => $newStatus,
    ]);
}

public function confirmPayment(Request $request, $id)
{
    $request->validate(['otp' => 'required|numeric']);
    $cachedOtp = Cache::get("payment_otp_{$id}");

    if (!$cachedOtp || $request->otp != $cachedOtp) {
        return back()->with('error', 'Invalid or expired OTP.');
    }

    $user = User::where('role', 'enduser')->findOrFail($id);

    // Toggle payment status
    $user->is_paid = !$user->is_paid;
    $user->payment_status = $user->is_paid ? 'paid' : 'unpaid';
    $user->save();

    Cache::forget("payment_otp_{$id}");

    return redirect()->route('admin.dashboard')->with('success', 'Payment status updated successfully.');
}

public function storeNote(Request $request, $id)
{
    $request->validate([
        'contacted_by' => 'required|string|max:255',
        'description' => 'required|string',
    ]);

    EnduserNote::create([
        'enduser_id' => $id,
        'contacted_by' => $request->contacted_by,
        'description' => $request->description,
        'created_at' => Carbon::now('Asia/Kolkata'),
    ]);

    return back()->with('success', 'Note added successfully.');
}

// View Notes (AJAX or modal)
public function getNotes($id)
{
    $notes = EnduserNote::where('enduser_id', $id)
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json($notes);
}
public function systemActivity(Request $request)
{
    $perPage = $request->input('per_page', 15); // default 15

    $documents = DB::table('end_user_onboarding_documents as docs')
        ->join('end_user_onboardings as onboard', 'docs.end_user_onboarding_id', '=', 'onboard.id')
        ->join('users as u', 'onboard.user_id', '=', 'u.id')
        ->select(
            'u.name as user_name',
            'docs.document_type',
            'docs.status',
            'docs.verified_by',
            'docs.verified_at',
            'docs.created_at',
            'docs.remark'
        )
        ->whereIn('docs.status', ['approved', 'rejected']);

    if ($request->filled('from_date') && $request->filled('to_date')) {
        $documents->whereBetween('docs.verified_at', [$request->from_date, $request->to_date]);
    }

    $documents = $documents->orderBy('docs.verified_at', 'desc')->paginate($perPage)->withQueryString();

    $documents->getCollection()->transform(function($doc) {
        $doc->verified_by_name = $doc->verified_by ? optional(User::find($doc->verified_by))->name ?? 'N/A' : 'N/A';
        return $doc;
    });

    $staffTotals = DB::table('end_user_onboarding_documents as docs')
        ->join('users as u', 'docs.verified_by', '=', 'u.id')
        ->select(
            'u.name as staff_name',
            DB::raw('SUM(CASE WHEN docs.status = "approved" THEN 1 ELSE 0 END) as total_approved'),
            DB::raw('SUM(CASE WHEN docs.status = "rejected" THEN 1 ELSE 0 END) as total_rejected')
        )
        ->groupBy('staff_name')
        ->get();

    return view('admin.system_activity', compact('documents', 'staffTotals'));
}


public function endusernotes()
{
    $user = auth()->user();

    if ($user->role === 'superadmin' || $user->role === 'account') {
        $notes = EnduserNote::with('enduser')
                    ->orderBy('enduser_id')
                    ->get();
    } else {
        $notes = EnduserNote::whereHas('enduser', function($q) use ($user) {
                        $q->where('rm_id', $user->id);
                    })
                    ->with('enduser')
                    ->orderBy('enduser_id')
                    ->get();
    }

    return view('admin.enduser.notes', compact('notes'));
}


public function updateKycStatus(Request $request, User $user)
{
    $request->validate([
        'kyc_status' => 'required|string|in:APPROVED BY CHECKER 3,APPROVED BY CHECKER 4,APPROVED BY BANK RISK USER,REFERRED BACK,REJECTED,EKYC COMPLETED',
    ]);

    $oldStatus = $user->kyc_status;
    $user->update([
        'kyc_status' => $request->kyc_status,
    ]);

    // Send WhatsApp & Email only if status changed
    if ($oldStatus !== $request->kyc_status) {
        $statusMessage = "Your KYC status has been updated to: {$request->kyc_status}";

        // --- WhatsApp Notification ---
        $whatsappUrl = config('services.whatsapp.url');
        $whatsappToken = config('services.whatsapp.token');

        if ($user->phone && $whatsappUrl && $whatsappToken) {
            $phone = strlen($user->phone) === 10 ? '91' . $user->phone : $user->phone;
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
                    'phone'   => $phone,
                    'content' => $whatsAppMessage,
                ]);
            }
        }

        // --- Email Notification ---
        if ($user->email) {
            try {
                Mail::send('emails.document_status', [
                    'user'          => $user,
                    'statusMessage' => $statusMessage,
                ], function ($mail) use ($user) {
                    $mail->to($user->email)
                         ->subject("Your KYC status has been updated");
                });
            } catch (\Exception $e) {
                Log::error('Email sending error: ' . $e->getMessage());
            }
        }
    }

    return redirect()->back()->with('success', "KYC status updated successfully!");
}


}
