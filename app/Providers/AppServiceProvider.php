<?php

namespace App\Providers;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.public-navbar', function ($view) {
            if (! Auth::check()) {
                $view->with('navNotifications', null);

                return;
            }

            $userBookings = Booking::with(['court:id,venue_id,name', 'court.venue:id,name'])
                ->where('user_id', Auth::id())
                ->select([
                    'id', 'booking_code', 'court_id', 'booking_date', 'start_time',
                    'end_time', 'booking_status', 'payment_status', 'refund_status',
                    'updated_at', 'created_at',
                ])
                ->latest('updated_at')
                ->get();

            $today = now()->toDateString();

            $unpaid = $userBookings
                ->filter(fn ($b) => $b->booking_status === 'pending' && $b->payment_status === 'unpaid')
                ->count();
            $dpPending = $userBookings
                ->filter(fn ($b) => $b->booking_status !== 'cancelled' && $b->payment_status === 'dp_paid')
                ->count();
            $confirmedUpcoming = $userBookings
                ->filter(fn ($b) => $b->booking_status === 'confirmed' && $b->booking_date && $b->booking_date->toDateString() >= $today)
                ->count();
            $refundPending = $userBookings
                ->where('refund_status', 'requested')
                ->count();

            $activeTotal = $unpaid + $dpPending + $confirmedUpcoming + $refundPending;

            $view->with('navNotifications', [
                'unpaid' => $unpaid,
                'dp_pending' => $dpPending,
                'confirmed_upcoming' => $confirmedUpcoming,
                'refund_pending' => $refundPending,
                'active_total' => $activeTotal,
                'recent' => $userBookings->take(2)->values(),
            ]);
        });
    }
}
