@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Reseller</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.resellers.update', $reseller->id) }}" 
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" 
                           class="form-control" value="{{ old('name', $reseller->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" 
                           class="form-control" value="{{ old('email', $reseller->email) }}" required>
                </div>

                <div class="mb-3">
                    <label for="company_name" class="form-label">Company Name</label>
                    <input type="text" name="company_name" id="company_name" 
                           class="form-control" 
                           value="{{ old('company_name', $reseller->company_name) }}">
                </div>

                <div class="mb-3">
                    <label for="logo" class="form-label">Company Logo</label>
                    @if($reseller->logo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$reseller->logo) }}" 
                                 alt="Logo" style="width:80px;height:80px;object-fit:cover;border-radius:6px;">
                        </div>
                    @endif
                    <input type="file" name="logo" id="logo" class="form-control">
                    <small class="text-muted">Upload PNG/JPG up to 2MB.</small>
                </div>

                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="{{ route('admin.resellers.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
