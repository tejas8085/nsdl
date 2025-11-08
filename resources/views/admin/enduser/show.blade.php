@extends('layouts.app')

@section('content')
<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">End User Details</h2>

    {{-- User Info --}}
    <div class="bg-white p-4 mb-6 shadow rounded">
        <h3 class="text-lg font-semibold mb-2">User Info</h3>
        <p><strong>ID:</strong> {{ $user->id }}</p>
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Phone:</strong> {{ $user->phone }}</p>
    </div>

    {{-- Onboarding Info --}}
    @if($onboarding)
    <div class="bg-white p-4 shadow rounded">
        <h3 class="text-lg font-semibold mb-2">Onboarding Info</h3>
        <table class="min-w-full border">
            <tbody>
                @php
                    // Fields to display (exclude all file/document fields)
                    $excludeFields = [
                        'id', 'payment_receipt',
                        'business_pan_doc', 'business_address_proof', 'moa_copy', 'aoa_copy', 
                        'registration_certificate', 'gst_registration_document', 'business_licence_document',
                        'store_inside_image', 'store_outside_image', 'nsdl_declaration', 'nsdl_ma_declaration',
                        'board_resolution', 'ind_address_proof', 'ind_pan_card', 'kyc_doc_front_page', 
                        'kyc_doc_back_page', 'ind_photo'
                    ];
                @endphp

                @foreach($onboarding->getAttributes() as $field => $value)
                    @if(!in_array($field, $excludeFields))
                        <tr>
                            <td class="border px-4 py-2 font-semibold">{{ ucwords(str_replace('_',' ',$field)) }}</td>
                            <td class="border px-4 py-2">{{ $value ?? '-' }}</td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
    @else
        <p class="text-gray-600">No onboarding record found for this user.</p>
    @endif
</div>
@endsection
