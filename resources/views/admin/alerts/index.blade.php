@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Alerts / News</h4>
        <!-- Trigger Create Modal -->
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAlertModal">
            <i class="bi bi-plus-circle"></i> New Alert
        </button>
    </div>

    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>Title</th>
                <th>Target</th>
                <th>Type</th>
                <th>Status</th>
                <th>Start</th>
                <th>End</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($alerts as $alert)
            <tr id="alert-row-{{ $alert->id }}">
                <td>{{ $alert->title }}</td>
                <td>{{ implode(', ', $alert->target_roles) }}</td>
                <td>{{ implode(', ', $alert->type ?? []) }}</td>
                <td>
                    <span id="status-badge-{{ $alert->id }}" class="badge bg-{{ $alert->status === 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($alert->status) }}
                    </span>
                </td>
                <td>{{ $alert->start_time?->format('d M Y H:i') ?? '-' }}</td>
                <td>{{ $alert->end_time?->format('d M Y H:i') ?? '-' }}</td>
                <td>{{ $alert->created_at->format('d M Y') }}</td>
                <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $alert->id }}">Edit</button>
                    <form action="{{ route('admin.alerts.destroy', $alert) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this alert?')">Delete</button>
                    </form>
                    <!--<button class="btn btn-sm {{ $alert->status === 'active' ? 'btn-secondary' : 'btn-success' }} toggle-status-btn" data-id="{{ $alert->id }}">-->
                    <!--    {{ $alert->status === 'active' ? 'Deactivate' : 'Activate' }}-->
                    <!--</button>-->
                </td>
            </tr>

            <!-- Edit Modal -->
            <div class="modal fade" id="editModal{{ $alert->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('admin.alerts.update', $alert) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Alert</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" value="{{ $alert->title }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control">{{ $alert->description }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Target Roles</label>
                                    <select name="target_roles[]" class="form-select" multiple required>
                                        @php $roles = ['enduser', 'reseller', 'staff', 'support','legal', 'account']; @endphp
                                        @foreach($roles as $role)
                                            <option value="{{ $role }}" @if(in_array($role, $alert->target_roles)) selected @endif>{{ ucfirst($role) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Type</label>
                                    <select name="type[]" class="form-select" multiple required>
                                        @php $types = ['web', 'whatsapp', 'email']; @endphp
                                        @foreach($types as $type)
                                            <option value="{{ $type }}" @if(in_array($type, $alert->type ?? [])) selected @endif>{{ ucfirst($type) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Start Time</label>
                                    <input type="datetime-local" name="start_time" class="form-control" value="{{ $alert->start_time?->format('Y-m-d\TH:i') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">End Time</label>
                                    <input type="datetime-local" name="end_time" class="form-control" value="{{ $alert->end_time?->format('Y-m-d\TH:i') }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select" required>
                                        <option value="active" {{ $alert->status === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $alert->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @empty
            <tr>
                <td colspan="8" class="text-center">No alerts found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createAlertModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.alerts.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Alert</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Target Roles</label>
                        <select name="target_roles[]" class="form-select" multiple required>
                            <option value="enduser">Enduser</option>
                            <option value="reseller">Reseller</option>
                            <option value="staff">Staff</option>
                           <option value="support">Support</option>
                             <option value="legal">Legal</option>
                           <option value="account">Account</option>

                        </select>
                                    <small class="text-muted">Hold CTRL / CMD to select multiple</small>

                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select name="type[]" class="form-select" multiple required>
                            <option value="web">Web</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="email">Email</option>
                        </select>
                                    <small class="text-muted">Hold CTRL / CMD to select multiple</small>

                    </div>
                    <div class="mb-3">
                        <label class="form-label">Start Time</label>
                        <input type="datetime-local" name="start_time" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">End Time</label>
                        <input type="datetime-local" name="end_time" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Alert</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.toggle-status-btn').forEach(function(btn){
    btn.addEventListener('click', function () {
        const alertId = this.dataset.id;
        const button = this;

        fetch(`/admin/alerts/${alertId}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
        })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                const badge = document.getElementById(`status-badge-${alertId}`);
                badge.textContent = data.new_status.charAt(0).toUpperCase() + data.new_status.slice(1);
                badge.className = `badge bg-${data.new_status === 'active' ? 'success' : 'secondary'}`;
                button.textContent = data.new_status === 'active' ? 'Deactivate' : 'Activate';
                button.className = `btn btn-sm ${data.new_status === 'active' ? 'btn-secondary' : 'btn-success'} toggle-status-btn`;
            }
        })
        .catch(err => console.error(err));
    });
});
</script>
@endpush
