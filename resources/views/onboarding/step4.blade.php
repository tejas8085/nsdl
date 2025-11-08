@extends('layouts.app')
@php $showTimeline = true; @endphp

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Step 4: Product Information</h2>
    <form action="{{ route('onboarding.saveStep', 4) }}" method="POST">
        @csrf
        <div style="max-width:420px;">
            <label class="block font-semibold mb-1">Product Type <span class="text-red-600">*</span></label>
            <select name="product_type" id="product_type" class="border p-2 rounded w-full" required>
                <option value="">Select Product Type</option>
                <option value="UPI" @if(old('product_type', $onboarding->product_type ?? '') == 'UPI') selected @endif>UPI</option>
                <option value="sqr" @if(old('product_type', $onboarding->product_type ?? '') == 'sqr') selected @endif>Static QR</option>
                <option value="dqr" @if(old('product_type', $onboarding->product_type ?? '') == 'dqr') selected @endif>Dynamic QR</option>
            </select>
            @error('product_type')
                <p class="text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-6 font-semibold text-gray-700 border-t pt-3 mb-4">Product Limit</div>

        <div class="grid grid-cols-5 gap-2 text-sm text-gray-600 font-semibold border-t border-b py-2">
            <div>Product</div>
            <div>Maximum Amount Usage (Daily)</div>
            <div>Per Transaction Limit (Minimum)</div>
            <div>Per Transaction Limit (Maximum)</div>
            <div>Credit Limit (Limit Amount)</div>
        </div>

        {{-- UPI Product Limits --}}
        <div id="UPI-limits" class="grid grid-cols-5 gap-2 items-center py-2 product-limits" style="display:none;">
            <div>UPI</div>
            <input type="number" name="max_daily_amount" value="{{ old('max_daily_amount', $onboarding->max_daily_amount ?? '') }}" class="border p-2 rounded" />
            <input type="number" name="min_txn_limit" value="{{ old('min_txn_limit', $onboarding->min_txn_limit ?? '') }}" class="border p-2 rounded" />
            <input type="number" name="max_txn_limit" value="{{ old('max_txn_limit', $onboarding->max_txn_limit ?? '') }}" class="border p-2 rounded" />
            <input type="number" name="credit_limit" value="{{ old('credit_limit', $onboarding->credit_limit ?? '') }}" class="border p-2 rounded" />
        </div>

        {{-- Static QR Product Limits --}}
        <div id="sqr-limits" class="grid grid-cols-5 gap-2 items-center py-2 product-limits" style="display:none;">
            <div>Static QR</div>
            <input type="number" name="sqr_max_daily_amount" value="{{ old('sqr_max_daily_amount') }}" class="border p-2 rounded" />
            <input type="number" name="sqr_min_txn_limit" value="{{ old('sqr_min_txn_limit') }}" class="border p-2 rounded" />
            <input type="number" name="sqr_max_txn_limit" value="{{ old('sqr_max_txn_limit') }}" class="border p-2 rounded" />
            <input type="number" name="sqr_credit_limit" value="{{ old('sqr_credit_limit') }}" class="border p-2 rounded" />
        </div>

        {{-- Dynamic QR Product Limits --}}
        <div id="dqr-limits" class="grid grid-cols-5 gap-2 items-center py-2 product-limits" style="display:none;">
            <div>Dynamic QR</div>
            <input type="number" name="dqr_max_daily_amount" value="{{ old('dqr_max_daily_amount') }}" class="border p-2 rounded" />
            <input type="number" name="dqr_min_txn_limit" value="{{ old('dqr_min_txn_limit') }}" class="border p-2 rounded" />
            <input type="number" name="dqr_max_txn_limit" value="{{ old('dqr_max_txn_limit') }}" class="border p-2 rounded" />
            <input type="number" name="dqr_credit_limit" value="{{ old('dqr_credit_limit') }}" class="border p-2 rounded" />
        </div>

        @error('max_daily_amount')<p class="text-red-500">{{ $message }}</p>@enderror
        @error('min_txn_limit')<p class="text-red-500">{{ $message }}</p>@enderror
        @error('max_txn_limit')<p class="text-red-500">{{ $message }}</p>@enderror
        @error('credit_limit')<p class="text-red-500">{{ $message }}</p>@enderror

        <div class="mt-6 flex justify-between">
            <a href="{{ route('onboarding.step', 3) }}" class="bg-gray-300 px-4 py-2 rounded">Back</a>
            <button type="submit" class="bg-red-700 text-white px-4 py-2 rounded hover:bg-red-800">Next</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const productTypeSelect = document.getElementById('product_type');
        const productLimits = document.querySelectorAll('.product-limits');

        function updateProductLimits() {
            productLimits.forEach(el => el.style.display = 'none');
            const selected = productTypeSelect.value;
            if (selected === 'UPI') {
                document.getElementById('UPI-limits').style.display = 'grid';
            } else if (selected === 'sqr') {
                document.getElementById('sqr-limits').style.display = 'grid';
            } else if (selected === 'dqr') {
                document.getElementById('dqr-limits').style.display = 'grid';
            }
        }

        productTypeSelect.addEventListener('change', updateProductLimits);

        // Initialize on page load
        updateProductLimits();
    });
</script>
@endsection
