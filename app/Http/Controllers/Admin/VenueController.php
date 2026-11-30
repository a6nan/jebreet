<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VenueController extends Controller
{
    public function index()
    {
        $venues = Venue::with('courts')->latest()->get();

        return view('admin.venues.index', compact('venues'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string'],
            'open_time' => ['required'],
            'close_time' => ['required'],
            'facilities' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'reschedule_policy' => ['nullable', 'string'],
            'cancellation_policy' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('venues', 'public')
            : null;

        Venue::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(4)),
            'city' => $data['city'],
            'address' => $data['address'],
            'open_time' => $data['open_time'],
            'close_time' => $data['close_time'],
            'facilities' => $data['facilities'] ? array_map('trim', explode(',', $data['facilities'])) : [],
            'description' => $data['description'] ?? null,
            'reschedule_policy' => $data['reschedule_policy'] ?? 'Reschedule maksimal H-1.',
            'cancellation_policy' => $data['cancellation_policy'] ?? 'Pembatalan maksimal H-1.',
            'allow_reschedule' => $request->boolean('allow_reschedule', true),
            'allow_cancellation' => $request->boolean('allow_cancellation', true),
            'image' => $imagePath,
            'is_active' => true,
        ]);

        return back()->with('status', 'Venue baru berhasil ditambahkan.');
    }

    public function destroy(Venue $venue)
    {
        if ($venue->image && ! str_starts_with($venue->image, 'http')) {
            Storage::disk('public')->delete($venue->image);
        }
        $venue->delete();

        return back()->with('status', 'Venue berhasil dihapus.');
    }
}
