@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-2xl font-bold mb-4">Users forwarded to Legal Team</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Company Code</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Forwarded At</th>
                <th>Status</th>
                <th>eSigned Document</th> {{-- New column --}}
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $index => $user)
            <tr>
                <td>{{ $users->firstItem() + $index }}</td>
                <td>TPIPAY-{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</td>
                
                {{-- Masked Name --}}
                <td>
                    @php
                        $maskedName = '';
                        foreach (str_split($user->name) as $i => $ch) {
                            $maskedName .= $i % 2 === 0 ? $ch : '*';
                        }
                    @endphp
                    {{ $maskedName }}
                </td>

                {{-- Masked Email --}}
                <td>
                    @php
                        [$local, $domain] = explode('@', $user->email);
                        $maskedLocal = substr($local, 0, 1) . str_repeat('*', max(strlen($local)-2, 1)) . substr($local, -1);
                        $maskedEmail = $maskedLocal . '@' . $domain;
                    @endphp
                    {{ $maskedEmail }}
                </td>

                {{-- Masked Phone --}}
                <td>
                    @php
                        $phone = $user->phone;
                        $maskedPhone = str_repeat('*', max(strlen($phone)-4, 0)) . substr($phone, -4);
                    @endphp
                    {{ $maskedPhone }}
                </td>

                <td>{{ $user->updated_at->timezone('Asia/Kolkata')->format('d M Y h:i A') }}</td>

                {{-- Status --}}
                <td>
                    @php
                        $esign = $user->latestEsignRequest ?? null;
                        if($esign) {
                            switch($esign->status) {
                                case 'created':
                                    $statusText = 'ESign Created';
                                    $statusClass = 'badge bg-info text-dark';
                                    break;
                                case 'sent':
                                    $statusText = 'ESign Sent';
                                    $statusClass = 'badge bg-primary text-white';
                                    break;
                                case 'signed':
                                    $statusText = 'Signed';
                                    $statusClass = 'badge bg-success';
                                    break;
                                case 'failed':
                                    $statusText = 'ESign Failed';
                                    $statusClass = 'badge bg-danger';
                                    break;
                                default:
                                    $statusText = ucfirst($user->status);
                                    $statusClass = 'badge bg-secondary';
                            }
                        } else {
                            $statusLabels = [
                                'pending'       => 'badge bg-warning text-dark',
                                'pending-esign' => 'badge bg-info text-dark',
                                'accepted'      => 'badge bg-success',
                                'rejected'      => 'badge bg-danger',
                            ];
                            $statusText = ucfirst($user->status);
                            $statusClass = $statusLabels[$user->status] ?? 'badge bg-secondary';
                        }
                    @endphp

                    <span class="{{ $statusClass }}">
                        {{ $statusText }}
                    </span>
                </td>

                {{-- eSigned Document --}}
                <td>
                    @if($esign && $esign->status === 'signed' && $esign->document_id)
                        <a href="{{ route('admin.legal.users.esign.view', $esign->id) }}" target="_blank" class="btn btn-sm btn-success">
                            View PDF
                        </a>
                    @else
                        <span class="text-muted">N/A</span>
                    @endif
                </td>

                <td>
                    <a href="{{ route('admin.legal.users.show', $user->id) }}" class="btn btn-sm btn-primary">
                        View Details
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center text-gray-500">
                    No users forwarded to legal team yet.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $users->links() }}
</div>
@endsection
