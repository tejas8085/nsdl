<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $title ?? 'TPIPAY FINTECH PRIVATE LIMITED' }}</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
    /* Sidebar nested menu toggle */
    .submenu { max-height: 0; overflow: hidden; transition: max-height 0.3s ease; }
    .submenu.open { max-height: 500px; }
    .sidebar-link { display: flex; justify-content: space-between; align-items: center; cursor: pointer; }

    .sidebar {
    width: 220px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background-color: #1f2937; /* dark gray */
    color: #fff;
    overflow-y: auto;
    padding-top: 70px; /* adjust for navbar */
}

.sidebar a {
    display: flex;
    align-items: center;
    padding: 8px 16px;
    text-decoration: none;
    color: #fff;
    border-bottom: 1px solid #222;
    transition: background 0.2s, color 0.2s;
}

.sidebar a i { margin-right: 8px; }

.sidebar a:hover, .sidebar a.active {
    background-color: #111;
    color: #0d6efd;
}

.nav-item.has-submenu > .nav-link {
    cursor: pointer;
}

.nav-submenu {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.22s ease;
    padding-left: 0.75rem;
}

.nav-item.open > .nav-submenu {
    max-height: 800px;
}

.nav-submenu .nav-item { margin: 0.1rem 0; }
.nav-submenu .nav-link { padding: 0.25rem 1rem; font-size: 0.95rem; }

.nav-item > .nav-toggle { transition: transform 0.18s ease; }
.nav-item.open > a .nav-toggle { transform: rotate(180deg); }

</style>
</head>
<body class="bg-gray-100 font-sans">

@php
$user = auth()->user();
$parent = $user && $user->parent_id ? \App\Models\User::find($user->parent_id) : null;
$companyName = $parent?->company_name ?? $user?->company_name ?? 'Tpipay';
$companyLogo = $parent?->logo ?? $user?->logo;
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

<!-- Navbar -->
<nav class="bg-black shadow p-4 flex justify-between items-center sticky top-0 z-50">
    <a href="{{ route('enduser.dashboard') }}" class="flex items-center space-x-2">
        @if($companyLogo)
            <img src="{{ asset('storage/'.$companyLogo) }}" alt="{{ $companyName }} Logo" class="h-12 w-40 object-contain">
        @else
            <span class="font-bold text-xl text-white">{{ $companyName }}</span>
        @endif
    </a>

    <div class="flex items-center space-x-4">
        @auth
            <span class="text-white">{{ $user->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-white hover:text-red-500">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="text-gray-200 hover:text-white">Login</a>
            <a href="{{ route('register') }}" class="text-gray-200 hover:text-white">Register</a>
        @endauth
    </div>
</nav>

<div class="flex min-h-screen pt-4">

    <!-- Sidebar -->
    <!-- ====== Sidebar ====== -->
<div class="sidebar d-flex flex-column">

    <!-- Dashboard -->
    <li class="nav-item">
        <a href="{{ route('enduser.dashboard') }}" class="nav-link {{ request()->routeIs('enduser.dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill me-2 text-primary"></i> <span>Dashboard</span>
        </a>
    </li>

    <!-- Documents -->
    <li class="nav-item has-submenu">
        <a href="#" class="nav-link" onclick="toggleSubmenu(event)">
            <i class="bi bi-file-earmark-text me-2 text-warning"></i> <span>Documents</span>
            <i class="bi bi-chevron-down ms-auto nav-toggle"></i>
        </a>
        <ul class="nav-submenu">
            <li class="nav-item"><a href="{{ route('onboarding.step', 1) }}" class="nav-link {{ request()->routeIs('onboarding.step*') ? 'active' : '' }}">Complete Onboarding</a></li>
            <li class="nav-item"><a href="#" class="nav-link">Resellers</a></li>
            <li class="nav-item"><a href="#" class="nav-link">Staff</a></li>
        </ul>
    </li>

    <!-- Permissions -->
    <li class="nav-item has-submenu">
        <a href="#" class="nav-link" onclick="toggleSubmenu(event)">
            <i class="bi bi-shield-lock-fill me-2 text-info"></i> <span>Permissions</span>
            <i class="bi bi-chevron-down ms-auto nav-toggle"></i>
        </a>
        <ul class="nav-submenu">
            <li class="nav-item"><a href="#" class="nav-link">Roles</a></li>
            <li class="nav-item"><a href="#" class="nav-link">Access Control</a></li>
        </ul>
    </li>

</div>

    <!-- Main Content -->
    <main class="flex-1 p-6">

        <!-- Horizontal Timeline -->
@if(!empty($showTimeline) && $showTimeline)
<div class="overflow-x-auto mb-6">
    <div class="flex items-center gap-6 min-w-max">
        @foreach($steps as $step => $title)
            <a href="{{ route('onboarding.step', $step) }}" class="relative flex flex-col items-center group">
                <!-- Circle -->
                <div class="w-10 h-10 flex items-center justify-center rounded-full 
                    @if($step < $currentStep) bg-green-600 text-white font-bold
                    @elseif($step == $currentStep) bg-red-700 text-white font-bold
                    @else bg-gray-300 text-gray-700 @endif
                    transition hover:scale-110">
                    @if($step < $currentStep)
                        <i class="bi bi-check-lg"></i>
                    @else
                        {{ $step }}
                    @endif
                </div>

                <!-- Label -->
                <span class="mt-2 text-center text-sm
                    @if($step == $currentStep) text-red-700 font-semibold
                    @elseif($step < $currentStep) text-green-700 font-semibold
                    else text-gray-600 @endif
                    group-hover:text-red-600 transition">
                    {{ $title }}
                </span>

                <!-- Connector Line -->
                @if($step != count($steps))
                    <div class="absolute top-5 left-10 w-24 h-1 
                        @if($step < $currentStep) bg-green-600 
                        else bg-gray-300 @endif"></div>
                @endif
            </a>
        @endforeach
    </div>
</div>
@endif


        <!-- Alerts -->
        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-3 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-200 text-red-800 p-3 mb-4 rounded">
                {{ session('error') }}
            </div>
        @endif

        <!-- Page Content -->
        @yield('content')

        <div class="mt-6">
            <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-100">
                <i class="bi bi-arrow-left me-2"></i> Back
            </a>
        </div>
    </main>
</div>

<script>
function toggleSubmenu(id) {
    document.getElementById(id).classList.toggle('open');
}

function toggleSubmenu(event) {
    event.preventDefault();
    const parent = event.currentTarget.closest('.nav-item');
    parent.classList.toggle('open');
}

// Auto-open submenu if any child link is active
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.sidebar .nav-item.has-submenu').forEach(item => {
        const activeChild = item.querySelector('.nav-submenu .nav-link.active');
        if (activeChild) {
            item.classList.add('open');
        }
    });
});

</script>

</body>
</html>
