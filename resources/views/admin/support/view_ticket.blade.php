@extends('layouts.app', ['title' => 'Ticket Details'])

@section('content')
<div class="container">
    <h2>Ticket #{{ $ticket->id }}</h2>
    <div class="card p-4 mb-3">
        <h5>User Details</h5>
<p><strong>Name:</strong> {{ $ticket->user->name ?? 'N/A' }}</p>
<p><strong>Email:</strong> {{ $ticket->user->email ?? 'N/A' }}</p>
<p><strong>Phone:</strong> {{ $ticket->user->phone ?? 'N/A' }}</p>

    </div>

    <div class="card p-4 mb-3">
        <h5>Ticket Info</h5>
        <p><strong>Subject:</strong> {{ $ticket->subject }}</p>
        <p><strong>Message:</strong><br>{{ $ticket->message }}</p>
        <p><strong>Status:</strong> {{ ucfirst($ticket->status) }}</p>
        @if($ticket->admin_reply)
            <p><strong>Admin Reply:</strong><br>{{ $ticket->admin_reply }}</p>
        @endif
    </div>

    <a href="{{ route('admin.support.tickets') }}" class="btn btn-secondary">Back to Tickets</a>
</div>
@endsection
