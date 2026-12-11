<?php

namespace App\Http\Controllers;

use App\Mail\BookingConfirmedMail;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class MidtransCallbackController extends Controller
{
    public function handle(Request $request, MidtransService $midtrans)
    {
        $orderId = (string) $request->input('order_id');
        $statusCode = (string) $request->input('status_code');
        $grossAmount = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');
        $transactionStatus = (string) $request->input('transaction_status');
        $fraudStatus = (string) $request->input('fraud_status');

        if (! $midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $booking = Booking::where('midtrans_order_id', $orderId)
            ->orWhere('booking_code', $orderId)
            ->first();

        if (! $booking && str_ends_with($orderId, '-PELUNASAN')) {
            $baseCode = substr($orderId, 0, -strlen('-PELUNASAN'));
            $booking = Booking::where('booking_code', $baseCode)->first();
        }

        if (! $booking) {
            return response()->json(['message' => 'Booking not found'], 404);
        }

        $isPelunasan = str_ends_with($orderId, '-PELUNASAN');
        $isPaidEvent = $transactionStatus === 'settlement'
            || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

        if ($isPaidEvent && (
            ($isPelunasan && $booking->payment_status === 'paid')
            || (! $isPelunasan && in_array($booking->payment_status, ['paid', 'dp_paid'], true))
        )) {
            return response()->json(['message' => 'OK']);
        }

        if ($isPaidEvent) {
            $expectedAmount = $isPelunasan ? $booking->remaining_amount : (float) $booking->paid_amount;
            if (abs((float) $grossAmount - $expectedAmount) >= 1.0) {
                return response()->json(['message' => 'Invalid gross amount'], 422);
            }
        }

        $midtrans->applyTransactionStatus($booking, $transactionStatus, $fraudStatus, $orderId);

        if ($isPaidEvent) {
            $booking->refresh();
            $booking->load('court.venue');

            AdminNotification::create([
                'title' => ($isPelunasan ? 'Pelunasan DP Diterima: ' : 'Pembayaran Diterima: ').$booking->booking_code,
                'message' => "Pembayaran {$booking->customer_name} sebesar Rp ".number_format($isPelunasan ? $booking->total_price : $booking->paid_amount)." berhasil ({$booking->payment_status}).",
                'link' => route('admin.bookings.index'),
                'is_read' => false,
            ]);

            try {
                if ($booking->customer_email) {
                    Mail::to($booking->customer_email)->send(new BookingConfirmedMail($booking));
                }
            } catch (Throwable $e) {
                Log::warning('Gagal mengirim BookingConfirmedMail: '.$e->getMessage());
            }
        }

        return response()->json(['message' => 'OK']);
    }
}
