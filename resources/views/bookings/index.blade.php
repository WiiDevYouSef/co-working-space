@extends('app')

@section('content')
    <div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6">My Bookings</h1>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($bookings->count() > 0)
            <table class="w-full border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-4 py-2 text-left">Space</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Start Time</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">End Time</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Total Price</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">{{ $booking->space->name }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $booking->start_time->format('Y-m-d H:i') }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $booking->end_time->format('Y-m-d H:i') }}</td>
                            <td class="border border-gray-300 px-4 py-2">${{ number_format($booking->total_price, 2) }}</td>
                            <td class="border border-gray-300 px-4 py-2">
                                <span class="px-2 py-1 rounded text-sm
                                    @if($booking->status === 'confirmed') bg-green-100 text-green-800
                                    @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($booking->status === 'cancelled') bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <div class="flex gap-2">
                                    <a href="{{ route('bookings.show', $booking) }}"
                                       class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                        View
                                    </a>
                                    @if($booking->status !== 'cancelled' && $booking->start_time->isFuture())
                                        <form action="{{ route('bookings.destroy', $booking) }}" method="POST"
                                              onsubmit="return confirm('Are you sure you want to cancel this booking?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                                                Cancel
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-600">No bookings found.</p>
        @endif

        <div class="mt-6 flex gap-4">
            <a href="{{ route('spaces.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Browse Spaces
            </a>
            <a href="{{ route('home') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                Home
            </a>
        </div>
    </div>
@endsection