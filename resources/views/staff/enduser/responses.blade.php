@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">
    EndUser Onboarding Details: {{ $enduser->name }}
</h2>

<div class="mb-4 flex items-center gap-3">
    @php
        $hasApprovedDocs = $enduser->endUserOnboarding &&
            $enduser->endUserOnboarding->documents()
                ->where('status', 'approved')
                ->exists();
    @endphp

    @if ($hasApprovedDocs)
        <a href="{{ route('admin.enduser.downloadDocs', $enduser->id) }}"
           style="background:#16a34a; color:white; padding:8px 16px;
                  border-radius:8px; font-weight:600; text-decoration:none;
                  box-shadow:0 2px 4px rgba(0,0,0,0.1);">
            📄 Print Verified Docs
        </a>
    @else
        <button disabled
           style="background:#9ca3af; color:white; padding:8px 16px;
                  border-radius:8px; font-weight:600; opacity:0.6;
                  cursor:not-allowed;">
            📄 No Verified Docs
        </button>
    @endif
</div>

<div class="bg-white p-4 shadow rounded">
    <h3 class="font-bold mb-2">Uploaded Documents</h3>

    <table class="min-w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-4 py-2 border">Document</th>
                <th class="px-4 py-2 border">File</th>
                <th class="px-4 py-2 border">Status</th>
                <th class="px-4 py-2 border">Remarks</th>
                <th class="px-4 py-2 border">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($docs as $label => $file)
@php
    $docRecord = $latestDocuments->get($label);
    $status = $docRecord->status ?? 'Pending';
    switch(strtolower($status)) {
        case 'approved':
            $statusColor = 'bg-green-100 text-green-800';
            break;
        case 'rejected':
            $statusColor = 'bg-red-100 text-red-800';
            break;
        default:
            $statusColor = 'bg-yellow-100 text-yellow-800';
    }
@endphp

                <tr>
                    <td class="border px-4 py-2">{{ $label }}</td>
                    <td class="border px-4 py-2">
                        @if($file)
                            <a href="{{ Storage::url($file) }}" target="_blank" class="text-blue-600 hover:underline">View</a>
                        @else
                            <span class="text-gray-500">Not Uploaded</span>
                        @endif
                    </td>
                    <td class="border px-4 py-2">
                        <span class="px-2 py-1 rounded {{ $statusColor }}">{{ $status }}</span>
                    </td>
                    <td class="border px-4 py-2">
                        {{ $docRecord->remark ?? '-' }}
                    </td>
                    <td class="border px-4 py-2">
                        @if($file)
                            <form action="{{ route('admin.documents.verify', ['enduser' => $enduser->id, 'doc' => $label]) }}" method="POST" class="flex space-x-2">
                                @csrf
                                <input type="text" name="remark" placeholder="Remark (optional)" class="border rounded px-2 py-1 text-sm">
                                <button type="submit" name="action" value="approved"
                                    style="background-color:#16a34a; color:white; padding:4px 12px; border-radius:6px; border:none; cursor:pointer;">
                                    Approve
                                </button>
                                <button type="submit" name="action" value="rejected" class="bg-red-600 text-white px-3 py-1 rounded">
                                    Reject
                                </button>
                            </form>
                        @else
                            <span class="text-gray-400">No Action</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
