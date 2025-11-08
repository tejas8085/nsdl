@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Add New Permission</h3>

    <form action="{{ route('admin.permissions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Permission Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="slug" class="form-label">Slug (unique)</label>
            <input type="text" name="slug" class="form-control" required>
        </div>


          <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <input type="text" name="type" class="form-control" required>
        </div>

        

        <button type="submit" class="btn btn-success">Create Permission</button>
    </form>
</div>
@endsection
