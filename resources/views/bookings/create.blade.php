@extends('app')

@section('content')
    <div class="max-w-lg mx-auto mt-10 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6">Book: {{ $space->name }}</h2>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('spaces.bookings.store', $space) }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="start_time" class="block font-medium">Start Time</label>
                <input type="datetime-local" name="start_time" id="start_time" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label for="end_time" class="block font-medium">End Time</label>
                <input type="datetime-local" name="end_time" id="end_time" class="w-full border p-2 rounded" required>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded hover:bg-blue-700">
                Confirm Booking
            </button>
        </form>
    </div>
@endsection
