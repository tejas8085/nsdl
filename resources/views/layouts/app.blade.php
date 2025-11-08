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

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $title ?? 'TPIPAY FINTECH PRIVATE LIMITED' }}</title>

@vite('resources/js/app.js')
<script src="https://unpkg.com/feather-icons"></script>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>

/* ====== Base Styles ====== */
body { 
    font-family: Arial, sans-serif; 
    background-color: #f5f5f5; 
    margin: 0; 
}

/* ====== Navbar ====== */
.navbar-custom {
    background-color: #fff;
    color: #000;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1030;
    padding: 0.75rem 1rem;
    box-shadow: 0 2px 5px rgba(0,0,0,0.08);
}
.navbar-custom a, .navbar-custom span { color: #000; }
.navbar-custom a:hover { color: #0d6efd; }

/* Profile avatar */
.profile-avatar {
    font-size: 1rem;
    color: #6c757d;
    border-radius: 50%;
    background-color: #f8f9fa;
    padding: 4px;
    transition: all 0.2s ease-in-out;
}
.profile-avatar:hover { transform: scale(1.1); color: #0d6efd; }

/* ====== Sidebar ====== */
.sidebar {
    width: 230px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background-color: #1f2937;
    color: #fff;
    overflow-y: auto;
    padding-top: 70px;
    transition: all 0.3s ease;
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
.sidebar a:hover, .sidebar a.active { background-color: #111; color: #0d6efd; }

/* ====== Submenu ====== */
.nav-item { list-style: none; margin: 0; }
.nav-link { 
    display: flex; 
    align-items: center; 
    gap: 0.5rem; 
    padding: 0.35rem 1rem; 
    text-decoration: none; 
    color: #fff; 
}
.nav-link.active { 
    background: #111; 
    color: #0d6efd; 
    border-radius: 6px; 
}
.nav-submenu {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.22s ease;
    padding-left: 0.75rem;
}
.nav-item.open > .nav-submenu { max-height: 800px; }
.nav-submenu .nav-item { margin: 0.1rem 0; }
.nav-submenu .nav-link { padding: 0.25rem 1rem; font-size: 0.95rem; }
/* Chevron toggle */
.nav-item > .nav-toggle { transition: transform 0.18s ease; }
.nav-item.open > a .nav-toggle { transform: rotate(180deg); }

/* ====== Main Content ====== */
.content { 
    margin-left: 220px; 
    padding: 100px 20px 20px; 
    transition: all 0.3s ease; 
}

/* ====== Alerts ====== */
.alert-success { background-color: #e6f4ea; color: #276749; border-color: #c6f6d5; }
.alert-danger { background-color: #fdecea; color: #b91c1c; border-color: #fca5a5; }

/* ====== Back Button ====== */
.btn-outline-primary { display: inline-flex; align-items: center; }

/* ====== Timeline ====== */
.timeline-wrapper {
  overflow-x: auto;
  padding: 30px 0 20px;         /* balanced vertical spacing */
  margin-left: 220px;           /* aligns right of sidebar */
  margin-top: 70px;             /* below navbar */
  background: #fff;
  border-bottom: 1px solid #e5e7eb;
  box-shadow: inset 0 -1px 0 #f3f4f6;
  transition: margin-left 0.3s ease;
}

.timeline {
  display: flex;
  align-items: flex-start;
  justify-content: flex-start;
  min-width: max-content;
  gap: 0;
  padding: 0 20px;
}

.timeline-step-wrapper {
  display: flex;
  align-items: center;
  position: relative;
}

/* Step Container */
.timeline-step {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  padding: 0 16px;
  flex-shrink: 0;
  z-index: 2;
  text-decoration: none;
  transition: transform 0.2s ease;
}
.timeline-step:hover { transform: scale(1.05); }

/* Circles */
.timeline-circle {
  width: 46px;
  height: 46px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 600;
  font-size: 16px;
  margin-bottom: 8px;
  transition: all 0.3s ease;
  box-shadow: 0 0 0 3px #fff, 0 2px 6px rgba(0,0,0,0.1);
}
.timeline-circle.completed { background-color: #22c55e; color: #fff; }
.timeline-circle.current { background-color: #dc2626; color: #fff; }
.timeline-circle.upcoming { background-color: #e5e7eb; color: #374151; }

/* Labels */
.timeline-label {
  font-size: 13px;
  font-weight: 500;
  line-height: 1.3;
  max-width: 100px;
  text-align: center;
  white-space: normal;
}
.timeline-label.completed { color: #15803d; }
.timeline-label.current { color: #b91c1c; }
.timeline-label.upcoming { color: #6b7280; }

/* Connector Lines */
.timeline-line {
  height: 4px;
  width: 20px;                /* fixed line width for uniformity */
  border-radius: 2px;
  align-self: center;
  transition: background-color 0.3s ease;
}
.timeline-line.completed { background-color: #22c55e; }
.timeline-line.upcoming { background-color: #d1d5db; }

/* Responsive */
@media (max-width: 768px) {
  .timeline-wrapper {
    margin-left: 60px; /* small sidebar */
    padding-top: 20px;
  }
  .timeline-circle {
    width: 38px;
    height: 38px;
    font-size: 14px;
  }
  .timeline-label {
    font-size: 12px;
    max-width: 80px;
  }
}

/* ====== Responsive ====== */
@media (max-width: 768px) {
    .sidebar { width: 60px; padding-top: 60px; }
    .sidebar a span { display: none; }
    .content { margin-left: 60px; padding-top: 100px; }
    .timeline-wrapper { margin-left: 60px; }
}

    </style>

</head>
<body>

@php
    $user = auth()->user();
    $companyName = $user?->company_name ?? 'App';
    $companyLogo = $user?->logo;
@endphp

<!-- ====== Navbar ====== -->
<nav class="navbar navbar-custom d-flex justify-content-between align-items-center shadow">
    <div class="d-flex align-items-center">
        <a href="{{ route('admin.dashboard.stats') }}" class="d-flex align-items-center text-decoration-none">
            @if($companyLogo)
                <img src="{{ asset('storage/'.$companyLogo) }}" alt="{{ $companyName }} Logo"
                     style="height:50px; width:160px; object-fit:contain; margin-right:10px;">
            @else
                <span class="fs-5 fw-bold me-4 text-dark">{{ $companyName }}</span>
            @endif
        </a>
        <span class="fs-6">{{ $title ?? '' }}</span>
    </div>

    <div class="d-flex align-items-center">
        @auth
        <div class="dropdown">
            <a class="d-flex align-items-center text-decoration-none dropdown-toggle"
               href="#" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                @if(!empty(auth()->user()->designation))
                    <small class="text-muted me-2">({{ auth()->user()->designation }})</small>
                @endif
                <i class="bi bi-person-circle fs-4 me-2"></i>
                <span class="fw-semibold text-dark">{{ auth()->user()->name }}</span>
            </a>

            <ul class="dropdown-menu dropdown-menu-end mt-2 shadow" aria-labelledby="userMenu">
                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i> Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </div>
        @endauth
    </div>
</nav>

<!-- ====== Sidebar ====== -->
<div class="sidebar d-flex flex-column">
                @if($user->role === 'superadmin' || $user->role === 'account' ||$user->role === 'legal' ||$user->role === 'reseller' ||$user->role === 'staff' ||$user->role === 'support' )

    <!-- Dashboard -->
    <li class="nav-item">
        <a href="{{ route('admin.dashboard.stats') }}" class="nav-link {{ request()->routeIs('admin.dashboard.stats') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill me-2 text-primary"></i> <span>Dashboard</span>
        </a>
    </li>

    @endif

    @if($user->role === 'superadmin')
        <!-- Users -->
        <li class="nav-item has-submenu">
            <a href="#" class="nav-link" onclick="toggleSubmenu(event)">
                <i class="bi bi-people-fill me-2 text-success"></i><span>Users</span>
                <i class="bi bi-chevron-down ms-auto nav-toggle"></i>
            </a>
            <ul class="nav-submenu">
                <li class="nav-item"><a href="{{ route('admin.dashboard', 1) }}" class="nav-link {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}"><i class="bi bi-person-badge-fill me-2 text-primary"></i> End Users</a></li>
                <li class="nav-item"><a href="{{ route('admin.resellers.index') }}" class="nav-link {{ request()->routeIs('admin.resellers*') ? 'active' : '' }}"><i class="bi bi-diagram-3-fill me-2 text-warning"></i> Resellers</a></li>
                <li class="nav-item"><a href="{{ route('admin.staff.index') }}" class="nav-link {{ request()->routeIs('admin.staff*') ? 'active' : '' }}"><i class="bi bi-person-lines-fill me-2 text-info"></i> Staff</a></li>
            </ul>
        </li>

        <!-- Department -->
        <li class="nav-item has-submenu">
            <a href="#" class="nav-link" onclick="toggleSubmenu(event)">
                <i class="bi bi-building me-2 text-primary"></i><span>Department</span>
                <i class="bi bi-chevron-down ms-auto nav-toggle"></i>
            </a>
            <ul class="nav-submenu">
                @if($user->role === 'superadmin' || $user->role === 'account')
                <li class="nav-item has-submenu {{ request()->routeIs('admin.service.payment') ? 'open' : '' }}">
                    <a href="#" class="nav-link" onclick="toggleSubmenu(event)"><i class="bi bi-wallet2 me-2 text-primary"></i> Account <i class="bi bi-chevron-down ms-auto nav-toggle"></i></a>
                    <ul class="nav-submenu">
                        <li class="nav-item"><a href="{{ route('admin.service.payment') }}" class="nav-link {{ request()->routeIs('admin.service.payment') ? 'active' : '' }}"><i class="bi bi-wallet2 me-2 text-primary"></i> Service Payment</a></li>
                    </ul>
                </li>
                @endif
                <li class="nav-item has-submenu {{ request()->routeIs('admin.support.tickets') ? 'open' : '' }}">
                    <a href="#" class="nav-link" onclick="toggleSubmenu(event)"><i class="bi bi-life-preserver me-2 text-info"></i> Support <i class="bi bi-chevron-down ms-auto nav-toggle"></i></a>
                    <ul class="nav-submenu">
                        <li class="nav-item"><a href="{{ route('admin.support.tickets') }}" class="nav-link {{ request()->routeIs('admin.support.tickets') ? 'active' : '' }}"><i class="bi bi-life-preserver me-2 text-info"></i> Tickets</a></li>
                    </ul>
                </li>
                <li class="nav-item has-submenu {{ request()->routeIs('admin.legal.*') ? 'open' : '' }}">
                    <a href="#" class="nav-link" onclick="toggleSubmenu(event)"><i class="bi bi-shield-check me-2 text-primary"></i> Legal <i class="bi bi-chevron-down ms-auto nav-toggle"></i></a>
                    <ul class="nav-submenu">
                        <li class="nav-item"><a href="{{ route('admin.legal.endusers') }}" class="nav-link {{ request()->routeIs('admin.legal.endusers') ? 'active' : '' }}"><i class="bi bi-person-check-fill me-2 text-primary"></i> User Approvals</a></li>
                    </ul>
                </li>
            </ul>
        </li>

        <!-- Notes -->
        @if($user->role === 'superadmin' || $user->role === 'staff')
        <li class="nav-item has-submenu">
            <a href="#" class="nav-link" onclick="toggleSubmenu(event)"><i class="bi bi-journal-richtext me-2 text-warning"></i> Notes <i class="bi bi-chevron-down ms-auto nav-toggle"></i></a>
            <ul class="nav-submenu">
                <li class="nav-item"><a href="{{ route('admin.enduser.notes') }}" class="nav-link {{ request()->routeIs('admin.enduser.notes') ? 'active' : '' }}"><i class="bi bi-journal-text me-2 text-primary"></i> All Notes</a></li>
                <li class="nav-item"><a href="{{ route('admin.enduser.mynotes') }}" class="nav-link {{ request()->routeIs('admin.enduser.mynotes') ? 'active' : '' }}"><i class="bi bi-pencil-square me-2 text-success"></i> My Notes</a></li>
            </ul>
        </li>
        @endif

        <!-- Activity -->
        <li class="nav-item has-submenu {{ request()->routeIs('admin.login.activity') || request()->routeIs('admin.system.activity') ? 'open' : '' }}">
            <a href="#" class="nav-link" onclick="toggleSubmenu(event)"><i class="bi bi-graph-up-arrow me-2 text-info"></i> Activity <i class="bi bi-chevron-down ms-auto nav-toggle"></i></a>
            <ul class="nav-submenu">
                <li class="nav-item"><a href="{{ route('admin.login.activity') }}" class="nav-link {{ request()->routeIs('admin.login.activity') ? 'active' : '' }}"><i class="bi bi-clock-history me-2 text-success"></i> Login Activity</a></li>
                <li class="nav-item"><a href="{{ route('admin.system.activity') }}" class="nav-link {{ request()->routeIs('admin.system.activity') ? 'active' : '' }}"><i class="bi bi-activity me-2 text-warning"></i> Document Activity</a></li>
            </ul>
        </li>
    @endif

        @if($user->role === 'superadmin')


    <!-- Setup Tools -->
    <li class="nav-item has-submenu">
        <a href="#" class="nav-link" onclick="toggleSubmenu(event)"><i class="bi bi-gear-fill me-2 text-info"></i> Setup Tools <i class="bi bi-chevron-down ms-auto nav-toggle"></i></a>
        <ul class="nav-submenu">
            <li class="nav-item"><a href="{{ route('admin.services.index', 1) }}" class="nav-link {{ request()->routeIs('admin.services.index*') ? 'active' : '' }}"><i class="bi bi-check-circle-fill me-2 text-success"></i> Services</a></li>
            <li class="nav-item"><a href="{{ route('admin.alerts.index') }}" class="nav-link {{ request()->routeIs('admin.alerts.*') ? 'active' : '' }}"><i class="bi bi-megaphone-fill me-2 text-danger"></i> Alerts / News</a></li>
            <li class="nav-item"><a href="{{ route('admin.setup.api-manager') }}" class="nav-link {{ request()->routeIs('admin.setup.api-manager*') ? 'active' : '' }}"><i class="bi bi-cloud-arrow-up-fill me-2 text-primary"></i> API Manager</a></li>
            <li class="nav-item"><a href="{{ route('admin.setup.scheme-manager') }}" class="nav-link {{ request()->routeIs('admin.setup.scheme-manager*') ? 'active' : '' }}"><i class="bi bi-diagram-3-fill me-2 text-warning"></i> Scheme Manager</a></li>
        </ul>
    </li>



    

    <!-- Permissions Menu -->
<li class="nav-item">
    <a href="{{ route('admin.permissions.index') }}" class="nav-link">
        <i class="bi bi-shield-lock me-2"></i>Permissions
    </a>
</li>
    @endif


    


    @if($user->role === 'enduser' )

    <!-- Dashboard -->
    <li class="nav-item">
        <a href="{{ route('enduser.dashboard') }}" class="nav-link {{ request()->routeIs('enduser.dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill me-2 text-primary"></i> <span>Dashboard</span>
        </a>
    </li>
<li class="nav-item has-submenu">
    <a href="#" class="nav-link" onclick="toggleSubmenu(event)">
        <i class="bi bi-gear-fill me-2 text-info"></i> Onboarding 
        <i class="bi bi-chevron-down ms-auto nav-toggle"></i>
    </a>
    <ul class="nav-submenu">
        <li class="nav-item">
            @if(auth()->user()->payment_status === 'paid')
                <a href="{{ route('onboarding.step', 1) }}" 
                   class="nav-link {{ request()->routeIs('onboarding.step', 1) ? 'active' : '' }}">
                    <i class="bi bi-check-circle-fill me-2 text-success"></i> 
                    Complete Onboarding
                </a>
            @else
                <span class="nav-link bg-gray-700/40 text-gray-400 cursor-not-allowed flex items-center rounded">
                    <i class="bi bi-lock-fill me-2 text-gray-400"></i>
                    Complete Onboarding (Locked Until Payment)
                </span>
            @endif
        </li>

        <li class="nav-item">
            <a href="#" class="nav-link {{ request()->routeIs('admin.setup.api-manager*') ? 'active' : '' }}">
                <i class="bi bi-cloud-arrow-up-fill me-2 text-primary"></i>
                Uploaded Documents
            </a>
        </li>
    </ul>
</li>



     @if (\App\Helpers\Myhelper::can('upi_intent'))

    <li class="nav-item has-submenu">
        <a href="#" class="nav-link" onclick="toggleSubmenu(event)"><i class="bi bi-gear-fill me-2 text-info"></i> Services <i class="bi bi-chevron-down ms-auto nav-toggle"></i></a>
        <ul class="nav-submenu">
            
     @if (\App\Helpers\Myhelper::can('upi_intent'))
    <li class="menu-item {{ Request::is('staticqr') ? 'active' : '' }}">
        <a href="#" class="menu-link">
            <div data-i18n="Yes Bank Merchant Collection">UPI Intent</div>
        </a>
    </li>
     @endif
         </ul>
    </li>
         @endif




         @if (\App\Helpers\Myhelper::can('upi_intent_transactions'))

    <li class="nav-item has-submenu">
        <a href="#" class="nav-link" onclick="toggleSubmenu(event)"><i class="bi bi-gear-fill me-2 text-info"></i> Transactions <i class="bi bi-chevron-down ms-auto nav-toggle"></i></a>
        <ul class="nav-submenu">
            
     @if (\App\Helpers\Myhelper::can('upi_intent_transactions'))
    <li class="menu-item {{ Request::is('staticqr') ? 'active' : '' }}">
        <a href="#" class="menu-link">
            <div data-i18n="Yes Bank Merchant Collection">UPI Intent Transactions</div>
        </a>
    </li>
     @endif
         </ul>
    </li>
         @endif




    @endif

</div>


@if(!empty($showTimeline) && $showTimeline)
<!-- Timeline -->
<div class="timeline-wrapper">
  <div class="timeline">
    @foreach($steps as $step => $title)
      <div class="timeline-step-wrapper">
        <a href="{{ route('onboarding.step', $step) }}" class="timeline-step">
          <!-- Circle -->
          <div class="timeline-circle
            @if($step < $currentStep) completed
            @elseif($step == $currentStep) current
            @else upcoming @endif">
            @if($step < $currentStep)
              <i class="bi bi-check-lg"></i>
            @else
              {{ $step }}
            @endif
          </div>

          <!-- Label -->
          <span class="timeline-label
            @if($step == $currentStep) current
            @elseif($step < $currentStep) completed
            @else upcoming @endif">
            {{ $title }}
          </span>
        </a>

        <!-- Connector -->
        @if($step != count($steps))
          <div class="timeline-line
            @if($step < $currentStep) completed
            @else upcoming @endif"></div>
        @endif
      </div>
    @endforeach
  </div>
</div>

@endif

<!-- ====== Main Content ====== -->
<div class="content">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')

    <div class="mt-4">
        <a href="{{ url()->previous() }}" class="btn btn-outline-primary d-inline-flex align-items-center"><i class="bi bi-arrow-left me-2"></i> Back</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>feather.replace()</script>
<script>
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
