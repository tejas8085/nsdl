@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h4>Create New Alert</h4>
    <form method="POST" action="{{ route('admin.alerts.store') }}">
        @csrf

        {{-- Title --}}
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        {{-- Target Roles --}}
        <div class="mb-3">
            <label class="form-label">Target Roles</label>
            <select name="target_roles[]" class="form-select" multiple required>
                <option value="enduser">End User</option>
                <option value="reseller">Reseller</option>
                <option value="staff">Staff</option>
                <option value="support">Support</option>
                <option value="legal">Legal</option>
                <option value="account">Account</option>



            </select>
            <small class="text-muted">Hold CTRL / CMD to select multiple</small>
        </div>

        {{-- Type --}}
        <div class="mb-3">
            <label class="form-label">Type</label>
            <select name="type[]" class="form-select" multiple required>
                <option value="web">Web</option>
                <option value="whatsapp">WhatsApp</option>
                <option value="email">Email</option>
            </select>
            <small class="text-muted">Hold CTRL / CMD to select multiple</small>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label class="form-label">Description (optional)</label>
            <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        {{-- Schedule --}}
        <div class="mb-3">
            <label class="form-label">Start Time</label>
            <input type="datetime-local" name="start_time" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">End Time</label>
            <input type="datetime-local" name="end_time" class="form-control">
        </div>

        {{-- Status --}}
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        {{-- Buttons --}}
        <button type="submit" class="btn btn-success">Publish</button>
        <a href="{{ route('admin.alerts.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
