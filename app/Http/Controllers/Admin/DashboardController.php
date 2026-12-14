<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\Court;
use App\Models\SportMatch;
use App\Models\User;
use App\Models\Venue;

class DashboardController extends Controller
{
    public function index()
    {
        $grossRevenue = (float) Booking::whereIn('payment_status', ['paid', 'dp_paid'])->sum('paid_amount');
        $completedRefunds = (float) Booking::where('refund_status', 'completed')->sum('refund_amount');

        return view('admin.dashboard', [
            'totalVenues' => Venue::count(),
            'totalCourts' => Court::count(),
            'totalBookings' => Booking::count(),
            'totalMatches' => SportMatch::count(),
            'totalUsers' => User::where('role', 'user')->count(),
            'totalRevenue' => max(0, $grossRevenue - $completedRefunds),
            'unreadNotifications' => AdminNotification::where('is_read', false)->count(),
        ]);
    }
}