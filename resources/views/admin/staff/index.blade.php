@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Staff</h1>
    <div class="dashboard-header" style="display: flex; justify-content: flex-end; margin-bottom: 1rem;">
        @if(auth()->user()->role === 'superadmin')
            <a href="{{ route('admin.register') }}" class="btn-primary-custom" tabindex="0" style="white-space: nowrap;">
                + Add New User
            </a>
        @endif
    </div>

    @forelse($staffByRole as $role => $members)
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">{{ ucfirst($role) }} Staff</h5>
            </div>
            <div class="card-body">
                @if($members->isEmpty())
                    <p class="text-muted">No {{ $role }} staff found.</p>
                @else
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Designation</th>
                                <th>Joined</th>
                                <th>Assigned End Users</th>
                                @if(auth()->user()->role === 'superadmin')
                                    <th>Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($members as $index => $member)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->email }}</td>
                                <td>{{ ucfirst($member->role) }}</td>
                                <td>{{ $member->designation ?? '—' }}</td>
                                <td>{{ $member->created_at->format('d M Y') }}</td>

                                <td>
                                    @if($member->assignedEndUsers->count() > 0)
                                        <button type="button" class="btn btn-sm btn-info"
                                                data-bs-toggle="modal"
                                                data-bs-target="#endUsersModal{{ $member->id }}">
                                            View ({{ $member->assignedEndUsers->count() }})
                                        </button>

                                        <!-- Assigned End Users Modal -->
                                        <div class="modal fade" id="endUsersModal{{ $member->id }}" tabindex="-1" aria-labelledby="endUsersModalLabel{{ $member->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="endUsersModalLabel{{ $member->id }}">
                                                            Assigned End Users - {{ $member->name }}
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <table class="table table-bordered mb-0">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Name</th>
                                                                    <th>Email</th>
                                                                    <th>Phone</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($member->assignedEndUsers as $euIndex => $eu)
                                                                    <tr>
                                                                        <td>{{ $euIndex + 1 }}</td>
                                                                        <td>{{ $eu->name }}</td>
                                                                        <td>{{ $eu->email }}</td>
                                                                        <td>{{ $eu->phone }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">No end users assigned</span>
                                    @endif
                                </td>

                                @if(auth()->user()->role === 'superadmin')
                                <td>
                                    <div class="d-flex gap-2" style="overflow-x:auto; white-space: nowrap;">
                                        <!-- Edit button -->
                                        <button type="button" class="btn btn-sm btn-warning d-flex align-items-center gap-1"
                                                data-bs-toggle="modal" data-bs-target="#editUserModal{{ $member->id }}">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>

                                        <!-- Permissions button -->
                                        <a href="{{ route('admin.staff.permissions', $member->id) }}" 
                                           class="btn btn-sm btn-primary d-flex align-items-center gap-1">
                                            <i class="bi bi-shield-lock"></i> Permissions
                                        </a>

                                        <!-- Delete button -->
                                        <form action="{{ route('admin.staff.delete', $member->id) }}" method="POST"
                                              onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger d-flex align-items-center gap-1">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                @endif
                            </tr>

                            <!-- Edit User Modal -->
                            <div class="modal fade" id="editUserModal{{ $member->id }}" tabindex="-1" 
                                 aria-labelledby="editUserModalLabel{{ $member->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form method="POST" action="{{ route('admin.staff.update', $member->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editUserModalLabel{{ $member->id }}">Edit Staff Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label>Name</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $member->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Email</label>
                                                    <input type="email" name="email" class="form-control" value="{{ $member->email }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label>Mobile</label>
                                                    <input type="text" name="phone" class="form-control" 
                                                           value="{{ $member->phone }}" placeholder="Enter Mobile Number">
                                                </div>
                                                <div class="mb-3">
                                                    <label>Designation</label>
                                                    <input type="text" name="designation" class="form-control" value="{{ $member->designation ?? '' }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label>Password (leave blank if unchanged)</label>
                                                    <input type="password" name="password" class="form-control" placeholder="New password">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    @empty
        <p class="text-muted">No staff found.</p>
    @endforelse
</div>
@endsection
