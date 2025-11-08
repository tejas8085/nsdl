@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">EndUser Onboarding Details: {{ $enduser->name }}</h2>

@if(!$enduser->endUserOnboarding)
    <div class="text-red-600">No onboarding data found for this user.</div>
@else
<div class="grid gap-4">

    {{-- Business Details --}}
    <div class="bg-white p-4 shadow rounded">
        <h3 class="font-bold mb-2">Business Details</h3>
        <p><strong>Entity Type:</strong> {{ $enduser->endUserOnboarding->business_entity_type }}</p>
        <p><strong>Legal Name:</strong> {{ $enduser->endUserOnboarding->business_legal_name }}</p>
        <p><strong>Brand Name:</strong> {{ $enduser->endUserOnboarding->brand_name }}</p>
        <p><strong>Store Name:</strong> {{ $enduser->endUserOnboarding->store_name }}</p>
        <p><strong>Address:</strong> {{ $enduser->endUserOnboarding->address }}, {{ $enduser->endUserOnboarding->city }}, {{ $enduser->endUserOnboarding->state }} - {{ $enduser->endUserOnboarding->pincode }}</p>
        <p><strong>Mobile:</strong> {{ $enduser->endUserOnboarding->mobile }}</p>
        <p><strong>Email:</strong> {{ $enduser->endUserOnboarding->email }}</p>
        <p><strong>PAN:</strong> {{ $enduser->endUserOnboarding->PAN }}</p>
        <p><strong>CIN:</strong> {{ $enduser->endUserOnboarding->CIN }}</p>
        <p><strong>GSTIN:</strong> {{ $enduser->endUserOnboarding->GSTIN }}</p>
        <p><strong>Turnover (Financial Year):</strong> {{ $enduser->endUserOnboarding->turnover_financial_year }} - {{ $enduser->endUserOnboarding->turnover_amount }}</p>
        <p><strong>Nature of Business:</strong> {{ $enduser->endUserOnboarding->nature_of_business }}</p>
        <p><strong>MCC:</strong> {{ $enduser->endUserOnboarding->MCC }}</p>
        <p><strong>Merchant Website:</strong> {{ $enduser->endUserOnboarding->merchant_website_url }}</p>
    </div>

    {{-- Personal Details --}}
    <div class="bg-white p-4 shadow rounded">
        <h3 class="font-bold mb-2">Personal Details</h3>
        <p><strong>Name:</strong> {{ $enduser->endUserOnboarding->personal_name }}</p>
        <p><strong>Address:</strong> {{ $enduser->endUserOnboarding->personal_address }}, {{ $enduser->endUserOnboarding->personal_city }}, {{ $enduser->endUserOnboarding->personal_state }} - {{ $enduser->endUserOnboarding->personal_pincode }}</p>
        <p><strong>Mobile:</strong> {{ $enduser->endUserOnboarding->personal_mobile }}</p>
        <p><strong>Email:</strong> {{ $enduser->endUserOnboarding->personal_email }}</p>
        <p><strong>PAN:</strong> {{ $enduser->endUserOnboarding->personal_PAN }}</p>
        <p><strong>KYC Type:</strong> {{ $enduser->endUserOnboarding->kyc_type }}</p>
        <p><strong>Doc Number:</strong> {{ $enduser->endUserOnboarding->doc_number }}</p>
        <p><strong>Passport Expiry:</strong> {{ $enduser->endUserOnboarding->passport_expiry_date ?? $enduser->endUserOnboarding->passport_expiry }}</p>
    </div>

    {{-- Bank / Product Info --}}
    <div class="bg-white p-4 shadow rounded">
        <h3 class="font-bold mb-2">Bank / Product Info</h3>
        <p><strong>Product Type:</strong> {{ $enduser->endUserOnboarding->product_type }}</p>
        <p><strong>Daily Limit:</strong> {{ $enduser->endUserOnboarding->max_daily_amount ?? $enduser->endUserOnboarding->daily_limit }}</p>
        <p><strong>Transaction Min / Max:</strong> {{ $enduser->endUserOnboarding->min_txn_limit ?? $enduser->endUserOnboarding->per_transaction_min }} / {{ $enduser->endUserOnboarding->max_txn_limit ?? $enduser->endUserOnboarding->per_transaction_max }}</p>
        <p><strong>Credit Limit:</strong> {{ $enduser->endUserOnboarding->credit_limit }}</p>
        <p><strong>Account Type:</strong> {{ $enduser->endUserOnboarding->account_type }}</p>
        <p><strong>Beneficiary Name:</strong> {{ $enduser->endUserOnboarding->beneficiary_name }}</p>
        <p><strong>Account Number:</strong> {{ $enduser->endUserOnboarding->bank_account_number ?? $enduser->endUserOnboarding->account_number }}</p>
        <p><strong>IFSC:</strong> {{ $enduser->endUserOnboarding->ifsc_code ?? $enduser->endUserOnboarding->IFSC }}</p>
        <p><strong>Bank Name:</strong> {{ $enduser->endUserOnboarding->bank_name }}</p>
        <p><strong>Branch:</strong> {{ $enduser->endUserOnboarding->branch_name ?? $enduser->endUserOnboarding->branch }}</p>
        <p><strong>Bank Pin:</strong> {{ $enduser->endUserOnboarding->bank_pin_code ?? $enduser->endUserOnboarding->bank_pincode }}</p>
        <p><strong>Bank State / District / City:</strong> {{ $enduser->endUserOnboarding->bank_state }}, {{ $enduser->endUserOnboarding->bank_district }}, {{ $enduser->endUserOnboarding->bank_city }}</p>
        <p><strong>Merchant VPA:</strong> {{ $enduser->endUserOnboarding->merchant_vpa }}</p>
    </div>

    {{-- KYC / Documents --}}
<div class="bg-white p-4 shadow rounded">
    <h3 class="font-bold mb-2">KYC / Documents</h3>

    @php
        $docs = [
            'Business PAN Doc' => $enduser->endUserOnboarding->business_pan_doc,
            'Business Address Proof' => $enduser->endUserOnboarding->business_address_proof,
            'MOA Copy' => $enduser->endUserOnboarding->moa_copy,
            'AOA Copy' => $enduser->endUserOnboarding->aoa_copy,
            'Registration Certificate' => $enduser->endUserOnboarding->registration_certificate,
            'GST Registration Document' => $enduser->endUserOnboarding->gst_registration_document,
            'Business Licence Document' => $enduser->endUserOnboarding->business_licence_document,
            'Store Inside Image' => $enduser->endUserOnboarding->store_inside_image,
            'Store Outside Image' => $enduser->endUserOnboarding->store_outside_image,
            'NSDL Declaration' => $enduser->endUserOnboarding->nsdl_declaration,
            'NSDL MA Declaration' => $enduser->endUserOnboarding->nsdl_ma_declaration,
            'Board Resolution' => $enduser->endUserOnboarding->board_resolution,
        ];
    @endphp

    <ul class="list-disc ml-6">
        @foreach($docs as $label => $file)
            @if($file)
                <li class="mb-1">
                    {{ $label }}:
                    <a href="{{ Storage::url($file) }}" target="_blank" class="text-white bg-blue-600 px-2 py-1 rounded hover:bg-blue-700">View</a>
                </li>
            @else
                <li>{{ $label }}: <span class="text-gray-500">Not uploaded</span></li>
            @endif
        @endforeach
    </ul>

    <p class="mt-2"><strong>ITR Filed:</strong> {{ $enduser->endUserOnboarding->filed_itr ? 'Yes' : 'No' }}</p>
    @if(!$enduser->endUserOnboarding->filed_itr)
        <p><strong>Reason Not Filing ITR:</strong> {{ $enduser->endUserOnboarding->reason_not_filing_itr ?? 'N/A' }}</p>
    @endif
</div>


    {{-- Status --}}
    <div class="bg-white p-4 shadow rounded">
        <h3 class="font-bold mb-2">Status</h3>
        <p>{{ ucfirst($enduser->endUserOnboarding->status) }}</p>
    </div>

</div>
@endif
@endsection
