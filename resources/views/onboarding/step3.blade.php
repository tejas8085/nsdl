@extends('layouts.app')
@php $showTimeline = true; @endphp

@section('content')
<div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Step 3: Personal Information</h2>
    <form action="{{ route('onboarding.saveStep', 3) }}" method="POST">
        @csrf
        <div class="grid grid-cols-3 gap-6">
            <div>
                <label class="block font-semibold">Name (As per Aadhaar) <span class="text-red-600">*</span></label>
                <input name="personal_name" value="{{ old('personal_name', $onboarding->personal_name ?? '') }}" class="border p-2 rounded w-full" />
                @error('personal_name')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block font-semibold">Address <span class="text-red-600">*</span></label>
                <input name="personal_address" value="{{ old('personal_address', $onboarding->personal_address ?? '') }}" class="border p-2 rounded w-full" />
                @error('personal_address')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block font-semibold">PIN Code <span class="text-red-600">*</span></label>
                <input name="personal_pin_code" value="{{ old('personal_pin_code', $onboarding->personal_pin_code ?? '') }}" class="border p-2 rounded w-full" />
                @error('personal_pin_code')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">State <span class="text-red-600">*</span></label>
                <input name="personal_state" value="{{ old('personal_state', $onboarding->personal_state ?? '') }}" class="border p-2 rounded w-full" />
                @error('personal_state')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block font-semibold">District <span class="text-red-600">*</span></label>
                <input name="personal_district" value="{{ old('personal_district', $onboarding->personal_district ?? '') }}" class="border p-2 rounded w-full" />
                @error('personal_district')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block font-semibold">City <span class="text-red-600">*</span></label>
                <input name="personal_city" value="{{ old('personal_city', $onboarding->personal_city ?? '') }}" class="border p-2 rounded w-full" />
                @error('personal_city')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Mobile Number <span class="text-red-600">*</span></label>
                <input name="personal_mobile" value="{{ old('personal_mobile', $onboarding->personal_mobile ?? '') }}" class="border p-2 rounded w-full" />
                @error('personal_mobile')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block font-semibold">Email Id <span class="text-red-600">*</span></label>
                <input type="email" name="personal_email" value="{{ old('personal_email', $onboarding->personal_email ?? '') }}" class="border p-2 rounded w-full" />
                @error('personal_email')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block font-semibold">PAN <span class="text-red-600">*</span></label>
                <input name="personal_pan" value="{{ old('personal_pan', $onboarding->personal_pan ?? '') }}" class="border p-2 rounded w-full" />
                @error('personal_pan')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">KYC Document Type <span class="text-red-600">*</span></label>
                <select name="kyc_document_type" class="border p-2 rounded w-full">
                    <option value="">Select KYC document Type</option>
                    @foreach(['Aadhaar', 'PAN Card', 'Passport', 'Driving License'] as $type)
                        <option value="{{ $type }}" @if(old('kyc_document_type', $onboarding->kyc_document_type ?? '') == $type) selected @endif>{{ $type }}</option>
                    @endforeach
                </select>
                @error('kyc_document_type')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">KYC Document Number <span class="text-red-600">*</span></label>
                <input name="kyc_document_number" value="{{ old('kyc_document_number', $onboarding->kyc_document_number ?? '') }}" class="border p-2 rounded w-full" />
                @error('kyc_document_number')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Passport Expiry Date</label>
                <input type="date" name="passport_expiry_date" value="{{ old('passport_expiry_date', $onboarding->passport_expiry_date ?? '') }}" class="border p-2 rounded w-full" />
                @error('passport_expiry_date')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="mt-6 flex justify-between">
            <a href="{{ route('onboarding.step', 2) }}" class="bg-gray-300 px-4 py-2 rounded">Back</a>
            <button type="submit" class="bg-red-700 text-white px-4 py-2 rounded hover:bg-red-800">Next</button>
        </div>
    </form>
</div>
@endsection
