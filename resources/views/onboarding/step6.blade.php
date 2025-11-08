@extends('layouts.app')
@php $showTimeline = true; @endphp

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Step 6: Create VPA</h2>
    <form action="{{ route('onboarding.saveStep', 6) }}" method="POST">
        @csrf
        <div style="max-width:420px;">
            <label class="block font-semibold">Create Merchant VPA <span class="text-red-600">*</span></label>
            <input name="merchant_vpa" value="{{ old('merchant_vpa', $onboarding->merchant_vpa ?? '') }}" class="border p-2 rounded w-full" placeholder="Enter Create Merchant VPA" />
            <p class="text-gray-500 mt-1 text-sm">Verify</p>
            @error('merchant_vpa')<p class="text-red-500">{{ $message }}</p>@enderror
        </div>
        <div class="mt-6 flex justify-between">
            <a href="{{ route('onboarding.step', 5) }}" class="bg-gray-300 px-4 py-2 rounded">Back</a>
            <button type="submit" class="bg-red-700 text-white px-4 py-2 rounded hover:bg-red-800">Next</button>
        </div>
    </form>
</div>
@endsection
