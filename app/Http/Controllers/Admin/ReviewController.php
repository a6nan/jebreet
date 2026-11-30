<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['user', 'venue', 'booking'])->latest()->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function toggleVisibility(Review $review)
    {
        $review->update(['is_visible' => ! $review->is_visible]);

        return back()->with('status', 'Visibilitas ulasan diperbarui.');
    }
}
