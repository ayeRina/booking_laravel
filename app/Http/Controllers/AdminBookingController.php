<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Notifications\BookingStatusUpdatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminBookingController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Booking::class);

        $bookings = Booking::latest()->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $this->authorize('update', $booking);

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Pending,Approved,Declined'],
            'admin_note' => ['nullable', 'string', 'max:1024'],
        ]);

        $booking->update([
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'] ?? null,
        ]);

        return redirect()->route('admin.bookings')->with('success', 'Booking status updated.');
    }
}
