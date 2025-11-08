@php
    use Illuminate\Support\Facades\Storage;
    use Carbon\Carbon;

    $currentUser = auth()->user();

    // Decode permissions safely
    $permissionsRaw = $currentUser->permissions ?? [];
    if (!is_array($permissionsRaw)) {
        $permissions = json_decode($permissionsRaw, true) ?? [];
    } else {
        $permissions = $permissionsRaw;
    }

    $canViewDocs   = $permissions['view_docs']   ?? false;
    $canVerifyDocs = $permissions['verify_docs'] ?? false;

    $hasApprovedDocs = $enduser->endUserOnboarding &&
        $enduser->endUserOnboarding->documents()
            ->where('status', 'approved')
            ->exists();
@endphp

@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-4">
        EndUser Onboarding Details: {{ $enduser->name }}
    </h2>

    <div class="mb-4 flex items-center gap-3">
        @if ($hasApprovedDocs && $canViewDocs)
            <a href="{{ route('admin.enduser.downloadDocs', $enduser->id) }}"
               style="background:#16a34a; color:white; padding:8px 16px; border-radius:8px; font-weight:600; text-decoration:none; box-shadow:0 2px 4px rgba(0,0,0,0.1);">
                📄 Print Verified Docs
            </a>
        @else
            <button disabled
               style="background:#9ca3af; color:white; padding:8px 16px; border-radius:8px; font-weight:600; opacity:0.6; cursor:not-allowed;">
                📄 No Access
            </button>
        @endif
    </div>

    <div class="bg-white p-4 shadow rounded">
        <h3 class="font-bold mb-2">Uploaded Documents</h3>

        <table class="min-w-full border text-sm">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2 border">Document</th>
                    <th class="px-4 py-2 border">File</th>
                    <th class="px-4 py-2 border">Status</th>
                    <th class="px-4 py-2 border">Remarks</th>
                    <th class="px-4 py-2 border w-96">Verified By</th>
                    <th class="px-4 py-2 border">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($docs as $label => $file)
                @php
                    $docRecord  = $latestDocuments->get($label);
                    $status     = $docRecord->status ?? 'Pending';

                    switch(strtolower($status)) {
                        case 'approved': $statusColor = 'bg-green-100 text-green-800'; break;
                        case 'rejected': $statusColor = 'bg-red-100 text-red-800'; break;
                        default: $statusColor = 'bg-yellow-100 text-yellow-800';
                    }

                    $filePath  = $docRecord->file_path ?? $file;
                    $url = null;
                    $version = time();
                    if ($filePath) {
                        $url = Storage::url($filePath); // ✅ clean URL (no "public/")
                        if (Storage::exists($filePath)) {
                            $version = Storage::lastModified($filePath);
                        }
                    }

                    // Verifier name + timestamp in IST
                    if ($docRecord && $docRecord->verified_by) {
                        $verifier = \App\Models\User::find($docRecord->verified_by);
                        $verifiedBy = '-';
                        
                        if ($verifier) {
                            $verifiedAt = $docRecord->verified_at 
                                ? Carbon::parse($docRecord->verified_at)
                                    ->timezone('Asia/Kolkata')
                                    ->format('d M Y H:i') 
                                : '';
                            
                            $verifiedBy = $verifier->name . ($verifiedAt ? " ({$verifiedAt})" : '');
                        }
                    } else {
                        $verifiedBy = '-';
                    }

                    // Count total uploads of this doc type
                    $uploadCount = $enduser->endUserOnboarding
                        ? \App\Models\EndUserOnboardingDocument::where('end_user_onboarding_id', $enduser->endUserOnboarding->id)
                            ->where('document_type', $label)
                            ->count()
                        : 0;
                @endphp

                <tr>
                    <td class="border px-4 py-2">
                        {{ $label }}
                        @if(($docRecord->reupload_count ?? 0) > 0)
                            <span class="ml-2 text-orange-600 font-semibold">
                                (Reuploaded x{{ $docRecord->reupload_count }})
                            </span>
                        @endif
                    </td>

                    <td class="border px-4 py-2">
    @if($filePath && $canViewDocs)
        @php
            // Remove leading "public/" if exists
            $cleanPath = Str::startsWith($filePath, 'public/')
                ? Str::after($filePath, 'public/')
                : $filePath;
        @endphp

        <a href="{{ asset('storage/' . $cleanPath) }}?v={{ $version }}" target="_blank"
           class="text-blue-600 hover:underline">View</a>
    @elseif($filePath)
        <span class="text-gray-400">No Access</span>
    @else
        <span class="text-gray-500">Not Uploaded</span>
    @endif
</td>


                    <td class="border px-4 py-2">
                        <span class="px-2 py-1 rounded {{ $statusColor }}">{{ $status }}</span>
                    </td>

                    <td class="border px-4 py-2">{{ $docRecord->remark ?? '-' }}</td>

                    <td class="border px-4 py-2 w-96 break-words">{{ $verifiedBy }}</td>

                    <td class="border px-4 py-2">
                        @if($url)
                            @if($canVerifyDocs)
                                <form action="{{ route('admin.documents.verify', ['enduser' => $enduser->id, 'doc' => $label]) }}"
                                      method="POST" class="flex space-x-2">
                                    @csrf
                                    <input type="text" name="remark" placeholder="Remark (optional)"
                                           class="border rounded px-2 py-1 text-sm">

                                    <button type="submit" name="action" value="approved"
                                            style="background-color:#16a34a; color:white; padding:4px 12px; border-radius:6px; border:none; cursor:pointer;">
                                        Approve
                                    </button>

                                    <button type="submit" name="action" value="rejected"
                                            class="bg-red-600 text-white px-3 py-1 rounded">
                                        Reject
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400">No Permission</span>
                            @endif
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
