@extends('layouts.app', ['title' => 'Support Tickets'])

@section('content')
<div class="container">
    <h2 class="mb-4">Support Tickets</h2>

    <table class="table table-bordered bg-white shadow-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Created</th>
                <th>Reply</th>
            </tr>
        </thead>
        <tbody>
        @foreach($tickets as $ticket)
            <tr>
                <td>#{{ $ticket->id }}</td>
<td>
    {{ $ticket->user->name ?? 'N/A' }}<br>
    <small>{{ $ticket->user->email ?? '' }}</small>
</td>
                <td>{{ $ticket->subject }}</td>
                <td>{{ ucfirst($ticket->status) }}</td>
                <td>{{ $ticket->created_at->format('d M Y, h:i A') }}</td>
                <td>
    <a href="{{ route('admin.support.view', $ticket->id) }}" class="btn btn-sm btn-info mb-2">View</a>

    <form method="POST" action="{{ route('admin.support.reply', $ticket->id) }}">
        @csrf
        <textarea name="message" class="form-control mb-2" rows="2" placeholder="Type reply..."></textarea>
        <button type="submit" class="btn btn-sm btn-primary">Send Reply</button>
    </form>
</td>

            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $tickets->links() }}
</div>
@endsection
