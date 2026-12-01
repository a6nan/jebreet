<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $recentBookings = $user->bookings()
            ->with('court.venue')
            ->latest('id')
            ->take(3)
            ->get();

        $totalBookings = $user->bookings()->count();
        $completedBookings = $user->bookings()->where('booking_status', 'completed')->count();

        return view('profile.index', compact('user', 'recentBookings', 'totalBookings', 'completedBookings'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'current_password' => ['nullable', 'required_with:new_password', 'current_password'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
        ];

        if (! empty($data['new_password'])) {
            $payload['password'] = Hash::make($data['new_password']);
        }

        $user->update($payload);

        return back()->with('status', 'Profil akun berhasil diperbarui.');
    }
}
