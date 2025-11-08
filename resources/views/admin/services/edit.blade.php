@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Edit Service</h2>

    <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Main service --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Service Name</label>
            <input type="text" name="name" value="{{ old('name', $service->name) }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Description</label>
            <textarea name="description" class="w-full border rounded p-2">{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Monthly Price</label>
            <input type="number" step="0.01" name="monthly_price" value="{{ old('monthly_price', $service->monthly_price) }}" class="w-full border rounded p-2">
        </div>

        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="active" value="1" class="mr-2" {{ $service->active ? 'checked' : '' }}>
                Active
            </label>
        </div>

        {{-- Subservices --}}
        @if($service->children->count())
            <h3 class="text-xl font-bold mt-10 mb-4">Sub-Services</h3>
            @foreach($service->children as $i => $child)
                <div class="border rounded p-4 mb-6 bg-gray-50">
                    <input type="hidden" name="children[{{ $i }}][id]" value="{{ $child->id }}">
                    <label class="font-semibold">Sub-service Name</label>
                    <input type="text" name="children[{{ $i }}][name]" value="{{ $child->name }}" class="w-full border rounded p-2 mb-2">
                    <label>Description</label>
                    <input type="text" name="children[{{ $i }}][description]" value="{{ $child->description }}" class="w-full border rounded p-2 mb-2">
                    <label>Monthly Price</label>
                    <input type="number" step="0.01" name="children[{{ $i }}][monthly_price]" value="{{ $child->monthly_price }}" class="w-full border rounded p-2 mb-2">

                    {{-- Providers for this subservice --}}
                    @foreach($child->providers as $j => $prov)
                        <div class="border rounded p-3 mb-3 bg-white">
                            <input type="hidden" name="children[{{ $i }}][providers][{{ $j }}][id]" value="{{ $prov->id }}">
                            <label>Provider Name</label>
                            <input type="text" name="children[{{ $i }}][providers][{{ $j }}][name]" value="{{ $prov->name }}" class="w-full border rounded p-2 mb-2">
                            <label>Monthly Price</label>
                            <input type="number" step="0.01" name="children[{{ $i }}][providers][{{ $j }}][monthly_price]" value="{{ $prov->monthly_price }}" class="w-full border rounded p-2 mb-2">

                            {{-- Circles for this provider --}}
                            @foreach($prov->circles as $k => $circle)
                                <div class="border rounded p-2 mb-2 bg-gray-100">
                                    <input type="hidden" name="children[{{ $i }}][providers][{{ $j }}][circles][{{ $k }}][id]" value="{{ $circle->id }}">
                                    <label>Circle Name</label>
                                    <input type="text" name="children[{{ $i }}][providers][{{ $j }}][circles][{{ $k }}][name]" value="{{ $circle->name }}" class="w-full border rounded p-2 mb-2">
                                    <label>Monthly Price</label>
                                    <input type="number" step="0.01" name="children[{{ $i }}][providers][{{ $j }}][circles][{{ $k }}][monthly_price]" value="{{ $circle->monthly_price }}" class="w-full border rounded p-2 mb-2">

                                    {{-- Slabs for this circle --}}
                                    @foreach($circle->slabs as $l => $slab)
                                        <div class="grid grid-cols-4 gap-2 mb-2">
                                            <input type="hidden" name="children[{{ $i }}][providers][{{ $j }}][circles][{{ $k }}][slabs][{{ $l }}][id]" value="{{ $slab->id }}">
                                            <input type="number" name="children[{{ $i }}][providers][{{ $j }}][circles][{{ $k }}][slabs][{{ $l }}][min]" value="{{ $slab->min }}" placeholder="Min" class="border rounded p-2">
                                            <input type="number" name="children[{{ $i }}][providers][{{ $j }}][circles][{{ $k }}][slabs][{{ $l }}][max]" value="{{ $slab->max }}" placeholder="Max" class="border rounded p-2">
                                            <input type="text" name="children[{{ $i }}][providers][{{ $j }}][circles][{{ $k }}][slabs][{{ $l }}][type]" value="{{ $slab->type }}" placeholder="Type" class="border rounded p-2">
                                            <input type="number" step="0.01" name="children[{{ $i }}][providers][{{ $j }}][circles][{{ $k }}][slabs][{{ $l }}][value]" value="{{ $slab->value }}" placeholder="Value" class="border rounded p-2">
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endforeach
        @endif

        {{-- Providers directly under main service --}}
        @if($service->providers->count())
            <h3 class="text-xl font-bold mt-10 mb-4">Main Service Providers</h3>
            @foreach($service->providers as $j => $prov)
                <div class="border rounded p-3 mb-3 bg-white">
                    <input type="hidden" name="providers[{{ $j }}][id]" value="{{ $prov->id }}">
                    <label>Provider Name</label>
                    <input type="text" name="providers[{{ $j }}][name]" value="{{ $prov->name }}" class="w-full border rounded p-2 mb-2">
                    <label>Monthly Price</label>
                    <input type="number" step="0.01" name="providers[{{ $j }}][monthly_price]" value="{{ $prov->monthly_price }}" class="w-full border rounded p-2 mb-2">
                    {{-- circles etc. here if needed --}}
                </div>
            @endforeach
        @endif

        <div class="mt-6">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded">Update Service</button>
        </div>
    </form>
</div>
@endsection
