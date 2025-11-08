<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TPiPay Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { min-height: 100vh; display: flex; justify-content: center; align-items: center; background: linear-gradient(to bottom right, #e0f2ff, #c4b5fd); }
        .login-container { max-width: 400px; width: 100%; background: #fff; padding: 2rem; border-radius: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .logo { text-align: center; margin-bottom: 1.5rem; }
        .logo h1 { font-size: 2rem; font-weight: 700; color: #4f46e5; }
        .logo p { color: #6b7280; font-size: 0.875rem; margin-top: 0.25rem; }

        form { display: flex; flex-direction: column; gap: 1.25rem; }
        label { font-weight: 500; color: #374151; margin-bottom: 0.25rem; display: block; }
        input[type="email"], input[type="password"] {
            width: 100%; padding: 0.75rem 1rem; border: 1px solid #d1d5db; border-radius: 1rem; outline: none;
            transition: all 0.2s ease;
        }
        input[type="email"]:focus, input[type="password"]:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }
        .remember-forgot { display: flex; justify-content: space-between; align-items: center; font-size: 0.875rem; }
        .remember-forgot input[type="checkbox"] { margin-right: 0.5rem; }

        button { background: linear-gradient(to right, #4f46e5, #3b82f6); color: #fff; font-weight: 600; padding: 0.75rem; border: none; border-radius: 1rem; cursor: pointer; transition: all 0.3s ease; }
        button:hover { background: linear-gradient(to right, #3b82f6, #6366f1); }

        .register-link { text-align: center; font-size: 0.875rem; color: #6b7280; }
        .register-link a { color: #4f46e5; font-weight: 600; text-decoration: none; margin-left: 0.25rem; }
        .register-link a:hover { color: #3730a3; }

        .error { color: #dc2626; font-size: 0.875rem; margin-top: 0.25rem; }
    </style>
</head>
<body>
    <div class="login-container">
    <div class="logo">
    <h1>{{ $companyName }}</h1>
    <p>Secure fintech platform login</p>
</div>


        @if(session('status'))
            <div class="error text-center mb-4">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <!-- Email -->
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me & Forgot -->
            <div class="remember-forgot">
                <label><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember me</label>
                <a href="{{ route('password.request') }}">Forgot password?</a>
            </div>

            <!-- Login Button -->
            <button type="submit">Log in</button>

            <!-- Register Link -->
            
        </form>
    </div>
</body>
</html>
