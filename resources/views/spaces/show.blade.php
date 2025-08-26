@extends('app')

@section('content')
    <div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-md">
        <div class="mb-6">
            <a href="{{ route('spaces.index') }}" class="text-blue-600 hover:text-blue-800">
                ← Back to Spaces
            </a>
        </div>

        <h1 class="text-3xl font-bold mb-6">{{ $space->name }}</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h2 class="text-xl font-semibold mb-4">Space Details</h2>
                <div class="space-y-3">
                    <div>
                        <span class="font-medium">Type:</span>
                        <span class="ml-2">{{ ucfirst($space->type) }}</span>
                    </div>
                    <div>
                        <span class="font-medium">Capacity:</span>
                        <span class="ml-2">{{ $space->capacity }} people</span>
                    </div>
                    <div>
                        <span class="font-medium">Price:</span>
                        <span class="ml-2 text-lg font-bold text-blue-600">${{ $space->price_per_hour }}/hour</span>
                    </div>
                    <div>
                        <span class="font-medium">Status:</span>
                        <span class="ml-2 px-2 py-1 rounded text-sm {{ $space->status === 'available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($space->status) }}
                        </span>
                    </div>
                </div>

                <h3 class="text-lg font-semibold mt-6 mb-3">Amenities</h3>
                <div class="flex flex-wrap gap-2">
                    @if($space->has_internet)
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded">WiFi Available</span>
                    @endif
                    @if($space->has_ac)
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded">Air Conditioning</span>
                    @endif
                    @if($space->has_cafe)
                        <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded">Cafe Access</span>
                    @endif
                    @if(!$space->has_internet && !$space->has_ac && !$space->has_cafe)
                        <span class="text-gray-600">No additional amenities</span>
                    @endif
                </div>
            </div>

            <div>
                <h2 class="text-xl font-semibold mb-4">Book This Space</h2>
                @if($space->status === 'available')
                    <p class="text-gray-600 mb-4">Ready to book this space? Click the button below to select your preferred time.</p>
                    @auth
                        <a href="{{ route('spaces.bookings.create', $space) }}"
                           class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 inline-block">
                            Book Now
                        </a>
                    @else
                        <a href="{{ route('blade.login') }}"
                           class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 inline-block">
                            Login to Book
                        </a>
                    @endauth
                @else
                    <p class="text-red-600 mb-4">This space is currently not available for booking.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
