<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\Review;
use App\Models\Venue;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    public function home()
    {
        $popularVenues = Venue::with(['courts', 'visibleReviews'])
            ->where('is_active', true)
            ->take(6)
            ->get();

        $categories = Court::select('sport_type')->distinct()->pluck('sport_type');

        $testimonials = Review::with(['user', 'venue', 'booking.court'])
            ->where('is_visible', true)
            ->whereNotNull('comment')
            ->where('comment', '!=', '')
            ->latest('id')
            ->take(3)
            ->get();

        return view('welcome', compact('popularVenues', 'categories', 'testimonials'));
    }

    public function explore(Request $request)
    {
        $query = Venue::with(['courts', 'visibleReviews'])->where('is_active', true);

        if ($request->filled('q')) {
            $kw = $request->q;
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                    ->orWhere('city', 'like', "%{$kw}%")
                    ->orWhere('address', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('sport_type')) {
            $sport = $request->sport_type;
            $query->whereHas('courts', fn ($q) => $q->where('sport_type', $sport)->where('is_active', true));
        }

        if ($request->filled('max_price')) {
            $max = (float) $request->max_price;
            $query->whereHas('courts', fn ($q) => $q->where('price_per_hour', '<=', $max));
        }

        $venues = $query->get();

        if ($request->filled('min_rating')) {
            $minRating = (float) $request->min_rating;
            $venues = $venues->filter(fn ($v) => $v->average_rating >= $minRating);
        }

        $categories = Court::select('sport_type')->distinct()->pluck('sport_type');

        return view('venues.explore', compact('venues', 'categories'));
    }

    public function show(Venue $venue)
    {
        abort_unless($venue->is_active, 404);
        $venue->load(['courts' => fn ($q) => $q->where('is_active', true), 'visibleReviews.user']);

        return view('venues.show', compact('venue'));
    }
}
