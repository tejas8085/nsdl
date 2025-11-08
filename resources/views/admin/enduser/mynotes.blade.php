@extends('layouts.app')

@section('content')
<div class="container">
    <h4>My Notes</h4>
    <a href="{{ route('admin.enduser.notes.create') }}" class="btn btn-primary mb-3">Create Note</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>User</th>
                <th>Subject</th>
                <th>Description</th>
                <th>Created By</th> <!-- New column -->
            </tr>
        </thead>
        <tbody>
            @foreach($notes as $note)
                <tr>
                    <td>{{ $note->created_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}</td>
                    <td>{{ $note->enduser->name ?? '-' }} ({{ $note->enduser->phone ?? '-' }})</td>
                    <td>{{ $note->subject }}</td>
                    <td>{{ $note->description }}</td>
                    <td>{{ $note->creator->name ?? '-' }}</td> <!-- Display creator -->
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
