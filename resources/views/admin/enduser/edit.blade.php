@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <h2 class="text-3xl font-extrabold text-gray-900 mb-8 border-b pb-3">Edit End User</h2>

    @if($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-400 text-red-700 p-4 rounded shadow">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.endusers.update', $enduser->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- Personal Info --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Personal Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $enduser->name) }}" required
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Iname -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Iname</label>
                    <input type="text" name="iname" value="{{ old('iname', $enduser->iname) }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $enduser->email) }}" required
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $enduser->phone) }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Designation -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Designation</label>
                    <input type="text" name="designation" value="{{ old('designation', $enduser->designation) }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Company Name -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Company Name</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $enduser->company_name) }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Domain Name -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Domain Name</label>
                    <input type="text" name="domain_name" value="{{ old('domain_name', $enduser->domain_name) }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>

        {{-- Account & Payment Info --}}
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Account & Payment Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Role -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Role</label>
                    <select name="role" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="enduser" {{ $enduser->role === 'enduser' ? 'selected' : '' }}>End User</option>
                        <option value="reseller" {{ $enduser->role === 'reseller' ? 'selected' : '' }}>Reseller</option>
                        <option value="superadmin" {{ $enduser->role === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Status</label>
                    <select name="status" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="active" {{ $enduser->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $enduser->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Parent ID -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Parent ID</label>
                    <input type="number" name="parent_id" value="{{ old('parent_id', $enduser->parent_id) }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Setup Cost -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Setup Cost</label>
                    <input type="number" step="0.01" name="setup_cost" value="{{ old('setup_cost', $enduser->setup_cost) }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Advance Payment -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Advance Payment</label>
                    <input type="number" step="0.01" name="advance_payment" value="{{ old('advance_payment', $enduser->advance_payment) }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Discount Type -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Discount Type</label>
                    <select name="discount_type" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="percent" {{ $enduser->discount_type === 'percent' ? 'selected' : '' }}>Percent</option>
                        <option value="flat" {{ $enduser->discount_type === 'flat' ? 'selected' : '' }}>Flat</option>
                    </select>
                </div>

                <!-- Discount Value -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Discount Value</label>
                    <input type="number" step="0.01" name="discount_value" value="{{ old('discount_value', $enduser->discount_value) }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Payable Amount -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Payable Amount</label>
                    <input type="number" step="0.01" name="payable_amount" value="{{ old('payable_amount', $enduser->payable_amount) }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Tenure -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Tenure</label>
                    <input type="text" name="tenure" value="{{ old('tenure', $enduser->tenure) }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Scheme ID -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Scheme ID</label>
                    <input type="number" name="scheme_id" value="{{ old('scheme_id', $enduser->scheme_id) }}"
                           class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Is Paid -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Is Paid</label>
                    <select name="is_paid" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="1" {{ $enduser->is_paid ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ !$enduser->is_paid ? 'selected' : '' }}>No</option>
                    </select>
                </div>

                <!-- Forwarded to Legal -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Forwarded to Legal</label>
                    <select name="forwarded_to_legal" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="1" {{ $enduser->forwarded_to_legal ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ !$enduser->forwarded_to_legal ? 'selected' : '' }}>No</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex justify-end space-x-4">
            <a href="{{ route('admin.dashboard') }}" class="px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-100">Cancel</a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-md shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Update User</button>
        </div>
    </form>
</div>
@endsection
