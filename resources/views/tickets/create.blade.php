@extends('layouts.nav')

@section('content')
<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-lg">
    <h2 class="text-2xl font-bold mb-6 text-indigo-700">🎫 Raise a Support Ticket</h2>

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Subject</label>
            <input type="text" name="subject" required
                class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-300">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-2">Message</label>
            <textarea name="message" rows="5" required
                class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-indigo-300"></textarea>
        </div>

        <button type="submit"
            class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-indigo-700 transition">
            Submit Ticket
        </button>
    </form>
</div>
@endsection
