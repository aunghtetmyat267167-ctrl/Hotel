<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings.
     */
    public function index()
    {
        $booking = Booking::with('room')->latest()->get();
        $rooms = Room::all(); 

        return view('bookings.index', compact('booking', 'rooms'));
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create()
    {
        $rooms = Room::all();
        return view('bookings.create', compact('rooms'));
    }

    /**
     * Store a newly created booking in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'     => 'required|exists:room,id', 
            'guest_name'  => 'required|string|max:255',
            'guest_phone' => 'required',
            'check_in'    => 'required|date',
            'check_out'   => 'required|date|after:check_in',
        ]);

        $validated['status'] = 'pending';
        Booking::create($validated);

        return redirect()->route('bookings.index')
                         ->with('success', 'Booking completed successfully!');
    }

    /**
     * Show the form for editing the specified booking.
     */
    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $rooms = Room::all();
        
        return view('bookings.edit', compact('booking', 'rooms'));
    }

    /**
     * Update the specified booking in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'room_id'     => 'required|exists:room,id',
            'guest_name'  => 'required|string|max:255',
            'guest_phone' => 'required|string',
            'check_in'    => 'required|date',
            'check_out'   => 'required|date|after:check_in',
            'status'      => 'required|in:pending,confirmed,cancelled',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update($request->all());

        return redirect()->route('bookings.index')
                         ->with('success', 'Reservation updated successfully!');
    }

    /**
     * Remove the specified booking from storage.
     */
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('bookings.index')
                         ->with('success', 'Reservation deleted successfully.');
    }
}
