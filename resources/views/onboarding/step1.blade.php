@extends('layouts.app')

@php $showTimeline = true; @endphp

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Step 1: Business Entity Type</h2>

    {{-- Success message --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-3">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('onboarding.saveStep', 1) }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Radio Buttons --}}
        <div class="space-y-3 radio-col">
            @foreach(['sole' => 'Sole Proprietary', 'partnership' => 'Partnership', 'public' => 'Public Limited Company', 'private' => 'Private Limited Company'] as $value => $label)
                <label class="flex items-center gap-2">
                    <input type="radio" name="business_entity_type" value="{{ $value }}" 
                        @if(old('business_entity_type', $onboarding->business_entity_type ?? '') == $value) checked @endif />
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </div>
        @error('business_entity_type')
            <p class="text-red-500 mt-1">{{ $message }}</p>
        @enderror

        {{-- Payment Receipt --}}
        <div class="mt-4">
            <label class="block font-semibold">Payment Receipt <span class="text-red-600">*</span></label>
            
            @if(!empty($onboarding->payment_receipt))
                {{-- Show preview/download button if file already uploaded --}}
                <div class="flex items-center gap-3 mt-1">
                    <a href="{{ Storage::url($onboarding->payment_receipt) }}" target="_blank" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                        Preview Document
                    </a>
                    <span class="text-gray-500 text-sm">Upload new file to replace</span>
                </div>
            @endif

            <input type="file" name="payment_receipt" class="border p-2 rounded w-full mt-2" />
            @error('payment_receipt')
                <p class="text-red-500">{{ $message }}</p>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit" class="mt-4 bg-red-700 text-white px-4 py-2 rounded hover:bg-red-800">Next</button>
    </form>
</div>
@endsection
