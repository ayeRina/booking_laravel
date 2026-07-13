<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CalendarController extends Controller
{
    public function index()
    {
        $bookings = Booking::select(['id', 'service', 'booking_date', 'check_out', 'status'])->get();
        $blockedDates = DB::table('calendar_blocks')->get();

        return view('admin.calendar.index', compact('bookings', 'blockedDates'));
    }

    public function storeBlock(Request $request)
    {
        $data = $request->validate([
            'blocked_date' => 'required|date',
            'reason' => 'nullable|string|max:255',
        ]);

        DB::table('calendar_blocks')->insert([
            'blocked_date' => $data['blocked_date'],
            'reason' => $data['reason'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.calendar')->with('success', 'Date blocked successfully.');
    }
}
