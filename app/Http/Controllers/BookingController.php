<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Space;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Show all bookings for the logged-in user.
     */
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with('space')
            ->orderBy('start_time', 'desc')
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Show the booking form for a given space.
     */
    public function create(Space $space)
    {
        return view('bookings.create', compact('space'));
    }

    /**
     * Store a new booking in the database.
     */
    public function store(Request $request)
    {


        $validated =   $request->validate([
            
            'user_id'  => 'required',
            'space_id' => 'required',
            'start_time' => 'required|integer',
            'end_time'   => 'required|integer',
            
            
        ]);
        dd($request);


        // Save to DB
        Booking::create($validated);

        // Redirect to homepage with a success message
        // return redirect('/')->with('success', 'Registration completed!');
        return view('home');


        // // Check if space is available during this period
        // $overlap = Booking::where('space_id', $space->id)
        //     ->where(function ($query) use ($request) {
        //         $query->whereBetween('start_time', [$request->start_time, $request->end_time])
        //             ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
        //             ->orWhere(function ($q) use ($request) {
        //                 $q->where('start_time', '<=', $request->start_time)
        //                     ->where('end_time', '>=', $request->end_time);
        //             });
        //     })
        //     ->exists();

        // if ($overlap) {
        //     return back()->withErrors(['error' => 'This space is already booked for that time.']);
        // }
        // Calculate total price
        // $hours = Carbon::parse($request->start_time)->diffInHours(Carbon::parse($request->end_time));
        // if ($hours < 1) {
        //     $hours = 1; // minimum 1 hour booking
        // }
        // $totalPrice = $hours * $space->price_per_hour; // make sure your Space model has price_per_hour

        // Booking::create([
        //     'user_id'     => Auth::id(),
        //     'space_id'    => $space->id,
        //     'start_time'  => \Carbon\Carbon::parse($request->start_time),
        //     'end_time'    => \Carbon\Carbon::parse($request->end_time),
        //     // 'total_price' => $totalPrice,
        //     // 'status'      => 'pending', // default status
        // ]);

        // return with('success', 'Booking created successfully!');
    }

    /**
     * Show details of a single booking.
     */
    public function show(Booking $booking)
    {
        $this->authorize('view', $booking); // optional if you use policies
        return view('bookings.show', compact('booking'));
    }

    /**
     * Cancel a booking.
     */
    public function destroy(Booking $booking)
    {
        $this->authorize('delete', $booking); // optional if you use policies

        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking cancelled successfully.');
    }
}
