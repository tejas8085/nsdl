@extends('layouts.services')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-lg">
    <h1 class="text-3xl font-bold text-indigo-700 mb-6">Your Services</h1>

    @if($assignedServices->isEmpty())
        <p class="text-gray-500">No services assigned yet.</p>
    @else
        <ul class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($assignedServices as $service)
                <li class="bg-indigo-50 p-4 rounded-lg text-indigo-700 font-semibold shadow hover:shadow-md transition">
                    {{ $service->name }}
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
