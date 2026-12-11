<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BookingConfirmedMail;
use App\Mail\BookingRefundMail;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $allBookings = Booking::with(['user', 'court.venue'])->latest()->get();
        $activeFilter = (string) $request->query('filter', 'all');

        $pendingRefundCount = $allBookings->where('refund_status', 'requested')->count();
        $completedRefundCount = $allBookings->where('refund_status', 'completed')->count();

        $refundRequests = $allBookings
            ->whereNotNull('refund_status')
            ->sortBy(fn ($b) => match ($b->refund_status) {
                'requested' => 0,
                'rejected' => 1,
                default => 2,
            })
            ->values();

        $bookings = match ($activeFilter) {
            'refund_pending' => $allBookings->where('refund_status', 'requested')->values(),
            'refund' => $refundRequests,
            default => $allBookings,
        };

        return view('admin.bookings.index', compact(
            'bookings',
            'allBookings',
            'activeFilter',
            'pendingRefundCount',
            'completedRefundCount',
            'refundRequests'
        ));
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

    public function approveRefund(Request $request, Booking $booking)
    {
        $maxAmount = max(1, (int) round((float) $booking->paid_amount));

        $data = $request->validate([
            'refund_amount' => ['required', 'numeric', 'min:1', 'max:'.$maxAmount],
            'refund_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'refund_admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($booking->refund_status !== 'requested') {
            return back()->withErrors(['refund' => 'Booking ini tidak memiliki pengajuan refund yang menunggu diproses.']);
        }

        $proofPath = $request->file('refund_proof')->store('refunds', 'local');

        $completed = DB::transaction(function () use ($booking, $data, $proofPath) {
            $locked = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($locked->refund_status !== 'requested') {
                return false;
            }

            $oldProof = $locked->refund_proof;

            $locked->update([
                'booking_status' => 'cancelled',
                'refund_status' => 'completed',
                'refund_amount' => $data['refund_amount'],
                'refund_proof' => $proofPath,
                'refund_admin_note' => isset($data['refund_admin_note']) && trim($data['refund_admin_note']) !== ''
                    ? trim($data['refund_admin_note'])
                    : null,
                'refund_processed_at' => now(),
            ]);

            if ($locked->payment_status === 'paid' && ($locked->points_earned ?? 0) > 0) {
                $user = User::lockForUpdate()->find($locked->user_id);
                if ($user) {
                    $user->update([
                        'points' => max(0, (int) $user->points - (int) $locked->points_earned),
                    ]);
                }
            }

            if ($oldProof && $oldProof !== $proofPath && Storage::disk('local')->exists($oldProof)) {
                Storage::disk('local')->delete($oldProof);
            }

            return true;
        });

        if (! $completed) {
            if (Storage::disk('local')->exists($proofPath)) {
                Storage::disk('local')->delete($proofPath);
            }

            return back()->withErrors(['refund' => 'Booking ini tidak memiliki pengajuan refund yang menunggu diproses.']);
        }

        $booking->refresh();

        if ($booking->customer_email) {
            try {
                Mail::to($booking->customer_email)->send(new BookingRefundMail($booking));
            } catch (Throwable $e) {
                Log::warning('Gagal mengirim BookingRefundMail (approve): '.$e->getMessage());
            }
        }

        return back()->with('status', "Refund {$booking->booking_code} selesai diproses dan bukti transfer sudah disimpan.");
    }

    public function rejectRefund(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'refund_admin_note' => ['required', 'string', 'max:500'],
        ]);

        $rejected = DB::transaction(function () use ($booking, $data) {
            $locked = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($locked->refund_status !== 'requested') {
                return false;
            }

            $locked->update([
                'refund_status' => 'rejected',
                'refund_admin_note' => trim($data['refund_admin_note']),
                'refund_processed_at' => now(),
            ]);

            return true;
        });

        if (! $rejected) {
            return back()->withErrors(['refund' => 'Booking ini tidak memiliki pengajuan refund yang menunggu diproses.']);
        }

        $booking->refresh();

        if ($booking->customer_email) {
            try {
                Mail::to($booking->customer_email)->send(new BookingRefundMail($booking));
            } catch (Throwable $e) {
                Log::warning('Gagal mengirim BookingRefundMail (reject): '.$e->getMessage());
            }
        }

        return back()->with('status', "Pengajuan refund {$booking->booking_code} ditolak.");
    }
}
