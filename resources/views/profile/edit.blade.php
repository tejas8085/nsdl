@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white shadow-lg rounded-xl p-8 transition-transform transform hover:scale-105 duration-300">
    <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Profile Settings</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 mb-6 rounded-lg border-l-4 border-green-500 shadow-sm animate-fade-in">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-4 mb-6 rounded-lg border-l-4 border-red-500 shadow-sm animate-fade-in">
            {{ session('error') }}
        </div>
    @endif

    {{-- Request OTP Form --}}
    <form method="POST" action="{{ route('profile.requestOtp') }}" class="space-y-6">
        @csrf

        {{-- Name --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                required>
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300"
                required>
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- Phone --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Mobile</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
            @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- Password --}}
        <div>
            <label class="block text-gray-700 font-medium mb-2">Password <span class="text-gray-400 text-sm">(leave blank to keep current)</span></label>
            <input type="password" name="password"
                class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit"
            class="w-full bg-indigo-600 text-white font-semibold py-3 rounded-lg shadow hover:bg-indigo-700 transition transform hover:scale-105 duration-300">
            Request OTP
        </button>
    </form>

    @if(session('otp_required'))
        {{-- Confirm OTP Form --}}
        <div class="mt-8 bg-indigo-50 p-6 rounded-xl shadow-inner animate-fade-in">
            <h3 class="text-xl font-semibold text-gray-700 mb-4 text-center">Confirm OTP</h3>
            <form method="POST" action="{{ route('profile.confirmOtp') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Enter OTP sent to your WhatsApp / Email</label>
                    <input type="text" name="otp" required
                        class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-300">
                </div>
                <button type="submit"
                    class="w-full bg-green-600 text-white font-semibold py-3 rounded-lg shadow hover:bg-green-700 transition transform hover:scale-105 duration-300">
                    Confirm & Update
                </button>
            </form>
        </div>
    @endif
</div>

{{-- Optional Tailwind animations --}}
@push('scripts')
<style>
    @keyframes fade-in {
        0% { opacity: 0; transform: translateY(-10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.5s ease forwards;
    }
</style>
@endpush

@endsection
