<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourtController extends Controller
{
    public function store(Request $request, Venue $venue)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'sport_type' => ['required', 'string', 'max:50'],
            'surface_type' => ['nullable', 'string', 'max:50'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'weekend_price_per_hour' => ['nullable', 'numeric', 'min:0'],
            'capacity' => ['required', 'integer', 'min:2'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('courts', 'public')
            : null;

        $venue->courts()->create([
            'name' => $data['name'],
            'sport_type' => $data['sport_type'],
            'surface_type' => $data['surface_type'] ?? null,
            'price_per_hour' => $data['price_per_hour'],
            'weekend_price_per_hour' => $data['weekend_price_per_hour'] ?? null,
            'capacity' => $data['capacity'],
            'image' => $imagePath,
            'is_active' => true,
        ]);

        return back()->with('status', 'Lapangan berhasil ditambahkan ke '.$venue->name);
    }

    public function destroy(Court $court)
    {
        if ($court->image && ! str_starts_with($court->image, 'http')) {
            Storage::disk('public')->delete($court->image);
        }
        $court->delete();

        return back()->with('status', 'Lapangan dihapus.');
    }
}
