<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Notifications\BookingCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BeachController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function rooms()
    {
        return view('rooms');
    }

    public function gallery()
    {
        return view('gallery');
    }

    public function showBookingForm()
    {
        return view('book');
    }

    public function storeBooking(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'room' => 'required|string',
            'guests' => 'required|integer|min:1',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'notes' => 'nullable|string',
        ]);

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'service' => $data['room'],
            'booking_date' => $data['check_in'],
            'check_out' => $data['check_out'],
            'guests' => $data['guests'],
            'phone' => $data['phone'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        Auth::user()->notify(new BookingCreatedNotification($booking));

        return redirect()->route('book')->with('success', 'Booking request received. We will contact you shortly.');
    }

    public function myBookings()
    {
        $user = Auth::user();
        $bookings = $user ? $user->bookings()->latest()->get() : collect();
        return view('my_bookings', compact('bookings'));
    }
}
