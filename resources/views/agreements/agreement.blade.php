<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>User Agreement</title>
    <style>
        body { 
            font-family: DejaVu Sans, sans-serif; 
            font-size: 12px; 
            line-height: 1.6; 
        }
        .header { 
            text-align: center; 
            font-weight: bold; 
            font-size: 16px; 
            margin-bottom: 20px; 
        }
        .section { 
            margin-bottom: 15px; 
        }
        .signature-placeholder {
            margin-top: 50px;
            border-top: 1px solid #000;
            width: 300px;
            text-align: center;
            padding-top: 5px;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">User Agreement</div>

    <p>This agreement is made between:</p>
    <div class="section">
        <strong>Name:</strong> {{ $user->name }} <br>
        <strong>Email:</strong> {{ $user->email }} <br>
        <strong>Phone:</strong> {{ $user->phone }}
    </div>

    <div class="section">
        <p>By signing this document, you agree to abide by the terms and conditions of TPiPay services.</p>
    </div>

    <p>Date: {{ now()->format('d M Y') }}</p>

    <div class="signature-placeholder">
        Signature
    </div>

    {{-- Optional footer --}}
    <div style="margin-top: 30px; font-size: 10px; text-align:center; color: #555;">
        TPiPay – Confidential Agreement
    </div>
</body>
</html>
