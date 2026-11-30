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
            'happy_hour_discount_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'peak_hour_surcharge_percent' => ['nullable', 'integer', 'min:0', 'max:200'],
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
            'happy_hour_discount_percent' => (int) ($data['happy_hour_discount_percent'] ?? 0),
            'peak_hour_surcharge_percent' => (int) ($data['peak_hour_surcharge_percent'] ?? 0),
            'capacity' => $data['capacity'],
            'image' => $imagePath,
            'is_active' => true,
        ]);

        return back()->with('status', 'Lapangan berhasil ditambahkan ke '.$venue->name);
    }

    public function update(Request $request, Court $court)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'sport_type' => ['required', 'string', 'max:50'],
            'surface_type' => ['nullable', 'string', 'max:50'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'weekend_price_per_hour' => ['nullable', 'numeric', 'min:0'],
            'happy_hour_discount_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'peak_hour_surcharge_percent' => ['nullable', 'integer', 'min:0', 'max:200'],
            'capacity' => ['required', 'integer', 'min:2'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $court->image;
        if ($request->hasFile('image')) {
            if ($court->image && ! str_starts_with($court->image, 'http')) {
                Storage::disk('public')->delete($court->image);
            }
            $imagePath = $request->file('image')->store('courts', 'public');
        }

        $court->update([
            'name' => $data['name'],
            'sport_type' => $data['sport_type'],
            'surface_type' => $data['surface_type'] ?? null,
            'price_per_hour' => $data['price_per_hour'],
            'weekend_price_per_hour' => $data['weekend_price_per_hour'] ?? null,
            'happy_hour_discount_percent' => (int) ($data['happy_hour_discount_percent'] ?? 0),
            'peak_hour_surcharge_percent' => (int) ($data['peak_hour_surcharge_percent'] ?? 0),
            'capacity' => $data['capacity'],
            'image' => $imagePath,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $court->is_active,
        ]);

        return back()->with('status', "Data lapangan {$court->name} berhasil diperbarui.");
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
