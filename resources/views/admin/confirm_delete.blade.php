@extends('layouts.app')

@section('content')
<div style="max-width:400px; margin:auto; padding:20px;">
    <h2>Confirm Delete User</h2>
    <form action="{{ route('admin.confirmDeleteUser', $userId) }}" method="POST">
        @csrf
        <div style="margin-bottom:15px;">
            <label>Enter OTP (sent to superadmin WhatsApp)</label>
            <input type="text" name="otp" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-danger">Confirm Delete</button>
    </form>
</div>
@endsection
