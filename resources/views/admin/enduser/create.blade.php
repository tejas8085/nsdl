@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Create New Note</h4>

    <form action="{{ route('admin.enduser.notes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Date & Time</label>
            <input type="text" class="form-control" value="{{ now()->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}" readonly>
        </div>

        <div class="mb-3">
            <label>Select User</label>
            <select name="enduser_id" class="form-control" required>
                <option value="">Select User</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->mobile }}) - {{ ucfirst($user->role) }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Subject</label>
            <input type="text" name="subject" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Create Note</button>
    </form>
</div>
@endsection
