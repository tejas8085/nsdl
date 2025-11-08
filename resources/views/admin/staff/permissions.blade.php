@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Set Permissions for {{ $staff->name }}</h1>

    <form action="{{ route('admin.staff.permissions.update', $staff->id) }}" method="POST">
        @csrf

        <div class="form-check mb-3">
            <input type="checkbox" name="view_docs" id="view_docs" class="form-check-input"
                {{ $permissions['view_docs'] ?? false ? 'checked' : '' }}>
            <label for="view_docs" class="form-check-label">Can View Docs</label>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="verify_docs" id="verify_docs" class="form-check-input"
                {{ $permissions['verify_docs'] ?? false ? 'checked' : '' }}>
            <label for="verify_docs" class="form-check-label">Can Verify Docs</label>
        </div>

        <button type="submit" class="btn btn-primary">Save Permissions</button>
        <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
