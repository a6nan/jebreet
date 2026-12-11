<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BookingConfirmedMail;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'court.venue'])->latest()->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'booking_status' => ['required', 'in:pending,confirmed,completed,cancelled'],
            'payment_status' => ['required', 'in:unpaid,dp_paid,paid,expired,failed'],
        ]);

        $previousPaymentStatus = $booking->payment_status;
        $booking->update($data);

        if (
            $previousPaymentStatus !== $booking->payment_status
            && in_array($booking->payment_status, ['paid', 'dp_paid'], true)
            && $booking->customer_email
        ) {
            try {
                Mail::to($booking->customer_email)->send(new BookingConfirmedMail($booking));
            } catch (Throwable $e) {
                Log::warning('Gagal mengirim BookingConfirmedMail (admin update): '.$e->getMessage());
            }
        }

        return back()->with('status', "Status booking {$booking->booking_code} diperbarui.");
    }
}
