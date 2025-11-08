@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-2xl font-bold mb-4">User Details: TPIPAY-{{ str_pad($user->id,5,'0',STR_PAD_LEFT) }}</h2>

    <div class="card mb-4">
        <div class="card-body">
            <h4>User Info</h4>
            <table class="table table-sm">
                <tr><th>Name</th><td>{{ $user->name }}</td></tr>
                <tr><th>Email</th><td>{{ $user->email }}</td></tr>
                <tr><th>Phone</th><td>{{ $user->phone }}</td></tr>
                <tr><th>Company</th><td>{{ $user->company_name }}</td></tr>
                <tr><th>Role</th><td>{{ $user->role }}</td></tr>
                <tr><th>Status</th><td>{{ $user->status }}</td></tr>
                <tr><th>Forwarded to Legal</th><td>{{ $user->forwarded_to_legal ? 'Yes' : 'No' }}</td></tr>
                <tr><th>Created</th><td>{{ $user->created_at->format('d M Y h:i A') }}</td></tr>
            </table>
        </div>
    </div>

    @if($onboarding)
    <div class="card mb-4">
        <div class="card-body">
            <h4>Onboarding Info</h4>
            <table class="table table-sm">
                <tr><th>Business Legal Name</th><td>{{ $onboarding->business_legal_name }}</td></tr>
                <tr><th>Brand Name</th><td>{{ $onboarding->brand_name }}</td></tr>
                <tr><th>Store Name</th><td>{{ $onboarding->store_name }}</td></tr>
                <tr><th>Address</th><td>{{ $onboarding->address }}, {{ $onboarding->city }}, {{ $onboarding->state }} - {{ $onboarding->pincode }}</td></tr>
                <tr><th>PAN</th><td>{{ $onboarding->PAN }}</td></tr>
                <tr><th>GSTIN</th><td>{{ $onboarding->GSTIN }}</td></tr>
                {{-- …add as many fields as you want from your end_user_onboardings table --}}
            </table>
        </div>
    </div>
    @endif

    @if($documents->count())
    <div class="card">
        <div class="card-body">
            <h4>KYC Documents</h4>
            <table class="table table-sm">
                <thead><tr><th>Document</th><th>Status</th><th>Download</th></tr></thead>
                <tbody>
                @foreach($documents as $doc)
                    <tr>
                        <td>{{ $doc->document_type }}</td>
                        <td>{{ $doc->status }}</td>
                        <td><a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank">View</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.legal.users.decision', $user->id) }}" id="legalDecisionForm">
    @csrf

    <div class="card mt-4">
        <div class="card-body">
            <h4>Take Action</h4>

            <div class="mb-3">
                <label for="action" class="form-label">Action</label>
                <select name="action" id="action" class="form-select" required>
                    <option value="">-- Select --</option>
                    <option value="forward">Forward to eSign</option>
                    <option value="reject">Reject</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="remark" class="form-label">Remark</label>
                <textarea name="remark" id="remark" class="form-control" rows="3" placeholder="Optional, but required if rejecting"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
</form>

<script>
document.getElementById('legalDecisionForm').addEventListener('submit', function (e) {
    const action = document.getElementById('action').value;
    const remark = document.getElementById('remark').value.trim();
    if (action === 'reject' && remark === '') {
        e.preventDefault();
        alert('Remark is required when rejecting.');
    }
});
</script>

</div>
@endsection
