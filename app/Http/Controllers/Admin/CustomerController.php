<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::withCount('bookings')->where('role', 'user')->latest()->get();

        return view('admin.customers.index', compact('customers'));
    }

    public function toggleStatus(User $user)
    {
        abort_if($user->role === 'admin', 403, 'Tidak dapat menonaktifkan akun admin.');

        $user->update(['is_active' => ! $user->is_active]);
        $statusLabel = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('status', "Akun {$user->name} berhasil {$statusLabel}.");
    }
}
