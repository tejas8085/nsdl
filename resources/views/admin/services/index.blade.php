@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl shadow mb-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">All Services</h1>
        <a href="{{ route('admin.services.create') }}" class="bg-black text-white px-4 py-2 rounded hover:bg-blue">Add Service</a>
    </div>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full bg-white shadow rounded overflow-hidden">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2">ID</th>
                <th class="px-4 py-2">Name</th>
                <th class="px-4 py-2">Slug</th>
                <th class="px-4 py-2">Description</th>
                <th class="px-4 py-2">Active</th>
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-2">{{ $service->id }}</td>
                <td class="px-4 py-2">{{ $service->name }}</td>
                <td class="px-4 py-2">{{ $service->slug }}</td>
                <td class="px-4 py-2">{{ $service->description }}</td>
                <td class="px-4 py-2">{{ $service->active ? 'Yes' : 'No' }}</td>
                <td class="px-4 py-2 flex space-x-2">
                    <a href="{{ route('admin.services.edit', $service->id) }}" class="text-blue-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
