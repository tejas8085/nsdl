@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">API Manager</h2>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addApiModal">Add API</button>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Code</th>
            <th>Display Name</th>
            <th>URL</th>
            <th>Token</th>
            <th>Password</th>
            <th>Optional 1</th>
            <th>Optional 2</th>
            <th>Optional 3</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($apis as $api)
        <tr>
            <td>{{ $api->name }}</td>
            <td>{{ $api->code }}</td>
            <td>{{ $api->display_name }}</td>
            <td>{{ $api->url }}</td>
            <td>{{ $api->token }}</td>
            <td>{{ $api->password }}</td>
            <td>{{ $api->optional_1 }}</td>
            <td>{{ $api->optional_2 }}</td>
            <td>{{ $api->optional_3 }}</td>
            <td>
                <!-- Edit Button -->
                <button class="btn btn-sm btn-warning mb-1" data-bs-toggle="modal" data-bs-target="#editApiModal{{ $api->id }}">Edit</button>

                <!-- Delete Button -->
                <form action="{{ route('admin.setup.api-manager.destroy', $api->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this API?')">Delete</button>
                </form>
            </td>
        </tr>

        <!-- Edit API Modal for this row -->
        <div class="modal fade" id="editApiModal{{ $api->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <form method="POST" action="{{ route('admin.setup.api-manager.update', $api->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit API</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="name" class="form-control mb-2" value="{{ $api->name }}" placeholder="API Name" required>
                        <input type="text" name="code" class="form-control mb-2" value="{{ $api->code }}" placeholder="API Code" required>
                        <input type="text" name="display_name" class="form-control mb-2" value="{{ $api->display_name }}" placeholder="Display Name" required>
                        <input type="text" name="url" class="form-control mb-2" value="{{ $api->url }}" placeholder="URL" required>
                        <input type="text" name="token" class="form-control mb-2" value="{{ $api->token }}" placeholder="Token" required>
                        <input type="text" name="password" class="form-control mb-2" value="{{ $api->password }}" placeholder="Password (Optional)">
                        <input type="text" name="optional_1" class="form-control mb-2" value="{{ $api->optional_1 }}" placeholder="Optional 1">
                        <input type="text" name="optional_2" class="form-control mb-2" value="{{ $api->optional_2 }}" placeholder="Optional 2">
                        <input type="text" name="optional_3" class="form-control mb-2" value="{{ $api->optional_3 }}" placeholder="Optional 3">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update API</button>
                    </div>
                </div>
            </form>
          </div>
        </div>
        @endforeach
    </tbody>
</table>

<!-- Add API Modal -->
<div class="modal fade" id="addApiModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('admin.setup.api-manager.store') }}">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add API</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" name="name" class="form-control mb-2" placeholder="API Name" required>
                <input type="text" name="code" class="form-control mb-2" placeholder="API Code" required>
                <input type="text" name="display_name" class="form-control mb-2" placeholder="Display Name" required>
                <input type="text" name="url" class="form-control mb-2" placeholder="URL" required>
                <input type="text" name="token" class="form-control mb-2" placeholder="Token" required>
                <input type="text" name="password" class="form-control mb-2" placeholder="Password (Optional)">
                <input type="text" name="optional_1" class="form-control mb-2" placeholder="Optional 1">
                <input type="text" name="optional_2" class="form-control mb-2" placeholder="Optional 2">
                <input type="text" name="optional_3" class="form-control mb-2" placeholder="Optional 3">
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Add API</button>
            </div>
        </div>
    </form>
  </div>
</div>
@endsection
