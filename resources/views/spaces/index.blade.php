@extends('app')

@section('content')
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .fade-in-up { animation: fadeInUp 0.6s ease-out; }
    .slide-in-left { animation: slideInLeft 0.6s ease-out; }
    .glass-effect {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
</style>

<!-- Hero Section for Spaces -->
<section class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white py-20">
    <div class="absolute inset-0 opacity-20">
        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80"
             alt="Office Spaces" class="w-full h-full object-cover">
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 text-center">
        <h1 class="text-5xl md:text-6xl font-bold mb-6 fade-in-up">
            <span class="text-yellow-300">🏢 لقا بلاصتك</span>
            <span class="block text-3xl md:text-4xl mt-2">Discover Your Perfect Workspace</span>
        </h1>
        <p class="text-xl md:text-2xl mb-8 text-gray-200 max-w-3xl mx-auto fade-in-up">
            From hot desks to private offices, find the ideal space that matches your work style and budget.
        </p>

        <!-- Search Bar -->
        <div class="max-w-2xl mx-auto glass-effect p-6 rounded-2xl fade-in-up">
            <form action="{{ route('spaces.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <input type="text" name="search" placeholder="🔍 Search spaces..."
                       class="flex-1 px-4 py-3 rounded-xl border-0 text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-white focus:outline-none"
                       value="{{ request('search') }}">
                <select name="type" class="px-4 py-3 rounded-xl border-0 text-gray-900 focus:ring-2 focus:ring-white focus:outline-none">
                    <option value="">All Types</option>
                    <option value="desk" {{ request('type') == 'desk' ? 'selected' : '' }}>Desk</option>
                    <option value="room" {{ request('type') == 'room' ? 'selected' : '' }}>Meeting Room</option>
                    <option value="office" {{ request('type') == 'office' ? 'selected' : '' }}>Private Office</option>
                </select>
                <button type="submit" class="bg-white text-indigo-600 px-6 py-3 rounded-xl font-semibold hover:bg-gray-100 transition-colors">
                    Search
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Filters and Results Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6">
        <!-- Filter Bar -->
        <div class="bg-white p-6 rounded-2xl shadow-lg mb-8 slide-in-left">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <h2 class="text-2xl font-bold text-gray-900">Available Spaces</h2>
                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium">
                        {{ $spaces->count() }} spaces found
                    </span>
                </div>

                <div class="flex items-center gap-4">
                    <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option>Sort by Price</option>
                        <option>Sort by Capacity</option>
                        <option>Sort by Rating</option>
                    </select>

                    <div class="flex bg-gray-100 rounded-lg p-1">
                        <button class="px-3 py-2 bg-white rounded-md shadow-sm text-sm font-medium">Grid</button>
                        <button class="px-3 py-2 text-gray-500 text-sm font-medium">List</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Spaces Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($spaces as $space)
                <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 fade-in-up">
                    @php
                        // Dynamic images based on space type
                        $imageUrl = match($space->type) {
                            'desk' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                            'room' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                            'office' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                            default => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'
                        };

                        // Dynamic type icons
                        $typeIcon = match($space->type) {
                            'desk' => '💻',
                            'room' => '🏢',
                            'office' => '🏛️',
                            default => '🏢'
                        };
                    @endphp

                    <!-- Image Section -->
                    <div class="relative overflow-hidden">
                        <img src="{{ $space->image ?? $imageUrl }}" alt="{{ $space->name }}"
                             class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-300">

                        <!-- Overlay badges -->
                        <div class="absolute top-4 left-4">
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium flex items-center gap-1">
                                ✅ Available
                            </span>
                        </div>

                        <div class="absolute top-4 right-4">
                            <span class="bg-white bg-opacity-90 text-gray-800 px-3 py-1 rounded-full text-sm font-medium">
                                {{ $typeIcon }} {{ ucfirst($space->type) }}
                            </span>
                        </div>

                        <!-- Price overlay -->
                        <div class="absolute bottom-4 right-4">
                            <div class="bg-indigo-600 text-white px-4 py-2 rounded-xl font-bold">
                                ${{ $space->price_per_hour }}<span class="text-sm opacity-80">/hr</span>
                            </div>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-3">
                            <h3 class="text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">
                                {{ $space->name }}
                            </h3>
                            <div class="flex items-center text-yellow-500">
                                ⭐ <span class="text-gray-600 text-sm ml-1">4.8</span>
                            </div>
                        </div>

                        <p class="text-gray-600 mb-4 flex items-center gap-2">
                            👥 Up to {{ $space->capacity }} people
                        </p>

                        <!-- Amenities -->
                        <div class="mb-6">
                            <div class="flex flex-wrap gap-2">
                                @if($space->has_internet)
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                                        📶 High-Speed WiFi
                                    </span>
                                @endif
                                @if($space->has_ac)
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                                        ❄️ Climate Control
                                    </span>
                                @endif
                                @if($space->has_cafe)
                                    <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-xs font-medium flex items-center gap-1">
                                        ☕ Cafe Access
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3">
                            <a href="{{ route('spaces.show', $space) }}"
                               class="flex-1 bg-gray-100 text-gray-700 px-4 py-3 rounded-xl hover:bg-gray-200 text-center font-medium transition-all duration-200 flex items-center justify-center gap-2">
                                👁️ View Details
                            </a>
                            @auth
                                <a href="{{ route('spaces.bookings.create', $space) }}"
                                   class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-3 rounded-xl hover:from-indigo-700 hover:to-purple-700 text-center font-medium transition-all duration-200 transform hover:scale-105 flex items-center justify-center gap-2">
                                    🚀 Book Now
                                </a>
                            @else
                                <a href="{{ route('blade.login') }}"
                                   class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-3 rounded-xl hover:from-indigo-700 hover:to-purple-700 text-center font-medium transition-all duration-200 transform hover:scale-105 flex items-center justify-center gap-2">
                                    🔐 Login to Book
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Empty State -->
        @if($spaces->count() == 0)
            <div class="text-center py-16">
                <div class="text-6xl mb-4">🏢</div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">No Spaces Found</h3>
                <p class="text-gray-600 mb-8">We couldn't find any spaces matching your criteria. Try adjusting your search filters.</p>
                <a href="{{ route('spaces.index') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-xl hover:bg-indigo-700 transition-colors">
                    View All Spaces
                </a>
            </div>
        @endif

        <!-- Load More Button -->
        @if($spaces->count() > 0)
            <div class="text-center mt-12">
                <button class="bg-white border-2 border-indigo-600 text-indigo-600 px-8 py-3 rounded-xl hover:bg-indigo-600 hover:text-white transition-all duration-200 font-medium">
                    Load More Spaces
                </button>
            </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
    <div class="max-w-4xl mx-auto text-center px-6">
        <h2 class="text-4xl font-bold mb-6">Ready to Find Your Perfect Workspace?</h2>
        <p class="text-xl mb-8 opacity-90">Join thousands of professionals who have found their ideal workspace with us.</p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @guest
                <a href="{{ route('blade.register') }}"
                   class="bg-white text-indigo-600 px-8 py-4 rounded-xl font-semibold hover:bg-gray-100 transition-colors">
                    🚀 Get Started Free
                </a>
                <a href="{{ route('blade.login') }}"
                   class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white hover:text-indigo-600 transition-colors">
                    Sign In
                </a>
            @else
                <a href="{{ route('bookings.index') }}"
                   class="bg-white text-indigo-600 px-8 py-4 rounded-xl font-semibold hover:bg-gray-100 transition-colors">
                    📅 View My Bookings
                </a>
            @endguest
        </div>
    </div>
</section>

@endsection
