<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Request Regarding Your Account</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f6f6f6; padding: 20px;">
    <div style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; padding: 20px;">
        <h3 style="color: #333;">Dear {{ $user->name }},</h3>

        <p>As discussed earlier, we request you to please review the following details:</p>

        <p><strong>Subject:</strong> {{ $subject }}</p>
        <p><strong>Details:</strong><br>{{ $description }}</p>

        <p>If you have any queries or need assistance, please contact us:</p>

        <p>
            📧 <strong>support@tpipay.ai</strong><br>
            📞 <strong>+91 9040888400</strong><br>
            🌐 <a href="https://nsdl.tpipay.ai" target="_blank">https://nsdl.tpipay.ai</a>
        </p>
    </div>
</body>
</html>
