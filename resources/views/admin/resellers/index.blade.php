@extends('layouts.app')
@section('content')
<div class="container">
    <h1 class="mb-4">Resellers</h1>
    <div class="dashboard-header" style="display: flex; justify-content: flex-end; margin-bottom: 1rem;">
        <a href="{{ route('admin.register') }}" class="btn-primary-custom" tabindex="0" style="white-space: nowrap;">
            + Add New User
        </a>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
            @if($resellers->isEmpty())
                <p class="text-muted">No resellers found.</p>
            @else
                <table class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Logo</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th>Joined</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($resellers as $index => $reseller)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if($reseller->logo)
                                        <img src="{{ asset('storage/'.$reseller->logo) }}" 
                                             alt="Logo" style="width:40px;height:40px;object-fit:cover;border-radius:5px;">
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $reseller->name }}</td>
                                <td>{{ $reseller->email }}</td>
                                <td>{{ $reseller->company_name ?? '-' }}</td>
                                <td>{{ $reseller->created_at->format('d M Y') }}</td>
                                <td class="d-flex gap-2">
                                    <a href="{{ route('admin.resellers.edit', $reseller->id) }}" 
                                       class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.resellers.delete', $reseller->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this reseller?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
