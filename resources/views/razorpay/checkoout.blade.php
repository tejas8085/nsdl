@extends('layouts.app')

@section('content')
<div class="flex justify-center mt-10">
    <button id="rzp-button" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold">
        Pay with Razorpay
    </button>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    "key": "{{ $key }}",
    "amount": "{{ $amount }}",
    "currency": "INR",
    "name": "TPiPay",
    "description": "Onboarding Payment",
    "order_id": "{{ $orderId }}",
    "handler": function (response){
        // Send payment details to Laravel for verification
        fetch("{{ route('razorpay.verify') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify(response)
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            window.location.href = "{{ route('enduser.dashboard') }}";
        });
    },
    "theme": {
        "color": "#4f46e5"
    }
};
var rzp1 = new Razorpay(options);
document.getElementById('rzp-button').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}
</script>
@endsection
@extends('layouts.app')

@section('content')
<div class="flex justify-center mt-10">
    <button id="rzp-button" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold">
        Pay with Razorpay
    </button>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    "key": "{{ $key }}",
    "amount": "{{ $amount }}",
    "currency": "INR",
    "name": "TPiPay",
    "description": "Onboarding Payment",
    "order_id": "{{ $orderId }}",
    "handler": function (response){
        // Send payment details to Laravel for verification
        fetch("{{ route('razorpay.verify') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify(response)
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            window.location.href = "{{ route('enduser.dashboard') }}";
        });
    },
    "theme": {
        "color": "#4f46e5"
    }
};
var rzp1 = new Razorpay(options);
document.getElementById('rzp-button').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}
</script>
@endsection
