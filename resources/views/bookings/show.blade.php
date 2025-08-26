@extends('app')

@section('content')
    <div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-md">
        <div class="mb-6">
            <a href="{{ route('bookings.index') }}" class="text-blue-600 hover:text-blue-800">
                ← Back to My Bookings
            </a>
        </div>

        <h1 class="text-3xl font-bold mb-6">Booking Details</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h2 class="text-xl font-semibold mb-4">Space Information</h2>
                <div class="space-y-3">
                    <div>
                        <span class="font-medium">Space Name:</span>
                        <span class="ml-2">{{ $booking->space->name }}</span>
                    </div>
                    <div>
                        <span class="font-medium">Type:</span>
                        <span class="ml-2">{{ ucfirst($booking->space->type) }}</span>
                    </div>
                    <div>
                        <span class="font-medium">Capacity:</span>
                        <span class="ml-2">{{ $booking->space->capacity }} people</span>
                    </div>
                    <div>
                        <span class="font-medium">Price per Hour:</span>
                        <span class="ml-2">${{ $booking->space->price_per_hour }}</span>
                    </div>
                </div>

                <h3 class="text-lg font-semibold mt-6 mb-3">Amenities</h3>
                <div class="flex flex-wrap gap-2">
                    @if($booking->space->has_internet)
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded text-sm">WiFi</span>
                    @endif
                    @if($booking->space->has_ac)
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded text-sm">AC</span>
                    @endif
                    @if($booking->space->has_cafe)
                        <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded text-sm">Cafe</span>
                    @endif
                </div>
            </div>

            <div>
                <h2 class="text-xl font-semibold mb-4">Booking Information</h2>
                <div class="space-y-3">
                    <div>
                        <span class="font-medium">Start Time:</span>
                        <span class="ml-2">{{ $booking->start_time->format('Y-m-d H:i') }}</span>
                    </div>
                    <div>
                        <span class="font-medium">End Time:</span>
                        <span class="ml-2">{{ $booking->end_time->format('Y-m-d H:i') }}</span>
                    </div>
                    <div>
                        <span class="font-medium">Duration:</span>
                        <span class="ml-2">{{ $booking->start_time->diffInHours($booking->end_time) }} hours</span>
                    </div>
                    <div>
                        <span class="font-medium">Total Price:</span>
                        <span class="ml-2 text-lg font-bold text-green-600">${{ number_format($booking->total_price, 2) }}</span>
                    </div>
                    <div>
                        <span class="font-medium">Status:</span>
                        <span class="ml-2 px-2 py-1 rounded text-sm 
                            @if($booking->status === 'confirmed') bg-green-100 text-green-800
                            @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($booking->status === 'cancelled') bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                    <div>
                        <span class="font-medium">Booked on:</span>
                        <span class="ml-2">{{ $booking->created_at->format('Y-m-d H:i') }}</span>
                    </div>
                </div>

                @if($booking->status !== 'cancelled' && $booking->start_time->isFuture())
                    <div class="mt-6">
                        <form action="{{ route('bookings.destroy', $booking) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                Cancel Booking
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
