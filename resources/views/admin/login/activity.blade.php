@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h2 class="text-2xl font-semibold mb-6">Login Activity</h2>

    <!-- Filter Form -->
    <form method="GET" class="flex flex-col gap-4 mb-6 border p-4 rounded-lg shadow-md bg-white">
        <div class="flex flex-wrap items-center gap-8">
            <!-- Date Picker -->
            <div class="flex flex-col">
                <label for="date" class="mb-1 text-sm font-medium text-gray-700">Select Date:</label>
                <input type="date" name="date" id="date" class="border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-400" value="{{ $date }}">
            </div>

            <!-- Roles Checkboxes -->
            <div class="flex flex-col">
                <span class="mb-1 text-sm font-medium text-gray-700">Select Role(s):</span>
                <div class="flex flex-wrap gap-4">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="roles[]" value="all" 
                            {{ empty($selectedRoles) || in_array('all', $selectedRoles) ? 'checked' : '' }} 
                            onclick="toggleAllRoles(this)">
                        <span class="text-gray-700 font-medium">All</span>
                    </label>
                    @foreach($roles as $role)
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="roles[]" value="{{ $role }}" 
                                {{ in_array($role, $selectedRoles ?? []) ? 'checked' : '' }}>
                            <span class="text-gray-700">{{ ucfirst($role) }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2 mt-4 sm:mt-0">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
                <a href="{{ route('admin.login.activity') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Today</a>
            </div>
        </div>
    </form>

    @if($activities->isEmpty())
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded" role="alert">
            No login activity found for the selected date/role(s).
        </div>
    @else
        <!-- Items per page selector -->
        <div class="flex justify-between items-center mb-4">
            <div class="flex items-center gap-2">
                <span>Items per page:</span>
                <form method="GET" id="perPageForm" class="flex items-center gap-2">
                    <input type="hidden" name="date" value="{{ $date }}">
                    @foreach($selectedRoles ?? [] as $role)
                        <input type="hidden" name="roles[]" value="{{ $role }}">
                    @endforeach
                    <select name="per_page" onchange="document.getElementById('perPageForm').submit()" class="border rounded px-2 py-1">
                        @foreach([10, 15, 25, 50, 100] as $count)
                            <option value="{{ $count }}" {{ request('per_page', 15) == $count ? 'selected' : '' }}>{{ $count }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto bg-white rounded shadow-md border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">#</th>
                        <th class="px-4 py-2 text-left">User ID</th>
                        <th class="px-4 py-2 text-left">Name</th>
                        <th class="px-4 py-2 text-left">Role</th>
                        <th class="px-4 py-2 text-left">IP Address</th>
                        <th class="px-4 py-2 text-left">Logged In At</th>
                        <th class="px-4 py-2 text-left">Logged Out At</th>
                        <th class="px-4 py-2 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($activities as $index => $activity)
                        <tr @if($activity->role === 'peon') class="bg-yellow-50" @endif>
                            <td class="px-4 py-2">{{ ($activities->currentPage() - 1) * $activities->perPage() + $index + 1 }}</td>
                            <td class="px-4 py-2">{{ $activity->user_id }}</td>
                            <td class="px-4 py-2">{{ $activity->name }}</td>
                            <td class="px-4 py-2">{{ ucfirst($activity->role) }}</td>
                            <td class="px-4 py-2">{{ $activity->ip_address ?? 'N/A' }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($activity->logged_in_at)->format('d M Y, h:i A') }}</td>
                            <td class="px-4 py-2">
                                @if ($activity->logged_out_at)
                                    {{ \Carbon\Carbon::parse($activity->logged_out_at)->format('d M Y, h:i A') }}
                                @else
                                    <span class="text-gray-500">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-2">
                                @if ($activity->status === 'online')
                                    <span class="inline-block bg-green-600 text-white px-2 py-1 rounded text-sm">Online</span>
                                @else
                                    <span class="inline-block bg-gray-400 text-white px-2 py-1 rounded text-sm">Logged Out</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        <div class="mt-4 flex justify-center">
            {{ $activities->withQueryString()->links('pagination::tailwind') }}
        </div>
    @endif
</div>

<script>
    function toggleAllRoles(allCheckbox) {
        const checkboxes = document.querySelectorAll('input[name="roles[]"]:not([value="all"])');
        if (allCheckbox.checked) {
            checkboxes.forEach(cb => cb.checked = false);
        }
    }

    document.querySelectorAll('input[name="roles[]"]:not([value="all"])').forEach(cb => {
        cb.addEventListener('change', function() {
            if (this.checked) {
                document.querySelector('input[name="roles[]"][value="all"]').checked = false;
            }
        });
    });
</script>
@endsection
