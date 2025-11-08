@extends('layouts.app')
@php $showTimeline = true; @endphp

@section('content')
<div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Step 5: Bank Information</h2>
    <form action="{{ route('onboarding.saveStep', 5) }}" method="POST">
        @csrf
        <div class="grid grid-cols-3 gap-6 max-w-5xl">
            <div>
                <label class="block font-semibold">Account Type <span class="text-red-600">*</span></label>
                <select name="account_type" class="border p-2 rounded w-full">
                    <option value="">Select Account Type</option>
                    <option value="Current" @if(old('account_type', $onboarding->account_type ?? '') == 'Current') selected @endif>Current</option>
                    <option value="Savings" @if(old('account_type', $onboarding->account_type ?? '') == 'Savings') selected @endif>Savings</option>
                </select>
                @error('account_type')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Beneficiary Name <span class="text-red-600">*</span></label>
                <input name="beneficiary_name" value="{{ old('beneficiary_name', $onboarding->beneficiary_name ?? '') }}" class="border p-2 rounded w-full" />
                @error('beneficiary_name')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Bank Account Number <span class="text-red-600">*</span></label>
                <input name="bank_account_number" value="{{ old('bank_account_number', $onboarding->bank_account_number ?? '') }}" class="border p-2 rounded w-full" />
                @error('bank_account_number')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">IFSC Code <span class="text-red-600">*</span></label>
                <input name="ifsc_code" value="{{ old('ifsc_code', $onboarding->ifsc_code ?? '') }}" class="border p-2 rounded w-full" />
                @error('ifsc_code')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Bank Name <span class="text-red-600">*</span></label>
                <input name="bank_name" value="{{ old('bank_name', $onboarding->bank_name ?? '') }}" class="border p-2 rounded w-full" />
                @error('bank_name')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Branch Name</label>
                <input name="branch_name" value="{{ old('branch_name', $onboarding->branch_name ?? '') }}" class="border p-2 rounded w-full" />
                @error('branch_name')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Bank Pin Code <span class="text-red-600">*</span></label>
                <input name="bank_pin_code" value="{{ old('bank_pin_code', $onboarding->bank_pin_code ?? '') }}" class="border p-2 rounded w-full" />
                @error('bank_pin_code')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">State <span class="text-red-600">*</span></label>
                <input name="bank_state" value="{{ old('bank_state', $onboarding->bank_state ?? '') }}" class="border p-2 rounded w-full" />
                @error('bank_state')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">District <span class="text-red-600">*</span></label>
                <input name="bank_district" value="{{ old('bank_district', $onboarding->bank_district ?? '') }}" class="border p-2 rounded w-full" />
                @error('bank_district')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">City <span class="text-red-600">*</span></label>
                <input name="bank_city" value="{{ old('bank_city', $onboarding->bank_city ?? '') }}" class="border p-2 rounded w-full" />
                @error('bank_city')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6 flex justify-between items-center">
            <a href="{{ route('onboarding.step', 4) }}" class="bg-gray-300 px-4 py-2 rounded">Back</a>
            <button type="button" class="btn outline px-4 py-2 rounded border-red-600 text-red-600 hover:bg-red-100">Bene verify</button>
            <button type="submit" class="bg-red-700 text-white px-4 py-2 rounded hover:bg-red-800">Next</button>
        </div>
    </form>
</div>
@endsection
