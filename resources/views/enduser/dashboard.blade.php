@php
    $kycText = '';
    $kycBg = '';

    // Set colors based on status
    switch($kycStatus) {
        case 'APPROVED BY CHECKER 3':
        case 'APPROVED BY CHECKER 4':
        case 'APPROVED BY BANK RISK USER':
        case 'EKYC COMPLETED':
            $kycText = 'text-green-700';
            $kycBg   = 'bg-green-100';
            break;

        case 'REJECTED':
            $kycText = 'text-red-700';
            $kycBg   = 'bg-red-100';
            break;

        case 'REFERRED BACK':
            $kycText = 'text-yellow-700';
            $kycBg   = 'bg-yellow-100';
            break;

        default: // PENDING
            $kycText = 'text-gray-700';
            $kycBg   = 'bg-gray-100';
            break;
    }
    
    
    use App\Models\Alert;
use Illuminate\Support\Carbon;

$user = auth()->user();
$currentRole = $user?->role ?? null;
$now = now();

$activeAlerts = collect();

if ($user && $currentRole === 'enduser') {
    $activeAlerts = Alert::where('status', 'active')
        ->whereJsonContains('target_roles', 'enduser')
        ->whereJsonContains('type', 'web')
        ->where(function ($query) use ($now) {
            $query->whereNull('start_time')->orWhere('start_time', '<=', $now);
        })
        ->where(function ($query) use ($now) {
            $query->whereNull('end_time')->orWhere('end_time', '>=', $now);
        })
        ->orderBy('start_time', 'desc')
        ->get();
}
@endphp



@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">

  {{-- Alerts Notification Banner --}}
    @if($activeAlerts->count())
        <div id="dashboardAlerts" class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded-lg shadow-md space-y-2 transition-all">
            @foreach($activeAlerts as $alert)
                <div>
                    <strong>{{ $alert->title }}</strong> — {{ $alert->description }}
                </div>
            @endforeach
        </div>
        <script>
            // Auto-hide alerts after 10 seconds
            setTimeout(() => {
                const alertBox = document.getElementById('dashboardAlerts');
                if(alertBox){
                    alertBox.style.transition = "opacity 0.5s ease-out, transform 0.5s ease-out";
                    alertBox.style.opacity = 0;
                    alertBox.style.transform = "translateY(-20px)";
                    setTimeout(() => alertBox.remove(), 500);
                }
            }, 100000000000000000000); // 10 seconds
        </script>
    @endif
   {{-- Tickets Section --}}
<div class="bg-white p-6 rounded-2xl shadow-lg">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-indigo-700">🎫 Your Support Tickets</h2>
        <a href="{{ route('tickets.create') }}" 
           class="bg-indigo-600 text-white px-4 py-2 rounded-lg shadow hover:bg-indigo-700 transition">
            + Raise Ticket
        </a>
    </div>

    {{-- RM Info (always visible) --}}
    <div class="bg-white p-4 rounded-xl border border-indigo-100 mb-6 shadow-inner">
        <h3 class="text-lg font-semibold text-indigo-700 mb-2">Your Regional Manager</h3>
        @if(auth()->user()->rm)
            <p class="text-gray-700"><strong>Name:</strong> {{ auth()->user()->rm->name }}</p>
            <p class="text-gray-700"><strong>Email:</strong> {{ auth()->user()->rm->email }}</p>
            <p class="text-gray-700"><strong>Mobile:</strong> {{ auth()->user()->rm->phone ?? 'N/A' }}</p>
        @else
            <p class="text-gray-500">No RM assigned yet.</p>
        @endif
    </div>

    {{-- Tickets List --}}
    @if($tickets->isEmpty())
        <div class="p-6 bg-gray-50 rounded-lg text-center">
            <p class="text-gray-500">You haven’t raised any tickets yet.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($tickets as $ticket)
                <div class="p-5 bg-indigo-50 rounded-xl shadow hover:shadow-md transition border border-indigo-100">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm font-semibold text-gray-600">#{{ $ticket->id }}</span>

                        @if($ticket->status === 'open')
                            <span class="px-3 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">Open</span>
                        @elseif($ticket->status === 'in-progress')
                            <span class="px-3 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">In Progress</span>
                        @elseif($ticket->status === 'replied')
                            <span class="px-3 py-1 text-xs font-semibold text-purple-800 bg-purple-100 rounded-full">Replied</span>
                        @elseif($ticket->status === 'closed')
                            <span class="px-3 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">Closed</span>
                        @else
                            <span class="px-3 py-1 text-xs font-semibold text-gray-800 bg-gray-200 rounded-full">Unknown</span>
                        @endif
                    </div>

                    <h3 class="text-lg font-bold text-indigo-800 mb-2">{{ $ticket->subject }}</h3>
                    <p class="text-sm text-gray-600 mb-2">Created: {{ $ticket->created_at->format('d M Y, h:i A') }}</p>

                    {{-- RM Details for this ticket --}}
                    <!--@if($ticket->user->rm)-->
                    <!--    <div class="bg-white p-3 rounded-lg border border-indigo-100 mb-2">-->
                    <!--        <h4 class="text-sm font-semibold text-indigo-700 mb-1">Assigned RM</h4>-->
                    <!--        <p class="text-gray-700 text-sm">Name: {{ $ticket->user->rm->name }}</p>-->
                    <!--        <p class="text-gray-700 text-sm">Email: {{ $ticket->user->rm->email }}</p>-->
                    <!--        <p class="text-gray-700 text-sm">Mobile: {{ $ticket->user->rm->phone ?? 'N/A' }}</p>-->
                    <!--    </div>-->
                    <!--@else-->
                    <!--    <p class="text-gray-500 text-sm mb-2">No RM assigned yet.</p>-->
                    <!--@endif-->

                    <div class="flex justify-between items-center">
                        <a href="{{ route('tickets.show', $ticket->id) }}" 
                           class="text-indigo-600 font-semibold hover:underline text-sm">
                            View Details →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>

    {{-- Welcome Header --}}
    <div class="bg-white p-8 rounded-2xl shadow-lg text-center">
        <h1 class="text-3xl font-bold text-indigo-700">Welcome, {{ auth()->user()->name }}!</h1>
        <p class="text-gray-600 mt-2">Your TPiPay dashboard gives you full control over your fintech account.</p>
    </div>

    {{-- Dashboard Info Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-indigo-50 p-4 rounded-xl shadow hover:shadow-md transition">
            <h3 class="text-sm font-semibold text-indigo-700 mb-2">Account Status</h3>
            <p class="text-gray-700 text-lg">Active</p>
        </div>

<div class="{{ $kycBg }} p-4 rounded-xl shadow hover:shadow-md transition">
    <h3 class="text-sm font-semibold {{ $kycText }} mb-2">KYC Progress</h3>
    <p class="text-lg font-medium {{ $kycText }}">
        {{ $kycStatus }}
    </p>
</div>

        {{-- Payment Status Card --}}
        <div class="bg-indigo-50 p-4 rounded-xl shadow hover:shadow-md transition">
            <h3 class="text-sm font-semibold text-indigo-700 mb-2">Payment Status</h3>
            <p class="text-gray-700 text-lg">
                @if(auth()->user()->is_paid)
                    <span class="text-green-600 font-bold">Payment Done ✅</span>
                @else
                    <span class="text-red-600 font-bold">Pending ❌</span>
                @endif
            </p>
        </div>
    </div>

   {{-- eSign Notice --}}
@php
    $esign = \App\Models\EsignRequest::where('user_id', auth()->id())
        ->whereIn('status', ['created', 'sent'])
        ->latest()
        ->first();
@endphp

@if(auth()->user()->status === 'pending-esign')
    <div class="bg-indigo-100 p-6 rounded-xl shadow text-center">
        <h2 class="text-xl font-bold text-indigo-700 mb-2">eSign Required</h2>
        <p class="text-gray-700 mb-4">Please sign the agreement to complete your onboarding.</p>

        @if($esign && $esign->sign_url)
            <a href="{{ $esign->sign_url }}" 
               onclick="window.open('{{ $esign->sign_url }}', '_blank', 'width=900,height=700'); return false;"
               class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
               Proceed to eSign
            </a>
        @else
            <form action="{{ route('enduser.esign.start') }}" method="POST">
                @csrf
                <button type="submit"
                        class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
                    Proceed to eSign
                </button>
            </form>
        @endif
    </div>
@endif

    {{-- Service Summary --}}
    @php $services = $services ?? collect(); @endphp
    <div class="bg-indigo-50 p-6 rounded-xl shadow">
        <h2 class="text-2xl font-bold mb-4 text-indigo-700">Your Service Summary</h2>
        @if($services->isEmpty())
            <p class="text-gray-500">No services assigned yet.</p>
        @else
            <ul class="divide-y divide-indigo-200">
                @foreach($services as $key => $value)
                    <li class="flex justify-between py-2">
                        <span class="font-medium text-gray-700">{{ $key }}</span>
                        <span class="text-gray-900">{{ $value }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="mt-4 p-4 bg-white rounded-lg shadow-inner">
                <p class="text-lg font-semibold text-gray-800">
                    Total Payable: <span class="text-indigo-700">₹{{ number_format($servicePrice, 2) }}</span>
                </p>
                <p class="text-sm text-gray-600">(For {{ $serviceName }})</p>
            </div>
        @endif
    </div>

    {{-- Pay Now Button --}}
    @if(auth()->user()->is_paid == 0)
        <div class="text-center">
            <button id="payNowBtn"
                class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
                Pay ₹{{ number_format($servicePrice, 2) }} for {{ $serviceName }}
            </button>
        </div>

      <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.getElementById('payNowBtn').onclick = function(e) {
        e.preventDefault();

        fetch("{{ route('payment.createOrder') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                amount: "{{ $servicePrice * 100 }}",
                service_name: "{{ $serviceName }}"
            })
        })
        .then(res => res.json())
        .then(data => {
            var options = {
                "key": data.key,
                "amount": data.amount,
                "currency": data.currency,
                "name": "TPiPay",
                "description": "Payment for {{ $serviceName }}",
                "order_id": data.razorpay_order_id,
                "handler": function (response) {
                    let payload = {
                        razorpay_payment_id: response.razorpay_payment_id,
                        razorpay_order_id: response.razorpay_order_id,
                        razorpay_signature: response.razorpay_signature,
                        service_name: "{{ $serviceName }}",
                        amount: "{{ $servicePrice * 100 }}"
                    };

                    fetch("{{ route('payment.verify') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(res => res.json())
                    .then(result => {
                        if(result.success){
                            alert("✅ Payment successful!");
                            window.opener.location.href = "{{ route('enduser.dashboard') }}"; 
                            window.close(); // ✅ closes the popup
                        } else {
                            alert("❌ Payment verification failed!");
                            window.close();
                        }
                    });
                }
            };

            // ✅ open Razorpay in popup
            var rzp = new Razorpay(options);
            rzp.open();
        })
        .catch(err => {
            alert("Error creating order.");
        });
    };
</script>

    @endif

    {{-- Documents Section --}}
    <div class="bg-gray-50 p-6 rounded-xl shadow-inner">
        <h2 class="text-2xl font-bold mb-6">Your Documents</h2>
        <table class="min-w-full bg-white shadow rounded overflow-hidden">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-4 py-2">Document</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Remark</th>
                    <th class="px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ ucfirst($doc->document_type) }}</td>
                        <td class="px-4 py-2">
                            @if($doc->status === 'approved')
                                <span class="text-green-600 font-semibold">Approved</span>
                            @elseif($doc->status === 'rejected')
                                <span class="text-red-600 font-semibold">Rejected</span>
                            @else
                                <span class="text-yellow-600 font-semibold">Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $doc->remark ?? '-' }}</td>
                        <td class="px-4 py-2">
                            @if($doc->status === 'rejected')
                                <form action="{{ route('enduser.reupload', $doc->id) }}" method="POST" enctype="multipart/form-data" class="flex items-center space-x-2">
                                    @csrf
                                    <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" class="text-sm border rounded px-2 py-1">
                                    <button type="submit" class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700 text-sm">
                                        Re-Upload
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-sm">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-center text-gray-500">No documents uploaded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Invoices Section --}}
    <div class="bg-white p-6 rounded-2xl shadow-lg">
        <h2 class="text-2xl font-bold text-indigo-700 mb-4">📄 Your Invoices</h2>
        @if($transactions->isEmpty())
            <p class="text-gray-500">No approved transactions yet.</p>
        @else
            <table class="min-w-full bg-white border rounded">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2">Service</th>
                        <th class="px-4 py-2">Amount</th>
                        <th class="px-4 py-2">Invoice</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $txn)
                        @if($txn->status === 'approved')
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $txn->service_name ?? 'N/A' }}</td>
                                <td class="px-4 py-2">₹{{ number_format($txn->amount ) }}</td>
                                <td class="px-4 py-2">
                                    @if($txn->invoice_path)
<a href="{{ asset('storage/' . $txn->invoice_path) }}"
   target="_blank"
   class="text-indigo-600 font-semibold hover:underline">
   View PDF
</a>

                                    @else
                                        <span class="text-gray-400">Not available</span>
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- Quick Actions --}}
    <div class="flex flex-col md:flex-row justify-center gap-4">
        @if(auth()->user()->payment_status === 'paid')
            <a href="{{ route('onboarding.step', 1) }}"
               class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
               Complete Onboarding
            </a>
        @else
            <button disabled class="bg-gray-400 text-white px-6 py-3 rounded-xl font-semibold cursor-not-allowed">
               Complete Onboarding (Locked until Payment)
            </button>
            <!--<form action="{{ route('razorpay.checkout') }}" method="POST" class="mt-3">-->
            <!--    @csrf-->
            <!--    <button type="submit"-->
            <!--        class="bg-green-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-green-700 transition">-->
            <!--        Pay Now-->
            <!--    </button>-->
            <!--</form>-->
        @endif

        <a href="{{ route('enduser.dashboard') }}" 
           class="bg-gray-200 text-gray-800 px-6 py-3 rounded-xl font-semibold hover:bg-gray-300 transition">
            View Dashboard
        </a>
    </div>
</div>
@endsection
