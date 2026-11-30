<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = AdminNotification::latest()->get();

        return view('admin.notifications.index', compact('notifications'));
    }

    public function markAsRead(AdminNotification $notification)
    {
        $notification->update(['is_read' => true]);

        return back()->with('status', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllAsRead()
    {
        AdminNotification::where('is_read', false)->update(['is_read' => true]);

        return back()->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
