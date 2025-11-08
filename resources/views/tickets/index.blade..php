@extends('layouts.nav')

@section('content')
<div class="max-w-5xl mx-auto bg-white p-6 rounded-2xl shadow">
    <h1 class="text-2xl font-bold text-indigo-700 mb-4">Tickets</h1>

    @if($tickets->count())
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Subject</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Created At</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tickets as $ticket)
                    <tr class="border-b">
                        <td class="p-3">{{ $ticket->id }}</td>
                        <td class="p-3">{{ $ticket->subject }}</td>
                        <td class="p-3">{{ ucfirst($ticket->status) }}</td>
                        <td class="p-3">{{ $ticket->created_at->format('d M Y, h:i A') }}</td>
                        <td class="p-3">
                            <a href="{{ route('tickets.show', $ticket->id) }}" class="text-blue-600">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $tickets->links() }}
        </div>
    @else
        <p class="text-gray-500">No tickets found.</p>
    @endif
</div>
@endsection
