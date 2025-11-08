<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Tpipay Services' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

    @php
        $user = auth()->user();
        $parent = $user && $user->parent_id ? \App\Models\User::find($user->parent_id) : null;

        $companyName = $parent?->company_name ?? $user?->company_name ?? 'Tpipay';
        $companyLogo = $parent?->logo ?? $user?->logo;
    @endphp

    <!-- Navbar -->
    <nav class="bg-black shadow p-4 flex justify-between items-center" style="background-color: #000 !important;">
        <a href="{{ route('enduser.dashboard') }}" class="flex items-center space-x-2">
            @if($companyLogo)
                <img src="{{ asset('storage/'.$companyLogo) }}" alt="{{ $companyName }} Logo" style="height:50px;width:160px;object-fit:contain;">
            @else
                <span class="font-bold text-xl text-white">{{ $companyName }}</span>
            @endif
        </a>

        <div class="space-x-4">
            @auth
                <span class="text-white">{{ $user->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-white hover:text-white">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-gray-200 hover:text-white">Login</a>
                <a href="{{ route('register') }}" class="text-gray-200 hover:text-white">Register</a>
            @endauth
        </div>
    </nav>

    <!-- Page Layout with Sidebar -->
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Menu</h2>
            <ul class="space-y-3">
                <li>
                    <a href="{{ route('enduser.dashboard') }}" class="block px-3 py-2 rounded hover:bg-indigo-50 transition">Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('enduser.services') }}" class="block px-3 py-2 rounded hover:bg-indigo-50 transition font-semibold text-indigo-700">Services</a>
                </li>
                <li>
                    <a href="{{ route('enduser.services') }}" class="block px-3 py-2 rounded hover:bg-indigo-50 transition">Documents</a>
                </li>
                <!-- Add more sidebar links here -->
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="bg-green-200 text-green-800 p-3 mb-4 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
