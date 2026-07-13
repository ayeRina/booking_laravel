<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Notifications\BookingStatusUpdatedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('service', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->orderByDesc('created_at')->paginate(12)->withQueryString();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => 'required|in:Pending,Approved,Declined',
            'admin_note' => 'nullable|string|max:1024',
        ]);

        $oldStatus = $booking->status;

        $booking->fill($data);
        $booking->save();

        // If the status actually changed, send the notification synchronously
        if ($booking->wasChanged('status')) {
            $user = $booking->user;

            if (! $user || empty($user->email)) {
                Log::warning('Booking status changed but user email missing', ['booking_id' => $booking->id]);

                return redirect()->route('admin.bookings')->with('error', 'Booking status updated but client email is not available. No notification sent.');
            }

            try {
                // send immediately and catch failures
                $user->notifyNow(new BookingStatusUpdatedNotification($booking));

                return redirect()->route('admin.bookings')->with('success', 'Booking status updated successfully. Email notification has been sent to the client.');
            } catch (\Throwable $e) {
                Log::error('Failed sending booking status email', [
                    'booking_id' => $booking->id,
                    'user_id' => $user->id ?? null,
                    'error' => $e->getMessage(),
                ]);

                return redirect()->route('admin.bookings')->with('error', 'Booking status updated, but sending email failed. Check logs for details.');
            }
        }

        return redirect()->route('admin.bookings')->with('success', 'Booking updated.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('admin.bookings')->with('success', 'Booking deleted.');
    }
}
