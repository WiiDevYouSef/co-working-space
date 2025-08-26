<?php

namespace App\Http\Controllers;

use App\Models\Space as ModelsSpace;
use Illuminate\Http\Request;
use App\Models\Space;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['index']);
    }

    public function create(Space $space)
    {
        return view('bookings.create', compact('space'));
    }

    public function store(Request $request, ModelsSpace $space)
    {
        // Validate the request
        $request->validate([
            'start_time' => 'required|date|after_or_equal:today',
            'end_time' => 'required|date|after:start_time',
        ]);

        $startTime = $request->input('start_time');
        $endTime = $request->input('end_time');

        // Check for overlapping bookings
        $overlapping = Booking::where('space_id', $space->id)
            ->where('status', '!=', 'cancelled')
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<=', $startTime)
                          ->where('end_time', '>=', $endTime);
                    });
            })
            ->exists();

        if ($overlapping) {
            return back()->withErrors(['booking' => 'This time slot is already booked.'])->withInput();
        }

        // Calculate total price
        $start = new \DateTime($startTime);
        $end = new \DateTime($endTime);
        $hours = $end->diff($start)->h + ($end->diff($start)->days * 24);
        $totalPrice = $hours * $space->price_per_hour;

        // Create the booking
        $booking = new Booking();
        $booking->user_id = $request->user()->id;
        $booking->space_id = $space->id;
        $booking->start_time = $startTime;
        $booking->end_time = $endTime;
        $booking->total_price = $totalPrice;
        $booking->status = 'confirmed';
        $booking->save();

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully!');
    }

    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with('space')
            ->orderBy('start_time', 'desc')
            ->get();
        return view('bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        // Ensure user can only see their own bookings
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        return view('bookings.show', compact('booking'));
    }

    public function destroy(Booking $booking)
    {
        // Ensure user can only cancel their own bookings
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $booking->status = 'cancelled';
        $booking->save();

        return redirect()->route('bookings.index')->with('success', 'Booking cancelled successfully!');
    }
}