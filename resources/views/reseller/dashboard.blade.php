@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Reseller Dashboard</h2>
<div class="overflow-x-auto">
    <table class="min-w-full bg-white border">
        <thead class="bg-gray-200">
            <tr>
                <th class="py-2 px-4 border">Enduser</th>
                <th class="py-2 px-4 border">Status</th>
                <th class="py-2 px-4 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($endusers as $enduser)
            <tr>
                <td class="border px-4 py-2">{{ $enduser->name }} ({{ $enduser->email }})</td>
                <td class="border px-4 py-2">{{ $enduser->endUserOnboarding->status ?? 'pending' }}</td>
                <td class="border px-4 py-2 space-x-2">
                    <a href="{{ route('reseller.approve', $enduser->endUserOnboarding->id) }}" class="text-green-600 hover:underline">Approve</a>
                    <a href="{{ route('reseller.reject', $enduser->endUserOnboarding->id) }}" class="text-red-600 hover:underline">Reject</a>
                    <a href="{{ route('reseller.request-docs', $enduser->endUserOnboarding->id) }}" class="text-blue-600 hover:underline">Request Docs</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
