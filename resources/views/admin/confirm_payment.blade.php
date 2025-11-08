@extends('layouts.app')

@section('content')
<div style="max-width:400px; margin:50px auto; padding:20px; border:1px solid #cbd5e1; border-radius:8px; background:#fff;">
    <h2 style="margin-bottom:16px; font-size:18px; font-weight:600;">Confirm Payment Status</h2>

    <p><strong>Enduser:</strong> {{ $enduser->name }}</p>
    <p><strong>Current Payment Status:</strong> <span style="color:{{ $enduser->is_paid ? '#16a34a' : '#dc2626' }}">{{ $currentStatus }}</span></p>
    <p><strong>Action:</strong> {{ $newStatus }}</p>

    <form method="POST" action="{{ route('admin.confirmPayment', $userId) }}">
        @csrf
        <div style="margin-bottom:16px;">
            <label for="otp">Enter OTP sent to Superadmin WhatsApp:</label>
            <input type="text" name="otp" id="otp" required style="width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px;">
        </div>
        <div style="display:flex; justify-content:flex-end; gap:10px;">
            <a href="{{ route('admin.dashboard') }}" style="padding:8px 14px; background:#e2e8f0; border-radius:6px; text-decoration:none; color:#0f172a;">Cancel</a>
            <button type="submit" style="padding:8px 14px; background:#16a34a; color:#fff; border:none; border-radius:6px;">Confirm</button>
        </div>
    </form>
</div>
@endsection
