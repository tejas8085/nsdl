@extends('layouts.app')
@php $showTimeline = true; @endphp

@section('content')
<div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Step 7: KYC Documents</h2>
    <form action="{{ route('onboarding.saveStep', 7) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

              {{-- Business Documents --}}
            <div>
                <label class="block font-semibold">Business PAN <span class="text-red-600">*</span></label>
                <input type="file" name="business_pan_doc" class="border p-2 rounded w-full" />
                @if($onboarding->business_pan_doc)
                    <a href="{{ Storage::url($onboarding->business_pan_doc) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('business_pan_doc')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Business Address Proof Type <span class="text-red-600">*</span></label>
                <select name="business_address_proof_type" class="border p-2 rounded w-full">
                    <option value="">Select Business Address Proof Type</option>
                    @foreach(['Electricity Bill', 'Rent Agreement', 'Property Tax'] as $option)
                        <option value="{{ $option }}" @if(old('business_address_proof_type', $onboarding->business_address_proof_type) == $option) selected @endif>{{ $option }}</option>
                    @endforeach
                </select>
                @error('business_address_proof_type')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Business Address Proof <span class="text-red-600">*</span></label>
                <input type="file" name="business_address_proof" class="border p-2 rounded w-full" />
                @if($onboarding->business_address_proof)
                    <a href="{{ Storage::url($onboarding->business_address_proof) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('business_address_proof')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- Conditionally show documents --}}
            @if(in_array($businessType, ['public','private']))
                <div>
                    <label class="block font-semibold">Signed Attached Copy of MOA <span class="text-red-600">*</span></label>
                    <input type="file" name="moa_copy" class="border p-2 rounded w-full" />
                    @if($onboarding->moa_copy)
                        <a href="{{ Storage::url($onboarding->moa_copy) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                    @endif
                    @error('moa_copy')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block font-semibold">Signed Attached Copy of AOA <span class="text-red-600">*</span></label>
                    <input type="file" name="aoa_copy" class="border p-2 rounded w-full" />
                    @if($onboarding->aoa_copy)
                        <a href="{{ Storage::url($onboarding->aoa_copy) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                    @endif
                    @error('aoa_copy')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
            @elseif($businessType === 'partnership')
                <div>
                    <label class="block font-semibold">Partnership Deed <span class="text-red-600">*</span></label>
                    <input type="file" name="partnership_deed" class="border p-2 rounded w-full" />
                    @if($onboarding->partnership_deed)
                        <a href="{{ Storage::url($onboarding->partnership_deed) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                    @endif
                    @error('partnership_deed')<p class="text-red-500">{{ $message }}</p>@enderror
                </div>
            @endif

            <div>
                <label class="block font-semibold">Registration Certificate <span class="text-red-600">*</span></label>
                <input type="file" name="registration_certificate" class="border p-2 rounded w-full" />
                @if($onboarding->registration_certificate)
                    <a href="{{ Storage::url($onboarding->registration_certificate) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('registration_certificate')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">GST Registration Document <span class="text-red-600">*</span></label>
                <input type="file" name="gst_registration_document" class="border p-2 rounded w-full" />
                @if($onboarding->gst_registration_document)
                    <a href="{{ Storage::url($onboarding->gst_registration_document) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('gst_registration_document')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Business Licence Document <span class="text-red-600">*</span></label>
                <input type="file" name="business_licence_document" class="border p-2 rounded w-full" />
                @if($onboarding->business_licence_document)
                    <a href="{{ Storage::url($onboarding->business_licence_document) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('business_licence_document')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Store Inside Image <span class="text-red-600">*</span></label>
                <input type="file" name="store_inside_image" class="border p-2 rounded w-full" />
                @if($onboarding->store_inside_image)
                    <a href="{{ Storage::url($onboarding->store_inside_image) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('store_inside_image')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Store Outside Image <span class="text-red-600">*</span></label>
                <input type="file" name="store_outside_image" class="border p-2 rounded w-full" />
                @if($onboarding->store_outside_image)
                    <a href="{{ Storage::url($onboarding->store_outside_image) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('store_outside_image')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>
<div>
    <label class="block font-semibold">NSDL Declaration <span class="text-red-600">*</span></label>
    <div class="flex gap-2 items-center">
        <input type="file" name="nsdl_declaration" class="border p-2 rounded w-full" />
        <a href="{{ asset('templates/NSDL_Declaration_Template.pdf') }}" 
           class="text-red-700 hover:underline" 
           download="NSDL_Declaration_Template.pdf">
           Download Template
        </a>
    </div>
    @if($onboarding->nsdl_declaration)
        <a href="{{ Storage::url($onboarding->nsdl_declaration) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
    @endif
    @error('nsdl_declaration')
        <p class="text-red-500">{{ $message }}</p>
    @enderror
</div>

<div>
    <label class="block font-semibold">NSDL MA Declaration <span class="text-red-600">*</span></label>
    <div class="flex gap-2 items-center">
        <input type="file" name="nsdl_ma_declaration" class="border p-2 rounded w-full" />
        <a href="{{ asset('templates/NSDL_MA_Declaration_Template.pdf') }}" 
           class="text-red-700 hover:underline" 
           download="NSDL_MA_Declaration_Template.pdf">
           Download Template
        </a>
    </div>
    @if($onboarding->nsdl_ma_declaration)
        <a href="{{ Storage::url($onboarding->nsdl_ma_declaration) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
    @endif
    @error('nsdl_ma_declaration')
        <p class="text-red-500">{{ $message }}</p>
    @enderror
</div>


            <div>
                <label class="block font-semibold">Board Resolution <span class="text-red-600">*</span></label>
                <div class="flex gap-2 items-center">
                    <input type="file" name="board_resolution" class="border p-2 rounded w-full" />
<a href="{{ asset('templates/Board_Resolution_Template.pdf') }}" 
   class="text-red-700 hover:underline" 
   download="Board_Resolution_Template.pdf">
   Download Template
</a>                </div>
                @if($onboarding->board_resolution)
                    <a href="{{ Storage::url($onboarding->board_resolution) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('board_resolution')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
    <label class="block font-semibold">Have you filed your Income Tax Return (ITR)? <span class="text-red-600">*</span></label>
    <select name="filed_itr" id="filed_itr_select" class="border p-2 rounded w-full">
        <option value="">Select</option>
        <option value="1" @if(old('filed_itr', $onboarding->filed_itr) == 1) selected @endif>Yes</option>
        <option value="0" @if(old('filed_itr', $onboarding->filed_itr) == 0) selected @endif>No</option>
    </select>
    @error('filed_itr')<p class="text-red-500">{{ $message }}</p>@enderror
</div>

{{-- ITR file upload (only if filed) --}}
<div id="itr_file_container" style="display:none;">
    <label class="block font-semibold">Upload Filed ITR <span class="text-red-600">*</span></label>
    <input type="file" name="itr_file" class="border p-2 rounded w-full" />
    @if($onboarding->itr_file)
        <a href="{{ Storage::url($onboarding->itr_file) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
    @endif
    @error('itr_file')<p class="text-red-500">{{ $message }}</p>@enderror
</div>

{{-- Reason field (only if not filed) --}}
<div id="itr_reason_container" style="display:none;">
    <label class="block font-semibold">Reason for Not Filing ITR?</label>
    <input name="reason_not_filing_itr" value="{{ old('reason_not_filing_itr', $onboarding->reason_not_filing_itr ?? '') }}" class="border p-2 rounded w-full" />
    @error('reason_not_filing_itr')<p class="text-red-500">{{ $message }}</p>@enderror
</div>

        </div>

        {{-- Person 1 Documents --}}
        <h2 class="text-2xl font-bold mt-8 mb-4">Person 1 Documents</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <div>
                <label class="block font-semibold">Individual PAN Card <span class="text-red-600">*</span></label>
                <input type="file" name="ind_pan_card" class="border p-2 rounded w-full" />
                @if($onboarding->ind_pan_card)
                    <a href="{{ Storage::url($onboarding->ind_pan_card) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('ind_pan_card')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">KYC Document Front Page <span class="text-red-600">*</span></label>
                <input type="file" name="kyc_doc_front_page" class="border p-2 rounded w-full" />
                @if($onboarding->kyc_doc_front_page)
                    <a href="{{ Storage::url($onboarding->kyc_doc_front_page) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('kyc_doc_front_page')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">KYC Document Back Page <span class="text-red-600">*</span></label>
                <input type="file" name="kyc_doc_back_page" class="border p-2 rounded w-full" />
                @if($onboarding->kyc_doc_back_page)
                    <a href="{{ Storage::url($onboarding->kyc_doc_back_page) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('kyc_doc_back_page')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Individual Address Proof Type <span class="text-red-600">*</span></label>
                <select name="ind_address_proof_type" class="border p-2 rounded w-full">
                    <option value="">Select Individual Address Proof Type</option>
                    <option value="Gas Bill" @if(old('ind_address_proof_type', $onboarding->ind_address_proof_type ?? '') == 'Gas Bill') selected @endif>Gas Bill</option>
                    <option value="Electricity Bill" @if(old('ind_address_proof_type', $onboarding->ind_address_proof_type ?? '') == 'Electricity Bill') selected @endif>Electricity Bill</option>
                    <option value="Rent Agreement" @if(old('ind_address_proof_type', $onboarding->ind_address_proof_type ?? '') == 'Rent Agreement') selected @endif>Rent Agreement</option>
                    <option value="Address Proof" @if(old('ind_address_proof_type', $onboarding->ind_address_proof_type ?? '') == 'Address Proof') selected @endif>Address Proof</option>
                </select>
                @error('ind_address_proof_type')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Individual Address Proof <span class="text-red-600">*</span></label>
                <input type="file" name="ind_address_proof" class="border p-2 rounded w-full" />
                @if($onboarding->ind_address_proof)
                    <a href="{{ Storage::url($onboarding->ind_address_proof) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('ind_address_proof')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Individual Photo <span class="text-red-600">*</span></label>
                <input type="file" name="ind_photo" class="border p-2 rounded w-full" />
                @if($onboarding->ind_photo)
                    <a href="{{ Storage::url($onboarding->ind_photo) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('ind_photo')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Bank Documents --}}
        <h2 class="text-2xl font-bold mt-8 mb-4">Bank Documents</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <div>
                <label class="block font-semibold">Bank Account Proof Type <span class="text-red-600">*</span></label>
                <select name="bank_account_proof_type" class="border p-2 rounded w-full">
                    <option value="">Select Bank Account Proof Type</option>
                    <option value="Bank Statement" @if(old('bank_account_proof_type', $onboarding->bank_account_proof_type ?? '') == 'Bank Statement') selected @endif>Bank Statement</option>
                    <option value="Cancelled Cheque" @if(old('bank_account_proof_type', $onboarding->bank_account_proof_type ?? '') == 'Cancelled Cheque') selected @endif>Cancelled Cheque</option>
                </select>
                @error('bank_account_proof_type')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block font-semibold">Bank Account Proof <span class="text-red-600">*</span></label>
                <input type="file" name="bank_account_proof" class="border p-2 rounded w-full" />
                @if($onboarding->bank_account_proof)
                    <a href="{{ Storage::url($onboarding->bank_account_proof) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                @endif
                @error('bank_account_proof')<p class="text-red-500">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Navigation --}}
        <div class="mt-6 flex justify-between">
            <a href="{{ route('onboarding.step', 6) }}" class="bg-gray-300 px-4 py-2 rounded">Back</a>
            <button type="submit" class="bg-red-700 text-white px-4 py-2 rounded hover:bg-red-800">Finish</button>
        </div>

        <script>
document.addEventListener('DOMContentLoaded', function () {
    const filedSelect = document.getElementById('filed_itr_select');
    const fileContainer = document.getElementById('itr_file_container');
    const reasonContainer = document.getElementById('itr_reason_container');

    function toggleFields() {
        if (filedSelect.value === '1') {
            fileContainer.style.display = 'block';
            reasonContainer.style.display = 'none';
        } else if (filedSelect.value === '0') {
            fileContainer.style.display = 'none';
            reasonContainer.style.display = 'block';
        } else {
            fileContainer.style.display = 'none';
            reasonContainer.style.display = 'none';
        }
    }

    filedSelect.addEventListener('change', toggleFields);
    toggleFields(); // initial state
});
</script>

    </form>
</div>
@endsection
