<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documents Approval</title>
    {{-- Tailwind CDN or your CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

<div class="dashboard-container max-w-6xl mx-auto px-4 py-6">
    <!-- Header -->
    <div class="dashboard-header flex items-center justify-between mb-4">
        <h2 class="text-2xl font-bold">Documents Approval</h2>
    </div>

    <!-- Search + Sort -->
    <form id="filtersForm" method="GET" action="{{ route('staff.dashboard') }}"
          class="flex flex-wrap gap-3 mb-5">
        <div class="relative flex-grow max-w-xs">
            <input id="searchInput" type="search" name="search" value="{{ request('search') }}"
                   placeholder="Search by client name"
                   aria-autocomplete="list" aria-controls="suggestBox"
                   aria-haspopup="listbox" aria-expanded="false"
                   class="w-full border rounded-lg px-3 py-2" />
            <div id="suggestBox" role="listbox" aria-label="Search suggestions"
                 class="absolute z-10 bg-white shadow rounded w-full hidden"></div>
        </div>
        <select id="sortSelect" name="sort" aria-label="Sort docs"
                class="border rounded-lg px-3 py-2">
            <option value="latest" {{ (request('sort','latest')==='latest') ? 'selected' : '' }}>Latest First</option>
            <option value="oldest" {{ request('sort')==='oldest' ? 'selected' : '' }}>Oldest First</option>
        </select>
        <button type="submit" aria-label="Search docs"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Search
        </button>
    </form>

    <!-- Table -->
    <div class="table-responsive-custom overflow-x-auto border rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-600">#</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Name</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Status</th>
                    <th scope="col" class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody id="docsRows" class="divide-y divide-gray-100">
                @foreach($endusers as $index => $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                        <td class="px-4 py-2 font-medium text-gray-800">{{ $user->name }}</td>
                        <td class="px-4 py-2">
                            <span class="inline-block px-2 py-1 text-xs rounded-full
                                {{ ($user->endUserOnboarding->status ?? 'pending')=='approved'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($user->endUserOnboarding->status ?? 'pending') }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <a href="{{ route('staff.enduser.response',$user->id) }}"
                               class="inline-flex items-center px-3 py-1 text-sm font-medium text-blue-600 bg-blue-50 rounded hover:bg-blue-100">
                                View Docs
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-wrapper mt-4">
        {{ $endusers->links() }}
    </div>
</div>

<script>
(function(){
    const searchInput=document.getElementById('searchInput');
    const sortSelect=document.getElementById('sortSelect');
    const suggestBox=document.getElementById('suggestBox');
    const rowsBody=document.getElementById('docsRows');

    const debounce=(fn,ms=250)=>{let t;return(...a)=>{clearTimeout(t);t=setTimeout(()=>fn(...a),ms)}};  

    function renderSuggest(items){
        if(!items.length){suggestBox.classList.add('hidden');searchInput.setAttribute('aria-expanded','false');return;}
        suggestBox.innerHTML=items.map(i=>`
            <div class="s-item px-3 py-1 hover:bg-gray-100 cursor-pointer" role="option" tabindex="0" data-name="${i.client_name}">
                <div>${i.client_name}</div>
                <div class="text-xs text-gray-500">${i.status}</div>
            </div>
        `).join('');
        suggestBox.classList.remove('hidden');
        searchInput.setAttribute('aria-expanded','true');

        Array.from(suggestBox.querySelectorAll('.s-item')).forEach(el=>{
            el.addEventListener('click',()=>{
                searchInput.value=el.getAttribute('data-name')||'';
                suggestBox.classList.add('hidden');
                searchInput.setAttribute('aria-expanded','false');
                updateTable();
            });
        });
    }

    const fetchSuggest=debounce(async function(){
        const q=searchInput.value.trim();
        if(q.length<2){suggestBox.classList.add('hidden');searchInput.setAttribute('aria-expanded','false');return;}
        const url=new URL("{{ route('staff.suggest') }}",window.location.origin);
        url.searchParams.set('q',q);
        const res=await fetch(url,{headers:{'X-Requested-With':'XMLHttpRequest'}});
        const data=await res.json();
        renderSuggest(data.items||[]);
    },200);

    const updateTable=debounce(async function(){
        const params=new URLSearchParams({search:searchInput.value.trim(),sort:sortSelect.value});
        const url="{{ route('staff.table') }}?"+params.toString();
        const res=await fetch(url,{headers:{'X-Requested-With':'XMLHttpRequest'}});
        const data=await res.json();
        rowsBody.innerHTML=data.html||'';
        const pageUrl="{{ route('staff.dashboard') }}?"+params.toString();
        window.history.replaceState({},'',pageUrl);
    },250);

    searchInput.addEventListener('input',()=>{fetchSuggest();updateTable();});
    searchInput.addEventListener('focus',fetchSuggest);
    document.addEventListener('click',e=>{
        if(!suggestBox.contains(e.target)&&e.target!==searchInput){
            suggestBox.classList.add('hidden');
            searchInput.setAttribute('aria-expanded','false');
        }
    });
    sortSelect.addEventListener('change',updateTable);
})();
</script>
</body>
</html>
