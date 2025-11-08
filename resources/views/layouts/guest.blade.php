<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'TPIPAY FINTECH PRIVATE LIMITED' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

    <!-- Navbar -->
@php
$user = auth()->user();
$parent = $user && $user->parent_id ? \App\Models\User::find($user->parent_id) : null;
$companyName = $parent?->company_name ?? $user?->company_name ?? 'Tpipay';
$companyLogo = $parent?->logo ?? $user?->logo; // prefer parent logo
@endphp

<nav class="bg-black shadow p-4 flex justify-between items-center" style="background-color: #000 !important;">
    <a href="{{ route('enduser.dashboard') }}" class="flex items-center space-x-2">
        @if($companyLogo)
          <img src="{{ asset('storage/'.$companyLogo) }}"
     alt="{{ $companyName }} Logo"
     style="height:50px;width:160px;object-fit:contain;">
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

<!-- Page Layout -->
<div class="flex min-h-screen">

    <!-- Sidebar (kept for other links) -->
    <aside class="w-64 bg-white shadow-md hidden md:block">
        <nav class="p-6 space-y-2">
            <a href="{{ route('enduser.dashboard') }}"
               class="block px-4 py-2 rounded bg-gray-800 text-white font-semibold hover:bg-gray-700">
                ← Go Back
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">

        <!-- Horizontal Timeline -->
        <div class="overflow-x-auto py-6">
            <div class="flex items-center justify-start gap-8 min-w-max">
                @php
                    $steps = [
                        1 => 'Business Entity Type',
                        2 => 'Business Information',
                        3 => 'Personal Information',
                        4 => 'Product Information',
                        5 => 'Bank Information',
                        6 => 'Create VPA',
                        7 => 'KYC Documents'
                    ];
                    $currentStep = request()->route('step') ?? 1;
                @endphp

                @foreach($steps as $step => $title)
                    <div class="flex flex-col items-center relative">
                        <!-- Circle -->
                        <div class="w-8 h-8 flex items-center justify-center rounded-full
                            {{ $currentStep == $step ? 'bg-red-700 text-white font-bold' : 'bg-gray-300 text-gray-700' }}">
                            {{ $step }}
                        </div>
                        
                        <!-- Label -->
                        <span class="mt-2 text-sm {{ $currentStep == $step ? 'text-red-700 font-semibold' : 'text-gray-600' }}">
                            {{ $title }}
                        </span>

                        <!-- Line connector except last -->
                        @if($step != count($steps))
                            <div class="absolute top-3 left-10 w-24 h-1 bg-gray-300"></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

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
