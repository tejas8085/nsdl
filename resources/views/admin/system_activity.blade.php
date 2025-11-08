@extends('layouts.app')

@section('title', 'System Activity Logs')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">📋 System Activity Logs</h4>

    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-success" data-bs-toggle="collapse" data-bs-target="#trendAnalysis" aria-expanded="false">
            📊 View Trend Analysis
        </button>
    </div>

    <!-- Date Filter -->
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3">
            <label class="form-label">From Date</label>
            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">To Date</label>
            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <a href="{{ route('admin.legal.endusers') }}" class="btn btn-secondary w-100">Reset</a>
        </div>
    </form>

    <!-- Pagination dropdown at top -->
    <div class="d-flex justify-content-end align-items-center mb-2">
        <form method="GET" id="perPageForm">
            {{-- Keep filter parameters in query --}}
            <input type="hidden" name="from_date" value="{{ request('from_date') }}">
            <input type="hidden" name="to_date" value="{{ request('to_date') }}">
            
            <label for="per_page" class="me-2 mb-0 fw-bold">Rows per page:</label>
            <select name="per_page" id="per_page" class="form-select d-inline-block w-auto" onchange="document.getElementById('perPageForm').submit()">
                @foreach([10, 25, 50, 100] as $size)
                    <option value="{{ $size }}" {{ request('per_page', 15) == $size ? 'selected' : '' }}>
                        {{ $size }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Activity Table -->
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Document Type</th>
                    <th>Status</th>
                    <th>Verified By</th>
                    <th>Verified At</th>
                    <th>Created At</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                    <tr>
                        <td>{{ $doc->user_name }}</td>
                        <td>{{ $doc->document_type }}</td>
                        <td>{{ ucfirst($doc->status) }}</td>
                        <td>{{ $doc->verified_by_name ?? '-' }}</td>
                        <td>{{ $doc->verified_at ? \Carbon\Carbon::parse($doc->verified_at)->format('d M Y, h:i A') : '-' }}</td>
                        <td>{{ $doc->created_at ? \Carbon\Carbon::parse($doc->created_at)->format('d M Y, h:i A') : '-' }}</td>
                        <td>{{ $doc->remark ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Staff Approved/Rejected Totals -->
    <div class="mb-4">
        <h5>Total Approved/Rejected by Staff</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Staff Name</th>
                        <th>Total Approved</th>
                        <th>Total Rejected</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($staffTotals as $staff)
                        <tr>
                            <td>{{ $staff->staff_name }}</td>
                            <td>{{ $staff->total_approved }}</td>
                            <td>{{ $staff->total_rejected }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $documents->withQueryString()->links() }}
    </div>
</div>
@endsection
