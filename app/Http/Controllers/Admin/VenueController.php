<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportCategory;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VenueController extends Controller
{
    public function index()
    {
        $venues = Venue::with('courts')->latest()->get();
        $categories = SportCategory::where('is_active', true)->orderBy('name')->get();

        return view('admin.venues.index', compact('venues', 'categories'));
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

    public function update(Request $request, Venue $venue)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string'],
            'maps_url' => ['nullable', 'url:http,https', 'max:255'],
            'open_time' => ['required'],
            'close_time' => ['required'],
            'facilities' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'reschedule_policy' => ['nullable', 'string'],
            'cancellation_policy' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $venue->image;
        if ($request->hasFile('image')) {
            if ($venue->image && ! str_starts_with($venue->image, 'http')) {
                Storage::disk('public')->delete($venue->image);
            }
            $imagePath = $request->file('image')->store('venues', 'public');
        }

        $gallery = $venue->gallery ?? [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $gallery[] = $file->store('venues/gallery', 'public');
            }
        }

        $venue->update([
            'name' => $data['name'],
            'city' => $data['city'],
            'address' => $data['address'],
            'maps_url' => $data['maps_url'] ?? $venue->maps_url,
            'open_time' => $data['open_time'],
            'close_time' => $data['close_time'],
            'facilities' => isset($data['facilities']) && $data['facilities'] !== ''
                ? array_map('trim', explode(',', $data['facilities']))
                : [],
            'description' => $data['description'] ?? null,
            'reschedule_policy' => $data['reschedule_policy'] ?? $venue->reschedule_policy,
            'cancellation_policy' => $data['cancellation_policy'] ?? $venue->cancellation_policy,
            'allow_reschedule' => $request->has('allow_reschedule') ? $request->boolean('allow_reschedule') : $venue->allow_reschedule,
            'allow_cancellation' => $request->has('allow_cancellation') ? $request->boolean('allow_cancellation') : $venue->allow_cancellation,
            'image' => $imagePath,
            'gallery' => $gallery,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $venue->is_active,
        ]);

        return back()->with('status', "Data venue {$venue->name} berhasil diperbarui.");
    }

    public function destroy(Venue $venue)
    {
        if ($venue->image && ! str_starts_with($venue->image, 'http')) {
            Storage::disk('public')->delete($venue->image);
        }
        foreach ($venue->gallery ?? [] as $photo) {
            if ($photo && ! str_starts_with($photo, 'http')) {
                Storage::disk('public')->delete($photo);
            }
        }
        $venue->delete();

        return back()->with('status', 'Venue berhasil dihapus.');
    }
}
