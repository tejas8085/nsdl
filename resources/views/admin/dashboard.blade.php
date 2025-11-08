@extends('layouts.app')
@section('content')

<style>
    /* Container styling */
    .dashboard-container {
        padding: 2rem;
        background-color: #f8fafc;
        min-height: 100vh;
        font-family: 'Inter', sans-serif;
        color: #0f172a;
    }

    /* Header styles */
    .dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .dashboard-header h2 {
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0;
        flex-grow: 1;
    }

    /* Button styles */
    .btn-primary-custom {
        background: linear-gradient(to right, #6366f1, #2563eb);
        color: white;
        padding: 0.5rem 1.25rem;
        border-radius: 0.625rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        font-weight: 600;
        border: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        text-decoration: none;
        display: inline-block;
        white-space: nowrap;
    }
    .btn-primary-custom:hover,
    .btn-primary-custom:focus {
        transform: scale(1.05);
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        outline: none;
        color: #fff;
        text-decoration: none;
    }

    /* Filters form */
    #filtersForm {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 1.25rem;
    }
    #filtersForm input[type="text"],
    #filtersForm select {
        padding: 0.5rem 0.75rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.625rem;
        outline: none;
        font-size: 1rem;
        width: 280px;
        transition: box-shadow 0.2s ease;
    }
    #filtersForm input[type="text"]:focus,
    #filtersForm select:focus {
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
    }
    #filtersForm button[type="submit"] {
        background-color: #4f46e5;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 0.625rem;
        border: none;
        font-weight: 600;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        cursor: pointer;
        transition: background-color 0.2s ease, box-shadow 0.2s ease;
        white-space: nowrap;
    }
    #filtersForm button[type="submit"]:hover,
    #filtersForm button[type="submit"]:focus {
        background-color: #4338ca;
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        outline: none;
    }

    /* Suggestion box */
    #suggestBox {
        display: none;
        position: absolute;
        top: 44px;
        left: 0;
        right: 0;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 0.625rem;
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        z-index: 30;
        max-height: 280px;
        overflow-y: auto;
    }
    #suggestBox .s-item {
        padding: 0.6rem 0.75rem;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }
    #suggestBox .s-item:last-child {
        border-bottom: none;
    }
    #suggestBox .s-item:hover,
    #suggestBox .s-item:focus {
        background-color: #e0e7ff;
        outline: none;
    }
    #suggestBox .s-item div:first-child {
        font-weight: 600;
        color: #0f172a;
    }
    #suggestBox .s-item div:last-child {
        font-size: 0.75rem;
        color: #475569;
    }

    /* Table container */
    .table-responsive-custom {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 0.875rem;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.04);
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }
    thead {
        background-color: #f1f5f9;
    }
    th, td {
        padding: 0.75rem 1rem;
        text-align: left;
        color: #334155;
        font-size: 0.8125rem;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    th {
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }
    tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Pagination wrapper */
    .pagination-wrapper {
        margin-top: 1.5rem;
        padding: 0 1.5rem;
    }

    /* Responsive tweaks */
    @media (max-width: 992px) {
        #filtersForm input[type="text"] {
            width: 100%;
        }
        #filtersForm select {
            width: 150px;
        }
        .dashboard-header h2 {
            font-size: 1.5rem;
        }
    }
    @media (max-width: 576px) {
        #filtersForm {
            flex-direction: column;
            align-items: stretch;
        }
        #filtersForm select,
        #filtersForm button[type="submit"] {
            width: 100%;
        }
        .dashboard-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Header -->
<div class="flex flex-wrap items-center justify-between gap-4 mb-8 border-b border-gray-200 pb-4">
    <!-- Left: Icon + Title -->
    <div class="flex items-center gap-3">
        <div class="p-2.5 bg-blue-100 text-blue-600 rounded-xl shadow-sm">
            <!-- Modern Users Icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M17 20h5V8H2v12h5m10 0V10m0 10H7m0 0V10m0 10h10" />
            </svg>
        </div>
        <h2 class="text-2xl font-semibold text-gray-800 tracking-tight">
            All Clients
        </h2>
    </div>

    <!-- Right: Action Buttons -->
    <div class="flex items-center gap-3">
        <!-- Add New User -->
        <a href="{{ route('admin.register') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg shadow hover:bg-blue-700 focus:ring-2 focus:ring-blue-400 focus:outline-none transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 4v16m8-8H4" />
            </svg>
            Add New User
        </a>

        <!-- Export to Excel -->
        <a href="{{ route('admin.export.endusers') }}"
           class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg shadow hover:bg-green-700 focus:ring-2 focus:ring-green-400 focus:outline-none transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 4v16h16V4H4zm8 8v8m-4-4h8" />
            </svg>
            Export to Excel
        </a>
    </div>
</div>




<style>
@keyframes fade-in {
  from { opacity: 0; transform: translateY(-6px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
  animation: fade-in 0.4s ease-out;
}
</style>


   <!-- 🔍 Search + Sort -->
<form id="filtersForm"
      method="GET"
      action="{{ route('admin.dashboard') }}"
      role="search"
      aria-label="User filters form"
      style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">

    <!-- Search Box -->
    <div style="position: relative; flex-grow: 1; max-width: 280px;">
        <input id="searchInput"
               type="search"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search by Name or Mobile Number"
               aria-autocomplete="list"
               aria-controls="suggestBox"
               aria-haspopup="listbox"
               aria-expanded="false"
               style="width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px;" />
        <div id="suggestBox" role="listbox" aria-label="Search suggestions"></div>
    </div>

    <!-- Sort Dropdown -->
<select id="sortSelect"
        name="sort"
        aria-label="Sort users"
        style="padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px;">
    <option value="latest" {{ (request('sort','latest')==='latest') ? 'selected' : '' }}>Latest First</option>
    <option value="oldest" {{ request('sort')==='oldest' ? 'selected' : '' }}>Oldest First</option>
    <option value="unpaid" {{ request('sort')==='unpaid' ? 'selected' : '' }}>Unpaid Users</option>
    <option value="not_started" {{ request('sort')==='not_started' ? 'selected' : '' }}>Not Started Onboarding</option>
    <option value="no_rm" {{ request('sort')==='no_rm' ? 'selected' : '' }}>No RM Assigned</option>
</select>


    <!-- Search Button -->
    <button type="submit"
            aria-label="Search users"
            style="padding: 8px 16px; background-color: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
        Search
    </button>
</form>
 
    @auth
    @if(Auth::user()->role === 'superadmin')
        <div style="margin-bottom:10px; font-size:13px;">
            <span style="display:inline-block; width:12px; height:12px; background:#fee2e2; border-radius:3px; margin-right:4px;"></span>
            <span>Unpaid Users</span>
            &nbsp;&nbsp;
            <span style="display:inline-block; width:12px; height:12px; background:#dbeafe; border-radius:3px; margin-right:4px;"></span>
            <span>Not Started Onboarding</span>
            &nbsp;&nbsp;
            <span style="display:inline-block; width:12px; height:12px; background:#fef9c3; border-radius:3px; margin-right:4px;"></span>
            <span>No RM Assigned</span>
        </div>
    @endif
@endauth


    <!-- Table -->
    <div class="table-responsive-custom" role="region" aria-live="polite" aria-label="Users list">
        <table>
            <thead>
    <tr>
        <th scope="col">Sr. No.</th>
        <th scope="col">Regional Manager</th>
        <th scope="col">KYC Executive</th>
        <th scope="col">Company Code</th>
        <th scope="col">Company Name</th>

        @if(in_array(auth()->user()->role, ['superadmin', 'reseller']))
            <th scope="col">KYC Status</th>
            <th scope="col">Email</th>
            <th scope="col">Mobile</th>

            @if(auth()->user()->role === 'superadmin')
                <th scope="col">Parent</th>
            @endif

            <th scope="col">Created At</th>
        @endif

        <th scope="col">Actions</th>
    </tr>
</thead>
    <tbody id="endusersRows" style="border-top:1px solid #e2e8f0;">
                @if(in_array(auth()->user()->role, ['superadmin', 'reseller']))
                    @include('admin.partials.endusers_rows', ['endusers' => $endusers])
                @else
                    @include('admin.partials.endusers_rows', ['endusers' => $endusers])
                @endif
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-wrapper">
        {{ $endusers->links() }}
    </div>
</div>


<!-- Service modal (simple) -->
<div id="serviceModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:9999; align-items:center; justify-content:center;">
    <div style="width:520px; max-width:95%; background:#fff; padding:18px; border-radius:8px; box-shadow:0 10px 40px rgba(0,0,0,.2);">
        <h3 style="margin:0 0 12px">Assign Services</h3>
        <form id="serviceForm">
            @csrf
            <input type="hidden" name="user_id" id="serviceUserId" value="">
            <div id="serviceList" style="max-height:300px; overflow:auto; margin-bottom:12px;">
                @foreach(\App\Models\Service::where('active', true)->get() as $service)
                    <label style="display:block; margin-bottom:6px;">
                        <input type="checkbox" name="services[]" value="{{ $service->id }}" data-slug="{{ $service->slug }}" />
                        {{ $service->name }} <small style="color:#64748b;"> — {{ $service->description }}</small>
                    </label>
                @endforeach
            </div>
            <div style="text-align:right;">
                <button type="button" id="serviceCancel" style="margin-right:8px;">Cancel</button>
                <button type="submit" style="background:#16a34a; color:#fff; padding:8px 14px; border-radius:6px;">Save & Approve</button>
            </div>
        </form>
    </div>
</div>


<script>
    (function () {
        const searchInput = document.getElementById('searchInput');
        const sortSelect = document.getElementById('sortSelect');
        const suggestBox = document.getElementById('suggestBox');
        const rowsBody = document.getElementById('endusersRows');

        const debounce = (fn, ms = 250) => {
            let timeout;
            return (...args) => {
                clearTimeout(timeout);
                timeout = setTimeout(() => fn(...args), ms);
            };
        };

        function renderSuggest(items) {
    if (!items.length) {
        suggestBox.style.display = 'none';
        suggestBox.innerHTML = '';
        searchInput.setAttribute('aria-expanded', 'false');
        return;
    }

    // Build suggestion list with only name + when
    suggestBox.innerHTML = items.map(i => `
        <div class="s-item" role="option" tabindex="0" data-id="${i.id}" data-name="${i.name}">
            <div style="font-weight:600;color:#0f172a;">${i.name || 'N/A'}</div>
            <div style="font-size: 0.75rem; color: #475569;">${i.when || ''}</div>
        </div>
    `).join('');

    suggestBox.style.display = 'block';
    searchInput.setAttribute('aria-expanded', 'true');

    // Bind click and keydown events
    Array.from(suggestBox.querySelectorAll('.s-item')).forEach(el => {
        el.addEventListener('click', () => {
            // fill the input with the selected name
            searchInput.value = el.getAttribute('data-name') || '';
            suggestBox.style.display = 'none';
            searchInput.setAttribute('aria-expanded', 'false');
            updateTable(); // your function to update results
        });
        el.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                el.click();
            }
        });
    });
}

        const fetchSuggest = debounce(async function () {
            const q = searchInput.value.trim();
            if (q.length < 2) {
                suggestBox.style.display = 'none';
                searchInput.setAttribute('aria-expanded', 'false');
                return;
            }
            try {
                const url = new URL("{{ route('admin.suggest') }}", window.location.origin);
                url.searchParams.set('q', q);
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const data = await res.json();
                renderSuggest(data.items || []);
            } catch (e) {
                suggestBox.style.display = 'none';
                searchInput.setAttribute('aria-expanded', 'false');
            }
        }, 200);

        const updateTable = debounce(async function () {
            const params = new URLSearchParams({
                search: searchInput.value.trim(),
                sort: sortSelect.value
            });
            const url = "{{ route('admin.table') }}?" + params.toString();
            try {
                const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const data = await res.json();
                rowsBody.innerHTML = data.html || '';
                const pageUrl = "{{ route('admin.dashboard') }}?" + params.toString();
                window.history.replaceState({}, '', pageUrl);
            } catch (e) {
                // silently ignore
            }
        }, 250);

        searchInput.addEventListener('input', () => { fetchSuggest(); updateTable(); });
        searchInput.addEventListener('focus', fetchSuggest);
        document.addEventListener('click', (e) => {
            if (!suggestBox.contains(e.target) && e.target !== searchInput) {
                suggestBox.style.display = 'none';
                searchInput.setAttribute('aria-expanded', 'false');
            }
        });
        sortSelect.addEventListener('change', updateTable);
    })();

    



    document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('serviceModal');
    const form = document.getElementById('serviceForm');
    const userIdInput = document.getElementById('serviceUserId');
    const cancelBtn = document.getElementById('serviceCancel');

    document.querySelectorAll('.btn-approve').forEach(btn => {
        btn.addEventListener('click', () => {
            const userId = btn.dataset.userId;
            userIdInput.value = userId;

            // uncheck all checkboxes first
            modal.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);

            // Optional: pre-check currently assigned services via fetch
            fetch(`{{ url('admin/user-services') }}/${userId}`, { headers: { 'X-Requested-With':'XMLHttpRequest' }})
                .then(res => res.json())
                .then(data => {
                    if (data.service_ids) {
                        data.service_ids.forEach(id => {
                            const cb = modal.querySelector('input[type="checkbox"][value="'+id+'"]');
                            if (cb) cb.checked = true;
                        });
                    }
                }).catch(()=>{ /* ignore */ })
                .finally(()=> modal.style.display = 'flex');
        });
    });

    cancelBtn.addEventListener('click', () => modal.style.display = 'none');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(form);

        try {
            const res = await fetch("{{ route('admin.approve.with.services') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: fd
            });

            const data = await res.json();
            if (res.ok && data.success) {
                alert(data.message || 'Saved.');
                modal.style.display = 'none';
                // refresh row or whole page
                window.location.reload();
            } else {
                alert(data.message || 'Failed. Check console.');
                console.error(data);
            }
        } catch (err) {
            console.error(err);
            alert('Network error. See console.');
        }
    });
});

</script>

@endsection
