<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TPiPay - Confirm Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { min-height: 100vh; display: flex; justify-content: center; align-items: center; background: linear-gradient(to bottom right, #e0f2ff, #c4b5fd); }
        .confirm-container { max-width: 400px; width: 100%; background: #fff; padding: 2rem; border-radius: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .logo { text-align: center; margin-bottom: 1.5rem; }
        .logo h1 { font-size: 2rem; font-weight: 700; color: #4f46e5; }
        .logo p { color: #6b7280; font-size: 0.875rem; margin-top: 0.25rem; }
        form { display: flex; flex-direction: column; gap: 1.25rem; }
        label { font-weight: 500; color: #374151; margin-bottom: 0.25rem; display: block; }
        input[type="password"] {
            width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 1rem; outline: none;
            transition: all 0.2s ease;
        }
        input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }
        button { background: linear-gradient(to right, #4f46e5, #3b82f6); color: #fff; font-weight: 600; padding: 0.75rem; border: none; border-radius: 1rem; cursor: pointer; transition: all 0.3s ease; }
        button:hover { background: linear-gradient(to right, #3b82f6, #6366f1); }
        .error { color: #dc2626; font-size: 0.875rem; margin-top: 0.25rem; }
    </style>
</head>
<body>
    <div class="confirm-container">
        <div class="logo">
            <h1>TPiPay</h1>
            <p>Please confirm your password</p>
        </div>

        <div class="text-sm text-gray-600 mb-2" style="text-align:center; color:#6b7280;">
            This is a secure area of the application. Please confirm your password before continuing.
        </div>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Enter your password">
                @error('password')<div class="error">{{ $message }}</div>@enderror
            </div>

            <button type="submit">Confirm</button>
        </form>
    </div>
</body>
</html>
