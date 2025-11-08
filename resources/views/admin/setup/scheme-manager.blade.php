@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Scheme Manager</h2>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addSchemeModal">Add Scheme</button>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($schemes as $scheme)
        <tr>
            <td>{{ $scheme->name }}</td>
            <td>{{ $scheme->category }}</td>
            <td>
    <button class="btn btn-sm btn-warning mb-1" data-bs-toggle="modal" data-bs-target="#editSchemeModal{{ $scheme->id }}">Edit</button>

    <a href="{{ route('admin.setup.scheme.commissions',$scheme->id) }}" class="btn btn-sm btn-info mb-1">View Commissions</a>

    <button class="btn btn-sm btn-success mb-1" data-bs-toggle="modal" data-bs-target="#addCommissionModal{{ $scheme->id }}">Set Commission</button>

    <form action="{{ route('admin.setup.scheme-manager.destroy', $scheme->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this Scheme?')">Delete</button>
    </form>
</td>

        </tr>

        <!-- Edit Scheme Modal for this row -->
        <div class="modal fade" id="editSchemeModal{{ $scheme->id }}" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <form method="POST" action="{{ route('admin.setup.scheme-manager.update', $scheme->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Scheme</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="name" class="form-control mb-2" value="{{ $scheme->name }}" placeholder="Scheme Name" required>
                        <input type="text" name="category" class="form-control mb-2" value="{{ $scheme->category }}" placeholder="Category" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update Scheme</button>
                    </div>
                </div>
            </form>
          </div>
        </div>
        @endforeach
    </tbody>
</table>

<!-- Add Scheme Modal -->
<div class="modal fade" id="addSchemeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('admin.setup.scheme-manager.store') }}">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Scheme</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" name="name" class="form-control mb-2" placeholder="Scheme Name" required>
                <input type="text" name="category" class="form-control mb-2" placeholder="Category" required>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Add Scheme</button>
            </div>
        </div>
    </form>
  </div>
</div>
<!-- Add Commission Modal -->
<div class="modal fade" id="addCommissionModal{{ $scheme->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="POST" action="{{ route('admin.setup.scheme.commissions.store',$scheme->id) }}">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Commissions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table" id="commissionTable{{ $scheme->id }}">
                    <thead>
                        <tr>
                            <th>Transaction Type</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select name="transaction_type[]" class="form-control" required>
                                    <option value="">Select</option>
                                    <option value="payin">Payin</option>
                                    <option value="payout">Payout</option>
                                    <option value="recharge">Recharge</option>
                                    <option value="billpayment">Bill Payment</option>
                                </select>
                            </td>
                            <td><input type="number" name="from_amount[]" class="form-control" required></td>
                            <td><input type="number" name="to_amount[]" class="form-control" required></td>
                            <td>
                                <select name="commission_type[]" class="form-control" required>
                                    <option value="flat">Flat</option>
                                    <option value="percent">Percent</option>
                                </select>
                            </td>
                            <td><input type="number" step="0.01" name="value[]" class="form-control" required></td>
                            <td><button type="button" class="btn btn-danger btn-sm removeRow">X</button></td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" class="btn btn-secondary btn-sm" id="addRowBtn{{ $scheme->id }}">+ Add Row</button>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Commissions</button>
            </div>
        </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    // clone first row when clicking add
    document.getElementById('addRowBtn{{ $scheme->id }}').addEventListener('click',function(){
        let table = document.querySelector('#commissionTable{{ $scheme->id }} tbody');
        let firstRow = table.querySelector('tr');
        let newRow = firstRow.cloneNode(true);
        newRow.querySelectorAll('input').forEach(input => input.value = '');
        table.appendChild(newRow);
    });

    // remove row
    document.querySelector('#commissionTable{{ $scheme->id }}').addEventListener('click',function(e){
        if(e.target.classList.contains('removeRow')){
            let row = e.target.closest('tr');
            if(document.querySelectorAll('#commissionTable{{ $scheme->id }} tbody tr').length > 1){
                row.remove();
            }
        }
    });
});
</script>

@endsection
