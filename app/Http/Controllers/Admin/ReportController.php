<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $totalBookings = Booking::count();
        $totalUsers = User::count();
        $bookingReport = Booking::selectRaw('service, count(*) as total')
            ->groupBy('service')
            ->orderByDesc('total')
            ->get();

        return view('admin.reports.index', compact('totalBookings', 'totalUsers', 'bookingReport'));
    }
}
