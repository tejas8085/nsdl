<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $transaction->id }}</title>
</head>
<body>
    <h2>Invoice #{{ $transaction->id }}</h2>
    <p>User: {{ $transaction->user->name }}</p>
    <p>Service: {{ $transaction->service_name }}</p>
    <p>Amount: ₹{{ number_format($transaction->amount, 2) }}</p>
    <p>Date: {{ $transaction->created_at->format('d M Y, H:i') }}</p>
</body>
</html>
