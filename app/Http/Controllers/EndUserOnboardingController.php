<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Models\EndUserOnboarding;
use App\Models\PaymentTransaction;
use App\Models\Service;
use App\Models\EndUserOnboardingDocument;
use App\Models\User; 
use App\Models\ServiceProvider; 
use App\Models\ServiceCircle; 
use App\Models\Ticket;

use App\Notifications\DocumentReuploaded;

class EndUserOnboardingController extends Controller
{
public function index()
{
    $user = auth()->user();

    // Fetch onboarding
    $onboarding = EndUserOnboarding::where('user_id', $user->id)->first();

    // KYC status
    $kycStatus = $user->kyc_status ?? 'PENDING';
    
    $kycSteps = [
    'Document Upload',
    'Checker 3 Approval',
    'Checker 4 Approval',
    'Bank Risk Approval',
    'eKYC Completed'
];

// Map the current status to completed steps
$currentStep = match($user->kyc_status) {
    'APPROVED BY CHECKER 3'       => 1,
    'APPROVED BY CHECKER 4'       => 2,
    'APPROVED BY BANK RISK USER'  => 3,
    'EKYC COMPLETED'              => 4,
    'REFERRED BACK'               => 0, // special case
    'REJECTED'                    => 0, // special case
    default                        => 0,
};


    // Latest documents
    $documents = collect();
    if ($onboarding) {
        $documents = EndUserOnboardingDocument::where('end_user_onboarding_id', $onboarding->id)
            ->orderBy('updated_at', 'desc')
            ->get()
            ->unique('document_type')
            ->map(function ($doc) {
                return (object) [
                    'document_type' => $doc->document_type,
                    'file_path'     => $doc->file_path,
                    'status'        => $doc->status ?? 'pending',
                    'remark'        => $doc->remark ?? null,
                    'id'            => $doc->id,
                ];
            });
    }

    // --- Services decoding ---
    $services = collect();
    $serviceName = 'Service';
    $servicePrice = 0;
    $transactions = collect();

    // Fetch tickets
    $tickets = Ticket::where('user_id', $user->id)->latest()->get();

    if (!empty($user->services)) {
        $decoded = json_decode($user->services, true);

        if (is_array($decoded)) {
            $mainServiceName = \App\Models\Service::find($decoded['main_service'] ?? null)->name ?? '-';
            $subServiceName  = \App\Models\Service::find($decoded['sub_service'] ?? null)->name ?? '-';
            $providerName    = \App\Models\ServiceProvider::find($decoded['provider'] ?? null)->name ?? '-';
            $circleName      = \App\Models\ServiceCircle::find($decoded['circle'] ?? null)->name ?? '-';

            // discount display
            $discount = 'N/A';
            if (!empty($decoded['discount_type']) && !empty($decoded['discount_value'])) {
                $discount = $decoded['discount_type'] === 'percent'
                    ? $decoded['discount_value'] . '%'
                    : '₹' . $decoded['discount_value'];
            } elseif ($user->discount_type && $user->discount_value) {
                $discount = $user->discount_type === 'percent'
                    ? $user->discount_value . '%'
                    : '₹' . $user->discount_value;
            }

            $services = collect([
                'Main Service'     => $mainServiceName,
                'Sub Service'      => $subServiceName,
                'Provider'         => $providerName,
                'Circle'           => $circleName,
                'Monthly Cost'     => $decoded['monthly_cost'] ?? ($user->monthly_cost ?? '-'),
                'Tenure'           => ($decoded['tenure'] ?? $user->tenure ?? '-') . ' month(s)',
                'Setup Cost'       => $decoded['setup_cost'] ?? $user->setup_cost ?? 0,
                'Gross Amount'     => $decoded['gross_amount'] ?? null,
                'Advance Payment'  => $decoded['advance_payment'] ?? $user->advance_payment ?? 0,
                'Discount'         => $discount,
                'Discount Amount'  => $decoded['discount_amount'] ?? null,
                'Payable Amount'   => $decoded['payable_amount'] ?? $user->payable_amount ?? 0,
            ]);

            // Transactions
            $transactions = PaymentTransaction::where('user_id', $user->id)->get();

            $serviceName  = $mainServiceName;
            $servicePrice = $decoded['payable_amount'] ?? $user->payable_amount ?? 0;
        }
    }

    return view('enduser.dashboard', compact(
        'documents',
        'services',
        'kycStatus',
        'onboarding',
        'serviceName',
        'servicePrice',
        'tickets',
        'transactions',
        'kycSteps',
        'currentStep'
    ));
}

public function reupload(Request $request, $id)
    {
        $request->validate([
    'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10 MB
        ]);

        $oldDoc = EndUserOnboardingDocument::findOrFail($id);

        // create a safe unique filename
        $filename = time() . '_' . preg_replace('/\s+/', '_', $request->file('document')->getClientOriginalName());

        // store file
$path = $request->file('document')->storeAs('kyc_documents', $filename, 'public');

        // update record
        $oldDoc->file_path = $path;
        $oldDoc->status    = 'pending';
        $oldDoc->remark    = null;
        $oldDoc->updated_at = now();
        $oldDoc->save();

      // 🔔 notify all admins or staff
$admins = User::whereIn('role', ['superadmin','staff'])->get();
Notification::send($admins, new DocumentReuploaded([
    'user_id'       => Auth::id(),                 // 👈 current end user
    'document_id'   => $oldDoc->id,
    'document_type' => $oldDoc->document_type,
    'user_name'     => Auth::user()->name,
]));

        return back()->with('success', 'Document re-uploaded successfully. Awaiting verification.');
    }




    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:enduser'); // Only endusers can access
    }

   public function step($step)
{
    $user = Auth::user();
    $onboarding = $user->endUserOnboarding ?? new EndUserOnboarding();

    // Pull business_entity_type if available
    $businessType = $onboarding->business_entity_type ?? null;

    return view("onboarding.step{$step}", compact('onboarding','businessType'));
}

public function saveStep(Request $request, $step)
    {
        $user = Auth::user();
        $onboarding = $user->endUserOnboarding ?? new EndUserOnboarding(['user_id' => $user->id]);

        switch ($step) {
            case 1:
                if ($request->isMethod('post')) {
    \Log::info('FILES ARRAY:', $_FILES);
    \Log::info('REQUEST ALL:', $request->all());
}

                $request->validate([
                    'business_entity_type' => 'required|string',
                    'payment_receipt'      => 'file|nullable|mimes:pdf,jpg,jpeg,png|max:2048',
                ]);
                $onboarding->business_entity_type = $request->business_entity_type;
                $fileFields = ['payment_receipt'];
                foreach ($fileFields as $field) {
                    if ($request->hasFile($field)) {
                        $path = $request->file($field)->store('kyc_documents', 'public');
                        $onboarding->$field = $path;
                    }
                }

                $onboarding->status = 'pending';
                break;

            case 2:
                $request->validate([
                    'business_legal_name' => 'required|string',
                    'brand_name' => 'required|string',
                    'store_name' => 'required|string',
                    'merchant_website'=> 'required|string',
                    'address' => 'required|string',
                    'pin_code' => 'required',
                    'state' => 'required|string',
                    'district' => 'required|string',
                    'city' => 'required|string',
                    'establishment_year' => 'required|digits:4',
                    'business_mobile' => 'required',
                    'business_email' => 'required|email',
                    'business_pan' => 'nullable|string',
                    'business_cin' => 'nullable|string',
                    'partner_deed_number' => 'nullable|string',
                    'shop_act_number' => 'nullable|string',
                    'gstin' => 'nullable|string',
                    'turnover_financial_year' => 'nullable|string',
                    'turnover_amount' => 'nullable|numeric',
                    'nature_of_business' => 'nullable|string',
                    'mcc' => 'nullable|string',
                    'merchant_website_url' => 'nullable|url',
                ]);
                $onboarding->fill($request->only([
                    'business_legal_name', 'brand_name', 'store_name','merchant_website', 'registered_address', 'pin_code', 'state', 'district', 'city', 'establishment_year',
                    'business_mobile', 'business_email', 'business_pan', 'business_cin', 'partnership_deed_number', 'shop_act_number', 'gstin',
                    'turnover_financial_year', 'turnover_amount', 'nature_of_business', 'mcc', 'merchant_website_url'
                ]));
                break;

            case 3:
                $request->validate([
                    'personal_name' => 'required|string',
                    'personal_address' => 'required|string',
                    'personal_pin_code' => 'required',
                    'personal_state' => 'required|string',
                    'personal_district' => 'required|string',
                    'personal_city' => 'required|string',
                    'personal_mobile' => 'required',
                    'personal_email' => 'required|email',
                    'personal_pan' => 'nullable|string',
                    'kyc_document_type' => 'nullable|string',
                    'kyc_document_number' => 'nullable|string',
                    'passport_expiry_date' => 'nullable|date',
                ]);
                $onboarding->fill($request->only([
                    'personal_name', 'personal_address', 'personal_pin_code', 'personal_state', 'personal_district', 'personal_city',
                    'personal_mobile', 'personal_email', 'personal_pan', 'kyc_document_type', 'kyc_document_number', 'passport_expiry_date'
                ]));
                break;

            case 4:
                $request->validate(['product_type' => 'required']);
                $onboarding->fill($request->only([
                    'product_type', 'max_daily_amount', 'min_txn_limit', 'max_txn_limit', 'credit_limit'
                ]));
                break;

            case 5:
                $request->validate([
                    'account_type' => 'required|string',
                    'beneficiary_name' => 'required|string',
                    'bank_account_number' => 'required|string',
                    'ifsc_code' => 'required|string',
                ]);
                $onboarding->fill($request->only([
                    'account_type', 'beneficiary_name', 'bank_account_number', 'ifsc_code',
                    'bank_name', 'branch_name', 'bank_pin_code', 'bank_state', 'bank_district', 'bank_city'
                ]));
                break;

            case 6:
                $request->validate(['merchant_vpa' => 'required|string']);
                $onboarding->merchant_vpa = $request->merchant_vpa;
                break;

            case 7:
                $request->validate([
    'business_pan_doc' => 'file|nullable',
    'business_address_proof_type' => 'string|nullable',
    'business_address_proof' => 'file|nullable',
    'moa_copy' => 'file|nullable',
    'aoa_copy' => 'file|nullable',
    'registration_certificate' => 'file|nullable',
    'gst_registration_document' => 'file|nullable',
    'business_licence_document' => 'file|nullable',
    'store_inside_image' => 'file|nullable',
    'store_outside_image' => 'file|nullable',
    'nsdl_declaration' => 'file|nullable',
    'nsdl_ma_declaration' => 'file|nullable',
    'board_resolution' => 'file|nullable',
    'filed_itr' => 'boolean|nullable',
    'reason_not_filing_itr' => 'string|nullable',
    'ind_pan_card' => 'file|nullable',
    'kyc_doc_front_page' => 'file|nullable',
    'kyc_doc_back_page' => 'file|nullable',
    'ind_address_proof_type' => 'string|nullable',
    'ind_address_proof' => 'file|nullable',
    'ind_photo' => 'file|nullable',
    'bank_account_proof_type' => 'string|nullable',
    'bank_account_proof' => 'file|nullable',
    'partnership_deed'=>'file|nullable',
    'itr_file'=>'file|nullable',
]);

                $fileFields = [
                    'business_pan_doc', 'business_address_proof', 'moa_copy', 'aoa_copy', 'registration_certificate',
                    'gst_registration_document', 'business_licence_document', 'store_inside_image', 'store_outside_image',
                    'nsdl_declaration', 'nsdl_ma_declaration', 'board_resolution','ind_pan_card','kyc_doc_front_page','kyc_doc_back_page','ind_address_proof_type','ind_address_proof','ind_photo', 'bank_account_proof','partnership_deed','itr_file'
                ];
                foreach ($fileFields as $field) {
                    if ($request->hasFile($field)) {
                        $path = $request->file($field)->store('kyc_documents', 'public');
                        $onboarding->$field = $path;
                    }
                }
                $onboarding->business_address_proof_type = $request->business_address_proof_type;
                $onboarding->filed_itr = $request->filed_itr;
                $onboarding->reason_not_filing_itr = $request->filed_itr ? null : $request->reason_not_filing_itr;
                $onboarding->status = 'pending';
                break;
        }

        $onboarding->save();

        if ($step < 7) {
            return redirect()->route('onboarding.step', $step + 1)->with('success', 'Step saved.');
        }
        return redirect()->route('enduser.dashboard')->with('success', 'Onboarding completed. Stay tuned!');
    }

    public function responses()
    {
        $user = Auth::user();
        $onboarding = $user->endUserOnboarding;
        if (!$onboarding) {
            return redirect()->route('enduser.dashboard')->with('error', 'No onboarding data found.');
        }
        return view('enduser.responses', compact('onboarding'));
    }


public function services()
{
    $user = auth()->user();

    // Fetch all services assigned to this user
    $assignedServices = $user->services; // Collection of Service models

    return view('enduser.services', compact('assignedServices'));
}

public function accept(User $user)
    {
        $user->status = 'accepted';
        $user->save();

        return redirect()->route('admin.dashboard')->with('success','User accepted successfully');
    }


}
