<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        if ($booking->booking_status !== 'completed') {
            return back()->withErrors(['review' => 'Ulasan hanya dapat dikirim setelah booking selesai.']);
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        Review::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'user_id' => Auth::id(),
                'venue_id' => $booking->court->venue_id,
                'rating' => $data['rating'],
                'comment' => $data['comment'] ?? null,
                'is_visible' => true,
            ]
        );

        return back()->with('status', 'Terima kasih! Ulasan kamu telah disimpan.');
    }
}
