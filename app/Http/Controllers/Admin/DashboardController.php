<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalUsers = User::count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'Pending')->count();
        $approvedBookings = Booking::where('status', 'Approved')->count();
        $declinedBookings = Booking::where('status', 'Declined')->count();
        $roomCounts = Booking::selectRaw('service, count(*) as total')->groupBy('service')->orderByDesc('total')->get();
        $monthlyBookings = Booking::orderBy('booking_date')
            ->get()
            ->groupBy(fn (Booking $booking) => $booking->booking_date?->format('Y-m'))
            ->map(function ($bookings, $month) {
                return (object) [
                    'month' => $month,
                    'total' => $bookings->count(),
                ];
            })
            ->sortBy('month')
            ->values();

        $today = now()->toDateString();
        $occupiedRooms = Booking::where('status', 'Approved')
            ->whereDate('booking_date', '<=', $today)
            ->whereDate('check_out', '>', $today)
            ->count();

        // Simple estimate for available rooms (adjust as needed)
        $totalRooms = 20;
        $availableRooms = max(0, $totalRooms - $occupiedRooms);

        return view('admin.dashboard.index', compact(
            'totalUsers',
            'totalBookings',
            'pendingBookings',
            'approvedBookings',
            'declinedBookings',
            'roomCounts',
            'monthlyBookings'
            ,'occupiedRooms','availableRooms'
        ));
    }
}
