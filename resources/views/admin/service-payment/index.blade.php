@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Service Payment Transactions</h1>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Service</th>
                <th>Amount</th>
                <th>Payment ID</th>
                <th>Order ID</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->id }}</td>
<td>{{ $transaction->user->name ?? 'N/A' }}</td>
                    <td>{{ $transaction->service_name }}</td>
                    <td>₹{{ number_format($transaction->amount, 2) }}</td>
                    <td>{{ $transaction->razorpay_payment_id ?? '-' }}</td>
                    <td>{{ $transaction->razorpay_order_id ?? '-' }}</td>
                    <td>
                        @switch($transaction->status)
                            @case('captured')
                                <span class="badge bg-success">Captured</span>
                                @break
                            @case('authorized')
                                <span class="badge bg-primary">Authorized</span>
                                @break
                            @case('created')
                                <span class="badge bg-info text-dark">Created</span>
                                @break
                            @case('failed')
                                <span class="badge bg-danger">Failed</span>
                                @break
                            @case('refunded')
                                <span class="badge bg-warning text-dark">Refunded</span>
                                @break
                            @default
                                <span class="badge bg-secondary">{{ ucfirst($transaction->status) }}</span>
                        @endswitch
                    </td>
                    <td>{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        @if(!in_array($transaction->status, ['approved','rejected']))
                            <form action="{{ route('admin.transactions.approve', $transaction->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">Approve</button>
                            </form>

                            <form action="{{ route('admin.transactions.reject', $transaction->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        @else
                            <span class="text-muted">{{ ucfirst($transaction->status) }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">No transactions found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $transactions->links() }}
</div>
@endsection
