@extends('app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="pb-20 bg-gradient-to-r from-indigo-500 to-purple-600 text-white text-center">
    <h2 class="text-4xl md:text-5xl font-bold mb-4">Find Your Perfect Workspace</h2>
    <p class="text-lg md:text-xl mb-6">Book desks, rooms, and offices with flexible options.</p>
    <a href="#search" class="bg-white text-indigo-600 font-semibold px-6 py-3 rounded-lg hover:bg-gray-100">Get Started</a>
</section>

<!-- Search Section -->
<section id="search" class="max-w-4xl mx-auto mt-12 bg-white p-8 rounded-xl shadow-md">
    <h3 class="text-2xl font-semibold mb-6 text-center">Search Your Space</h3>
    <form action="" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="text" placeholder="Type (Desk, Room...)" class="border rounded-lg p-3">
        <input type="number" placeholder="Capacity" class="border rounded-lg p-3">
        <input type="date" class="border rounded-lg p-3">
        <button class="bg-indigo-600 text-white rounded-lg px-4 py-3 hover:bg-indigo-700">Search</button>
    </form>
</section>

<!-- Features Section -->
<section class="max-w-6xl mx-auto mt-20 grid grid-cols-1 md:grid-cols-3 gap-8 px-6">
    <div class="bg-white shadow-md p-6 rounded-xl text-center">
        <h4 class="text-xl font-bold mb-2">Fast Booking</h4>
        <p class="text-gray-600">Reserve your desk or room instantly with just a few clicks.</p>
    </div>
    <div class="bg-white shadow-md p-6 rounded-xl text-center">
        <h4 class="text-xl font-bold mb-2">Flexible Options</h4>
        <p class="text-gray-600">Choose hourly, daily, or monthly plans that suit your needs.</p>
    </div>
    <div class="bg-white shadow-md p-6 rounded-xl text-center">
        <h4 class="text-xl font-bold mb-2">Great Amenities</h4>
        <p class="text-gray-600">Enjoy Wi-Fi, coffee, air conditioning, and much more.</p>
    </div>
</section>

<!-- Spaces Section -->
<section class="max-w-6xl mx-auto mt-20 px-6">
    <h3 class="text-2xl font-bold mb-6 text-center">Available Spaces</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach ($spaces as $space)
        <div class="bg-white shadow-md rounded-xl overflow-hidden">
            <img src="{{ $space->image ?? 'https://via.placeholder.com/400x250' }}"
                alt="{{ $space->name }}" class="w-full h-48 object-cover">
            <div class="p-6">
                <h4 class="text-xl font-bold mb-2">{{ $space->name }}</h4>
                <p class="text-gray-600 mb-2">{{ $space->type }} • Capacity: {{ $space->capacity }}</p>
                <p class="text-indigo-600 font-semibold mb-4">${{ $space->price }} / day</p>
                <a href="{{ route('bookings.create', $space) }}"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    Book Now
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>

@endsection