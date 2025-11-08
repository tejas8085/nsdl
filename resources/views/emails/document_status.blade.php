<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Document Status Update</title>
</head>
<body style="font-family: Arial, sans-serif; line-height:1.6; color: #333; background-color: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">

        <!-- Header with logo and company name -->
        <div style="text-align: center; margin-bottom: 30px;">
            <a href="https://nsdl.tpipay.ai/" style="text-decoration: none;">
                <img src="https://i.ibb.co/DPZzVdFB/tpipay-nsdl-logo.jpg" alt="Tpipay & NSDL Logos" style="max-width: 200px; margin-bottom: 10px;">
            </a>
        </div>

        <!-- Greeting -->
        <p style="font-size: 16px;">Dear <strong>{{ $user->name }}</strong>,</p>

        <!-- Message -->
        <p style="font-size: 16px; color: #333;">{{ $statusMessage }}</p>

        <!-- Divider -->
        <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">

        <!-- Support info -->
        <p style="font-size: 14px; color: #555; line-height: 1.6;">
            For any questions or assistance, please contact our support team:
        </p>
        <ul style="list-style: none; padding: 0; font-size: 14px; color: #555; line-height: 1.8;">
            <li>Email: <a href="mailto:support@tpipay.ai" style="color: #1a73e8; text-decoration: none;">support@tpipay.ai</a></li>
            <li>Phone: <a href="tel:+919040888400" style="color: #1a73e8; text-decoration: none;">+91 9040888400</a></li>
            <li>Website: <a href="https://nsdl.tpipay.ai/" style="color: #1a73e8; text-decoration: none;">https://nsdl.tpipay.ai/</a></li>
        </ul>

        <!-- Divider -->
        <hr style="border: 0; border-top: 1px solid #e0e0e0; margin: 20px 0;">

        <!-- Footer -->
       
    </div>
</body>
</html>
