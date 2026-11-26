<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Models\SportMatch;
use App\Models\User;
use App\Models\Venue;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalVenues' => Venue::count(),
            'totalCourts' => Court::count(),
            'totalBookings' => Booking::count(),
            'totalMatches' => SportMatch::count(),
            'totalUsers' => User::where('role', 'user')->count(),
        ]);
    }
}