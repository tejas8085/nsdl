@extends('layouts.nav')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-2xl shadow">
    <h1 class="text-2xl font-bold text-indigo-700 mb-4">Ticket #{{ $ticket->id }}</h1>
    <p class="text-lg font-semibold">{{ $ticket->subject }}</p>
    <p class="text-gray-600 mt-2">Status: {{ ucfirst($ticket->status) }}</p>
    <p class="text-gray-500 mt-2">Created at: {{ $ticket->created_at->format('d M Y, h:i A') }}</p>
</div>
@endsection
