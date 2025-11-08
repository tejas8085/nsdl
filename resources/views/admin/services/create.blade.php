@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Create Main Service</h2>

    <form action="{{ route('admin.services.store') }}" method="POST">
        @csrf

        {{-- Main Service --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Main Service Name</label>
            <input type="text" name="main_service[name]" class="w-full border rounded p-2" required>
        </div>

        {{-- Sub-services wrapper --}}
        <div id="subservices-wrapper" class="mb-4"></div>

        <button type="button" id="add-subservice" class="bg-black-200 px-3 py-1 rounded mt-2">+ Add Sub-Service</button>

        <div class="mt-6">
            <button type="submit" class="bg-black text-white px-6 py-2 rounded">Save Main Service</button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    let subserviceIndex = 0;

    document.getElementById('add-subservice').addEventListener('click', function() {
        const subDiv = document.createElement('div');
        subDiv.classList.add('border', 'p-4', 'mb-4', 'rounded', 'bg-gray-50');
        subDiv.innerHTML = `
            <div class="flex justify-between items-center mb-2">
                <h4 class="font-semibold">Sub-Service ${subserviceIndex + 1}</h4>
                <button type="button" class="remove-subservice bg-red-500 text-white px-2 rounded">×</button>
            </div>

            <div class="mb-2">
                <label class="block mb-1">Sub-Service Name</label>
                <input type="text" name="subservices[${subserviceIndex}][name]" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-2">
                <label class="block mb-1">Sub-Service Description</label>
                <textarea name="subservices[${subserviceIndex}][description]" class="w-full border rounded p-2"></textarea>
            </div>

            <div class="mb-2">
                <label class="block mb-1">Sub-Service Monthly Cost</label>
                <input type="text" name="subservices[${subserviceIndex}][monthly_cost]" class="w-full border rounded p-2">
            </div>

            {{-- Slabs for subservice --}}
            <div class="mb-2">
                <label class="block mb-1 font-semibold">Sub-Service Slabs</label>
                <div class="sub-slabs-wrapper"></div>
                <button type="button" class="add-sub-slab bg-gray-200 px-2 py-1 rounded">+ Add Slab</button>
            </div>

            {{-- Providers for subservice --}}
            <div class="mb-2">
                <label class="block mb-1 font-semibold">Providers</label>
                <div class="sub-providers-wrapper"></div>
                <button type="button" class="add-sub-provider bg-gray-200 px-2 py-1 rounded">+ Add Provider</button>
            </div>
        `;
        document.getElementById('subservices-wrapper').appendChild(subDiv);
        subserviceIndex++;
    });

    // remove subservice
    document.getElementById('subservices-wrapper').addEventListener('click', function(e){
        if(e.target.classList.contains('remove-subservice')){
            e.target.closest('.border').remove();
        }
    });

    // --- Dynamic slabs for each subservice ---
    document.getElementById('subservices-wrapper').addEventListener('click', function(e){
        if(e.target.classList.contains('add-sub-slab')){
            const parentDiv = e.target.closest('.border');
            const wrapper = parentDiv.querySelector('.sub-slabs-wrapper');
            const slabIndex = wrapper.children.length;
            const subIndex = Array.from(document.getElementById('subservices-wrapper').children).indexOf(parentDiv);

            const slabDiv = document.createElement('div');
            slabDiv.classList.add('flex', 'gap-2', 'mb-2');
            slabDiv.innerHTML = `
                <input type="text" name="subservices[${subIndex}][slabs][${slabIndex}][min]" placeholder="Min" class="w-20 border rounded p-2">
                <input type="text" name="subservices[${subIndex}][slabs][${slabIndex}][max]" placeholder="Max" class="w-20 border rounded p-2">
                <select name="subservices[${subIndex}][slabs][${slabIndex}][type]" class="border rounded p-2">
                    <option value="flat">Flat</option>
                    <option value="percent">Percent</option>
                </select>
                <input type="text" name="subservices[${subIndex}][slabs][${slabIndex}][value]" placeholder="Value" class="w-24 border rounded p-2">
                <button type="button" class="remove-slab bg-red-500 text-white px-3 rounded">×</button>
            `;
            wrapper.appendChild(slabDiv);
        }

        // remove slab
        if(e.target.classList.contains('remove-slab')){
            e.target.parentElement.remove();
        }
    });

    // --- Providers and Circles ---
    document.getElementById('subservices-wrapper').addEventListener('click', function(e){
        if(e.target.classList.contains('add-sub-provider')){
            const subDiv = e.target.closest('.border');
            const wrapper = subDiv.querySelector('.sub-providers-wrapper');
            const providerIndex = wrapper.children.length;
            const subIndex = Array.from(document.getElementById('subservices-wrapper').children).indexOf(subDiv);

            const providerDiv = document.createElement('div');
            providerDiv.classList.add('border','p-2','mb-2','rounded','bg-gray-100');
            providerDiv.innerHTML = `
                <div class="flex justify-between items-center mb-2">
                    <h5 class="font-semibold">Provider ${providerIndex + 1}</h5>
                    <button type="button" class="remove-provider bg-red-500 text-white px-2 rounded">×</button>
                </div>

                <input type="text" name="subservices[${subIndex}][providers][${providerIndex}][name]" placeholder="Provider Name" class="w-full border rounded p-2 mb-1">
                <input type="text" name="subservices[${subIndex}][providers][${providerIndex}][monthly_cost]" placeholder="Provider Monthly Cost" class="w-full border rounded p-2 mb-1">

                {{-- Circles --}}
                <div class="provider-circles-wrapper mb-2"></div>
                <button type="button" class="add-circle bg-gray-200 px-2 py-1 rounded">+ Add Circle</button>
            `;
            wrapper.appendChild(providerDiv);
        }

        // remove provider
        if(e.target.classList.contains('remove-provider')){
            e.target.closest('.border').remove();
        }

        // add circle
        if(e.target.classList.contains('add-circle')){
            const providerDiv = e.target.closest('.border');
            const circlesWrapper = providerDiv.querySelector('.provider-circles-wrapper');
            const circleIndex = circlesWrapper.children.length;
            const subDiv = e.target.closest('.border.border.p-4'); // subservice div
            const subIndex = Array.from(document.getElementById('subservices-wrapper').children).indexOf(subDiv);
            const providerIndex = Array.from(providerDiv.parentElement.children).indexOf(providerDiv);

            const circleDiv = document.createElement('div');
            circleDiv.classList.add('flex','flex-wrap','gap-2','mb-2');
            circleDiv.innerHTML = `
                <input type="text" name="subservices[${subIndex}][providers][${providerIndex}][circles][${circleIndex}][name]" placeholder="Circle Name" class="w-1/3 border rounded p-2">
                <input type="text" name="subservices[${subIndex}][providers][${providerIndex}][circles][${circleIndex}][monthly_cost]" placeholder="Circle Monthly Cost" class="w-1/3 border rounded p-2">
                <button type="button" class="remove-circle bg-red-500 text-white px-2 rounded">×</button>
            `;
            circlesWrapper.appendChild(circleDiv);
        }

        // remove circle
        if(e.target.classList.contains('remove-circle')){
            e.target.parentElement.remove();
        }
    });

});
</script>
@endsection
