<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TPiPay - Verify Email</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { min-height: 100vh; display: flex; justify-content: center; align-items: center; background: linear-gradient(to bottom right, #e0f2ff, #c4b5fd); }
        .verify-container { max-width: 450px; width: 100%; background: #fff; padding: 2rem; border-radius: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .logo { text-align: center; margin-bottom: 1.5rem; }
        .logo h1 { font-size: 2rem; font-weight: 700; color: #4f46e5; }
        .logo p { color: #6b7280; font-size: 0.875rem; margin-top: 0.25rem; }
        .text { font-size: 0.95rem; color: #374151; text-align:center; line-height:1.5; }
        .status { color: #16a34a; font-size: 0.875rem; margin-top: 1rem; text-align:center; }
        .buttons { display:flex; justify-content:space-between; gap:1rem; margin-top:1.5rem; }
        button, .button {
            background: linear-gradient(to right, #4f46e5, #3b82f6);
            color: #fff; font-weight: 600; padding: 0.75rem 1rem; border: none;
            border-radius: 1rem; cursor: pointer; transition: all 0.3s ease; text-decoration:none; text-align:center; display:inline-block; width:100%;
        }
        button:hover, .button:hover { background: linear-gradient(to right, #3b82f6, #6366f1); }
        .logout {
            background:none; color:#6b7280; text-decoration:underline; border:none; cursor:pointer; font-size:0.875rem; padding:0.75rem 1rem;
        }
        .logout:hover { color:#374151; }
    </style>
</head>
<body>
    <div class="verify-container">
        <div class="logo">
            <h1>TPiPay</h1>
            <p>Verify your email address</p>
        </div>

        <div class="text">
            Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?  
            If you didn't receive the email, we will gladly send you another.
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="status">
                A new verification link has been sent to the email address you provided during registration.
            </div>
        @endif

        <div class="buttons">
            <form method="POST" action="{{ route('verification.send') }}" style="flex:1;">
                @csrf
                <button type="submit">Resend Verification Email</button>
            </form>

            <form method="POST" action="{{ route('logout') }}" style="flex:1; display:flex; justify-content:center;">
                @csrf
                <button type="submit" class="logout">Log Out</button>
            </form>
        </div>
    </div>
</body>
</html>
