@extends('layouts.nav')

@section('content')
<div class="max-w-lg mx-auto mt-16 bg-white p-8 rounded-2xl shadow-lg text-center">
    <h1 class="text-2xl font-bold text-indigo-700 mb-4">Complete Your Payment</h1>
    <p class="text-gray-600 mb-6">Please complete your payment to access your dashboard.</p>

    <form action="{{ route('payment.success') }}" method="POST">
        @csrf
        <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
            Pay Now (₹499)
        </button>
    </form>
</div>
@endsection
