<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome to TPiPay</title>
</head>
<body style="font-family: Arial, sans-serif; line-height:1.6; color: #333; background-color: #f4f4f4; padding: 20px;">
<div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 8px;">

    <div style="text-align: center; margin-bottom: 30px;">
        <img src="https://i.ibb.co/DPZzVdFB/tpipay-nsdl-logo.jpg" alt="TPiPay Logo" style="max-width: 200px;">
    </div>

    <p style="font-size: 16px;">Dear <strong>{{ $user->name }}</strong>,</p>

    <p style="font-size: 16px;">Your account has been successfully created on <strong>{{ $user->domain_name }}</strong>.</p>

    <h3 style="color: #4f46e5;">📝 Service Summary</h3>
    <table style="width:100%; border-collapse: collapse; margin-bottom: 20px;">
        <tr>
            <td style="padding: 8px; font-weight: bold;">Main Service:</td>
            <td style="padding: 8px;">{{ $mainService }}<br><small>{{ $mainServiceDesc }}</small></td>
        </tr>
        <tr>
            <td style="padding: 8px; font-weight: bold;">Sub Service:</td>
            <td style="padding: 8px;">{{ $subService }}<br><small>{{ $subServiceDesc }}</small></td>
        </tr>
        <tr>
            <td style="padding: 8px; font-weight: bold;">Provider:</td>
            <td style="padding: 8px;">{{ $provider }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; font-weight: bold;">Circle:</td>
            <td style="padding: 8px;">{{ $circle }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; font-weight: bold;">Monthly Cost:</td>
            <td style="padding: 8px;">₹{{ number_format($summary['monthly_cost'] ?? 0, 2) }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; font-weight: bold;">Tenure:</td>
            <td style="padding: 8px;">{{ $summary['tenure'] ?? 1 }} months</td>
        </tr>
        <tr>
            <td style="padding: 8px; font-weight: bold;">Setup Cost:</td>
            <td style="padding: 8px;">₹{{ number_format($summary['setup_cost'] ?? 0, 2) }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; font-weight: bold;">Gross Amount:</td>
            <td style="padding: 8px;">₹{{ number_format($gross, 2) }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; font-weight: bold;">Discount:</td>
            <td style="padding: 8px;">{{ $discountLabel }} (₹{{ number_format($discountAmount, 2) }})</td>
        </tr>
        <tr>
            <td style="padding: 8px; font-weight: bold;">Advance Paid:</td>
            <td style="padding: 8px;">₹{{ number_format($summary['advance_payment'] ?? 0, 2) }}</td>
        </tr>
        <tr>
            <td style="padding: 8px; font-weight: bold;">Payable:</td>
            <td style="padding: 8px; font-weight:bold; color:#4f46e5;">₹{{ number_format($payable, 2) }}</td>
        </tr>
    </table>

    <p>
        <strong>🔗 Login:</strong> <a href="https://{{ $user->domain_name }}/login">https://{{ $user->domain_name }}/login</a><br>
        <strong>📧 ID:</strong> {{ $user->email }}<br>
        <strong>🔑 Password:</strong> {{ $password }}
    </p>

    <p style="text-align:center; margin: 30px 0;">
        <a href="{{ $acceptUrl }}" 
           style="background:#28a745; color:#fff; padding:12px 20px; border-radius:6px; text-decoration:none; font-weight:bold;">
            ✅ Accept User
        </a>
    </p>

    <hr style="border:0; border-top:1px solid #ddd; margin:20px 0;">

    <p style="font-size:14px; color:#555; text-align:center;">
        Support: support@tpipay.ai | +91 9040888400
    </p>

</div>
</body>
</html>
