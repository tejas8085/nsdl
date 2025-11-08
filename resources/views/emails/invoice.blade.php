<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
</head>
<body>
    <h2>Hello {{ $transaction->user->name }},</h2>
    <p>Your transaction <strong>#{{ $transaction->id }}</strong> has been approved.</p>

    <p>Amount: {{ $transaction->amount }} {{ $transaction->currency }}</p>

    <p>Please find your invoice attached.</p>

    <p>Thanks,<br>TPIPAY Team</p>
</body>
</html>
