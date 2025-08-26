@extends('app')

@section('title', 'Home')
@section('main-class', 'pt-0')
@section('nav-class', 'bg-transparent shadow-none')

@section('content')
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }
    .float { animation: float 6s ease-in-out infinite; }
    .fade-in-up { animation: fadeInUp 0.8s ease-out; }
    .pulse-hover:hover { animation: pulse 0.6s ease-in-out; }
    .gradient-text {
        background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .glass-effect {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
</style>
<!-- Hero Section -->
<section class="relative min-h-screen bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 text-white overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0">
        <div class="absolute top-20 left-10 w-72 h-72 bg-white opacity-10 rounded-full float"></div>
        <div class="absolute top-40 right-20 w-96 h-96 bg-yellow-300 opacity-10 rounded-full float" style="animation-delay: -2s;"></div>
        <div class="absolute bottom-20 left-1/3 w-64 h-64 bg-pink-300 opacity-10 rounded-full float" style="animation-delay: -4s;"></div>
    </div>

    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 opacity-20">
        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80"
             alt="Modern Office Space" class="w-full h-full object-cover">
    </div>

    <!-- Content -->
    <div class="relative z-10 flex items-center justify-center min-h-screen px-4">
        <div class="text-center max-w-4xl mx-auto fade-in-up">
            <h1 class="text-5xl md:text-7xl font-bold mb-6">
                <span class="text-yellow-300">لقا بلاصتك</span>
                <span class="block text-white text-3xl md:text-5xl mt-2">Find Your Perfect Workspace</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-gray-200 max-w-2xl mx-auto">
                Discover premium coworking spaces, private offices, and meeting rooms designed for productivity and collaboration.
                <span class="block text-lg mt-2 text-yellow-200">اكتشف مساحات العمل المثالية للإنتاجية والتعاون</span>
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                <a href="{{ route('spaces.index') }}"
                   class="glass-effect text-white font-semibold px-8 py-4 rounded-xl hover:bg-white hover:text-indigo-600 transition-all duration-300 pulse-hover">
                    🚀 Browse Spaces
                </a>
                @guest
                    <a href="{{ route('blade.register') }}"
                       class="bg-white text-indigo-600 font-semibold px-8 py-4 rounded-xl hover:bg-gray-100 transition-all duration-300 pulse-hover">
                        ✨ Get Started Free
                    </a>
                @endguest
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-2xl mx-auto">
                <div class="glass-effect p-4 rounded-xl">
                    <div class="text-2xl font-bold">{{ $spaces->count() }}+</div>
                    <div class="text-sm text-gray-200">Spaces</div>
                </div>
                <div class="glass-effect p-4 rounded-xl">
                    <div class="text-2xl font-bold">24/7</div>
                    <div class="text-sm text-gray-200">Access</div>
                </div>
                <div class="glass-effect p-4 rounded-xl">
                    <div class="text-2xl font-bold">500+</div>
                    <div class="text-sm text-gray-200">Members</div>
                </div>
                <div class="glass-effect p-4 rounded-xl">
                    <div class="text-2xl font-bold">99%</div>
                    <div class="text-sm text-gray-200">Satisfaction</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
        </svg>
    </div>
</section>

<!-- Search Section -->
<section id="search" class="max-w-4xl mx-auto mt-12 bg-white p-8 rounded-xl shadow-md">
    <h3 class="text-2xl font-semibold mb-6 text-center">Search Your Space</h3>
    <form action="{{ route('spaces.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="text" name="type" placeholder="Type (Desk, Room...)" class="border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        <input type="number" name="capacity" placeholder="Capacity" class="border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        <input type="date" name="date" class="border rounded-lg p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        <button type="submit" class="bg-indigo-600 text-white rounded-lg px-4 py-3 hover:bg-indigo-700 transition-colors">Search</button>
    </form>
</section>

<!-- Stats Section -->
<section class="max-w-6xl mx-auto mt-16 px-6">
    <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl p-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-3xl font-bold text-indigo-600 mb-2">{{ $spaces->count() }}+</div>
                <div class="text-gray-600">Available Spaces</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-indigo-600 mb-2">24/7</div>
                <div class="text-gray-600">Access Available</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-indigo-600 mb-2">100%</div>
                <div class="text-gray-600">Satisfaction Rate</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-indigo-600 mb-2">500+</div>
                <div class="text-gray-600">Happy Customers</div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Why Choose CoworkSpace?</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Experience the future of flexible working with our premium amenities and services.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="mb-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                </div>
                <h4 class="text-2xl font-bold mb-4 text-gray-900">⚡ Instant Booking</h4>
                <p class="text-gray-600 leading-relaxed">Reserve your perfect workspace in seconds with our smart booking system. No waiting, no hassle.</p>
            </div>

            <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="mb-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <h4 class="text-2xl font-bold mb-4 text-gray-900">🕒 Flexible Hours</h4>
                <p class="text-gray-600 leading-relaxed">Work on your schedule with 24/7 access and flexible hourly, daily, or monthly plans.</p>
            </div>

            <div class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="mb-6">
                    <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-teal-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg>
                    </div>
                </div>
                <h4 class="text-2xl font-bold mb-4 text-gray-900">✨ Premium Amenities</h4>
                <p class="text-gray-600 leading-relaxed">High-speed WiFi, premium coffee, modern furniture, and everything you need to be productive.</p>
            </div>
        </div>
    </div>
</section>

<!-- Spaces Section -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">🏢 Featured Workspaces</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Discover our most popular spaces designed for every type of work style.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ($spaces as $space)
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                @php
                    // Dynamic images based on space type
                    $imageUrl = match($space->type) {
                        'desk' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                        'room' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                        'office' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
                        default => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'
                    };
                @endphp

                <div class="relative overflow-hidden">
                    <img src="{{ $space->image ?? $imageUrl }}"
                        alt="{{ $space->name }}" class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-300">
                    <div class="absolute top-4 right-4">
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-medium">Available</span>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-xl font-bold text-gray-900">{{ $space->name }}</h4>
                        <div class="text-2xl font-bold text-indigo-600">${{ $space->price_per_hour }}<span class="text-sm text-gray-500">/hr</span></div>
                    </div>

                    <p class="text-gray-600 mb-4">{{ ucfirst($space->type) }} • Up to {{ $space->capacity }} people</p>

                    <!-- Amenities badges -->
                    <div class="flex flex-wrap gap-2 mb-6">
                        @if($space->has_internet)
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-medium">📶 WiFi</span>
                        @endif
                        @if($space->has_ac)
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-medium">❄️ AC</span>
                        @endif
                        @if($space->has_cafe)
                            <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-xs font-medium">☕ Cafe</span>
                        @endif
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('spaces.show', $space) }}"
                            class="flex-1 bg-gray-100 text-gray-700 px-4 py-3 rounded-xl hover:bg-gray-200 text-center font-medium transition-colors duration-200">
                            View Details
                        </a>
                        @auth
                            <a href="{{ route('spaces.bookings.create', $space) }}"
                                class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-3 rounded-xl hover:from-indigo-700 hover:to-purple-700 text-center font-medium transition-all duration-200 transform hover:scale-105">
                                Book Now
                            </a>
                        @else
                            <a href="{{ route('blade.login') }}"
                                class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-4 py-3 rounded-xl hover:from-indigo-700 hover:to-purple-700 text-center font-medium transition-all duration-200 transform hover:scale-105">
                                Login to Book
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
    </div>
</section>

<!-- Call to Action Section -->
<section class="max-w-6xl mx-auto mt-20 mb-16 px-6">
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-12 text-center text-white relative overflow-hidden">
        <!-- Background decoration -->
        <div class="absolute inset-0 opacity-10">
            <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80"
                 alt="Office Background" class="w-full h-full object-cover">
        </div>

        <div class="relative z-10">
            <h3 class="text-3xl font-bold mb-4">Ready to Find Your Perfect Workspace?</h3>
            <p class="text-xl mb-8 opacity-90">Join hundreds of professionals who trust us with their workspace needs.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('spaces.index') }}"
                   class="bg-white text-indigo-600 font-semibold px-8 py-3 rounded-lg hover:bg-gray-100 transition-colors">
                    Browse All Spaces
                </a>
                <a href="{{ route('spaces.index') }}"
                   class="border-2 border-white text-white font-semibold px-8 py-3 rounded-lg hover:bg-white hover:text-indigo-600 transition-colors">
                    Book Now
                </a>
            </div>
        </div>
    </div>
</section>

@endsection