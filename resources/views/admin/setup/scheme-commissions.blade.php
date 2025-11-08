@extends('layouts.app')

@section('content')
<h2>{{ $scheme->name }} - Commissions</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Transaction Type</th>
            <th>Slab (From - To)</th>
            <th>Commission Type</th>
            <th>Value</th>
        </tr>
    </thead>
    <tbody>
        @foreach($scheme->commissions as $commission)
        <tr>
            <td>{{ ucfirst($commission->transaction_type) }}</td>
            <td>{{ $commission->from_amount }} - {{ $commission->to_amount }}</td>
            <td>{{ ucfirst($commission->commission_type) }}</td>
            <td>{{ $commission->value }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<a href="{{ route('admin.setup.scheme-manager') }}" class="btn btn-secondary">Back</a>
@endsection
