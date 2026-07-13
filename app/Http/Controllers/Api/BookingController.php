<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Notifications\BookingCreatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->bookings()->latest()->get();
    }
  
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service' => ['required', 'string', 'max:255'],
            'booking_date' => ['required', 'date'],
            'status' => ['sometimes', 'string', 'max:255'],
        ]);

        $booking = $request->user()->bookings()->create([
            ...$validated,
            'status' => $validated['status'] ?? 'Pending',
        ]);

        $request->user()->notify(new BookingCreatedNotification($booking));

        return response()->json($booking, 201);
    }

    public function show(Booking $booking)
    {
        abort_unless(Gate::check('view', $booking), 403);

        return $booking;
    }

    public function update(Request $request, Booking $booking)
    {
        abort_unless(Gate::check('update', $booking), 403);

        $validated = $request->validate([
            'service' => ['sometimes', 'string', 'max:255'],
            'booking_date' => ['sometimes', 'date'],
            'status' => ['sometimes', 'string', 'max:255'],
        ]);

        $booking->update($validated);

        return $booking;
    }

    public function destroy(Booking $booking)
    {
        abort_unless(Gate::check('delete', $booking), 403);

        $booking->delete();

        return response()->json([
            'message' => 'Deleted',
        ]);
    }
}