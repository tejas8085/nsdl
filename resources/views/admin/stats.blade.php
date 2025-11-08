@extends('layouts.app')
@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

:root {
  --bg: #f4f6fb;
  --card-bg: #ffffff;
  --primary: #0d6efd;
  --secondary: #6c757d;
  --danger: #dc3545;
  --success: #20c997;
  --text-dark: #1b1f3b;
  --text-light: #5a6e8c;
  --shadow-sm: 0 4px 12px rgba(0,0,0,0.06);
  --shadow-lg: 0 12px 30px rgba(0,0,0,0.10);
}

body, .container-fluid { font-family: 'Inter', sans-serif; background-color: var(--bg); color: var(--text-dark); line-height: 1.6; }

h2 { font-weight: 700; color: var(--text-dark); margin-bottom: 1.5rem; letter-spacing: .5px; display: flex; align-items: center; gap: .5rem; }

.card { border-radius: 16px; background: var(--card-bg); box-shadow: var(--shadow-sm); transition: transform .3s ease, box-shadow .3s ease; cursor: default; padding: 2rem 1.5rem; }
.card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
.card h6 { font-weight: 600; font-size: .85rem; color: var(--text-light); text-transform: uppercase; letter-spacing: .08em; margin-bottom: .5rem; }
.card h3 { font-weight: 700; font-size: 2.6rem; line-height: 1; margin: 0; }

.stats-resellers h3 { color: var(--primary); }
.stats-staff h3     { color: var(--danger); }
.stats-endusers h3  { color: var(--success); }

.card .list-group { border-radius: 12px; overflow: hidden; transition: max-height 0.5s ease; }
.card .list-group-item { background-color: #f8f9fa; border: none; border-bottom: 1px solid #e9ecef; padding: .75rem 1rem; font-size: .95rem; }
.card .list-group-item:last-child { border-bottom: none; }
.card .list-group-item strong { color: var(--text-dark); }
.card .list-group-item em { color: var(--primary); font-style: normal; font-weight: 600; }

.chart-container { background: var(--card-bg); border-radius: 16px; padding: 2rem 1.5rem; box-shadow: var(--shadow-sm); }
.chart-container h5 { font-weight: 700; color: var(--text-dark); margin-bottom: 1.25rem; }

@media (max-width: 767.98px) { .card h3 { font-size: 2rem; } .card { padding: 1.5rem; } }
</style>

<div class="container-fluid py-4">
    <h2>📊 Dashboard Stats</h2>

    <!-- Role-Based Stats -->
    <div class="row g-3 text-center">
        @if(auth()->user()->role === 'superadmin')
            <div class="col-12 col-md-4">
                <a href="{{ route('admin.resellers.index') }}" style="text-decoration:none; color:inherit;">
                    <div class="card p-4 stats-resellers">
                        <h6>Total Resellers</h6>
                        <h3><span class="counter" data-target="{{ $totalResellers }}">0</span></h3>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-4">
                <a href="{{ route('admin.staff.index') }}" style="text-decoration:none; color:inherit;">
                    <div class="card p-4 stats-staff">
                        <h6>Total Staff</h6>
                        <h3><span class="counter" data-target="{{ $totalStaff }}">0</span></h3>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-4">
                <a href="{{ route('admin.dashboard') }}" style="text-decoration:none; color:inherit;">
                    <div class="card p-4 stats-endusers">
                        <h6>Total End Users</h6>
                        <h3><span class="counter" data-target="{{ $totalEndUsers }}">0</span></h3>
                    </div>
                </a>
            </div>
        @elseif(auth()->user()->role === 'reseller')
            <div class="col-12 col-md-4 mx-auto">
                <a href="{{ route('admin.dashboard') }}" style="text-decoration:none; color:inherit;">
                    <div class="card p-4 stats-endusers">
                        <h6>Total End Users</h6>
                        <h3><span class="counter" data-target="{{ $totalEndUsers }}">0</span></h3>
                    </div>
                </a>
            </div>
        @elseif(auth()->user()->role === 'staff')
            <div class="col-12 col-md-4 mx-auto">
                <a href="{{ route('admin.dashboard') }}" style="text-decoration:none; color:inherit;">
                    <div class="card p-4 stats-endusers">
                        <h6>Total End Users</h6>
                        <h3><span class="counter" data-target="{{ $totalEndUsers }}">0</span></h3>
                    </div>
                </a>
            </div>

    @elseif(auth()->user()->role === 'superadmin' || auth()->user()->role === 'legal')
        <div class="col-12 col-md-4 mx-auto">
            <div class="card p-4 stats-endusers">
                <h6>Pending Users</h6>
                <h3><span class="counter">0</span></h3>
            </div>
        </div>
    @elseif(auth()->user()->role === 'superadmin' || auth()->user()->role === 'support')
    <div class="col-12 col-md-4 mx-auto">
        <a href="{{ route('admin.support.tickets') }}" style="text-decoration:none; color:inherit;">
            <div class="card p-4 stats-endusers">
                <h6>Total Tickets</h6>
                <h3><span class="counter" data-target="{{ $totalTickets }}">0</span></h3>
            </div>
        </a>
    </div>

    @elseif(auth()->user()->role === 'superadmin' || auth()->user()->role === 'account')
        <div class="col-12 col-md-4 mx-auto">
            <div class="card p-4 stats-endusers">
                <h6>Account Dashboard</h6>
                <h3><span class="counter" data-target="{{ $totalEndUsers ?? 0 }}">0</span></h3>
            </div>
        </div>
    @else
            <div class="col-12">
                <div class="alert alert-danger text-center">
                    🛑 You are not authorized to view these stats.
                </div>
            </div>
        @endif
    </div>

    <!-- Recent Document ReUploads -->
    @if(auth()->user()->role !== 'enduser')
    <div class="card mt-4">
        <h6 class="mb-3">Recent Document ReUploads</h6>

        {{-- all notifications rendered, but container clipped --}}
        <ul id="notificationList" class="list-group overflow-hidden" style="max-height: 10rem;">
            @foreach($allNotifications as $n)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>
                        <strong>{{ $n->data['user_name'] }}</strong>
                        re-uploaded <em>{{ $n->data['document_type'] }}</em>
                    </span>
                    <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                </li>
            @endforeach
        </ul>

        @if($allNotifications->count() > 5)
            <div class="mt-2 text-center">
                <button id="toggleNotifications" class="bg-blue-600 text-white px-4 py-1 rounded hover:bg-blue-700 transition-colors">
                    View All
                </button>
            </div>
        @endif
    </div>

    <script>
        const toggleBtn = document.getElementById('toggleNotifications');
        const notificationList = document.getElementById('notificationList');
        let expanded = false;

        if(toggleBtn){
            toggleBtn.addEventListener('click', () => {
                if(expanded){
                    notificationList.style.maxHeight = '10rem';
                    toggleBtn.innerText = 'View All';
                } else {
                    notificationList.style.maxHeight = notificationList.scrollHeight + 'px';
                    toggleBtn.innerText = 'Collapse';
                }
                expanded = !expanded;
            });
        }
    </script>
    @endif

    <!-- Static Stats -->
    @if(auth()->user()->role === 'superadmin' || auth()->user()->role === 'reseller')
    <div class="row g-3 mt-4 text-center">
        <div class="col-6 col-md-3">
            <div class="card p-4">
                <h6>Today's Sales</h6>
                <h3><span class="counter" data-target="0">₹0</span></h3>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-4">
                <h6>Total Commission</h6>
                <h3><span class="counter" data-target="0">₹0</span></h3>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-4">
                <h6>Total GST</h6>
                <h3><span class="counter" data-target="0">₹0</span></h3>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card p-4">
                <h6>Success Rate</h6>
                <h3><span class="counter" data-target="100">0</span>%</h3>
            </div>
        </div>
    </div>

    <div class="chart-container mt-5 shadow-sm">
        <h5>📈 Transaction Volume (Last 7 Days)</h5>
        <canvas id="transactionsChart" height="120"></canvas>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Counter Animation
    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            let count = +counter.innerText.replace(/[^\d]/g, '');
            const increment = target / 60;

            if(count < target) {
                counter.innerText = Math.ceil(count + increment).toLocaleString('en-IN');
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target.toLocaleString('en-IN');
            }
        };
        updateCount();
    });

    // Chart
    const ctx = document.getElementById('transactionsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
            datasets: [
                { label: 'Transactions', data: [120,190,300,250,200,300,400], borderColor:'#0d6efd', backgroundColor:'rgba(13,110,253,0.15)', tension:0.4, fill:true, pointRadius:5, pointHoverRadius:7, borderWidth:3 },
                { label: 'Amount (₹)', data: [5000,8000,6000,9000,12000,10000,15000], borderColor:'#198754', backgroundColor:'rgba(25,135,84,0.15)', tension:0.4, fill:true, pointRadius:5, pointHoverRadius:7, borderWidth:3 }
            ]
        },
        options:{
            responsive:true,
            animation:{duration:1200, easing:'easeOutQuart'},
            plugins:{legend:{position:'top', labels:{font:{weight:'600', size:14}, color:'#1c2b4a'}},
                     tooltip:{enabled:true, mode:'nearest', intersect:false,
                              backgroundColor:'#fff', titleColor:'#000', bodyColor:'#444', borderColor:'#ddd', borderWidth:1}},
            scales:{y:{beginAtZero:true, ticks:{color:'#4e5d78', font:{size:12}}, grid:{color:'#f0f2f5'}},
                    x:{ticks:{color:'#4e5d78', font:{size:12}}, grid:{color:'#f0f2f5'}}}
        }
    });
</script>
@endsection
