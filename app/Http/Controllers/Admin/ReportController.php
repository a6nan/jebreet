<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function exportBookingsCsv(): StreamedResponse
    {
        $bookings = Booking::with(['court.venue', 'user'])
            ->whereIn('payment_status', ['paid', 'dp_paid'])
            ->orderByDesc('booking_date')
            ->orderByDesc('id')
            ->get();

        $filename = 'laporan-pendapatan-jebreet-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($bookings) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Booking',
                'Tanggal Main',
                'Jam Main',
                'Venue',
                'Lapangan',
                'Pemesan',
                'Email',
                'No. HP',
                'Subtotal',
                'Add-ons',
                'Diskon',
                'Total Tagihan',
                'Sudah Dibayar',
                'Sisa Tagihan',
                'Tipe Bayar',
                'Status Pembayaran',
                'Status Booking',
                'Metode Pembayaran',
                'Status Refund',
                'Nominal Refund',
            ]);

            foreach ($bookings as $booking) {
                fputcsv($handle, [
                    $this->sanitizeCsvCell($booking->booking_code),
                    $booking->booking_date?->format('Y-m-d'),
                    substr($booking->start_time, 0, 5).' - '.substr($booking->end_time, 0, 5),
                    $this->sanitizeCsvCell($booking->court?->venue?->name ?? '-'),
                    $this->sanitizeCsvCell($booking->court?->name ?? '-'),
                    $this->sanitizeCsvCell($booking->customer_name),
                    $this->sanitizeCsvCell($booking->customer_email),
                    $this->sanitizeCsvCell($booking->customer_phone),
                    (int) round($booking->subtotal_price),
                    (int) round($booking->addons_total ?? 0),
                    (int) round($booking->discount_amount ?? 0),
                    (int) round($booking->total_price),
                    (int) round($booking->paid_amount),
                    (int) round($booking->remaining_amount),
                    strtoupper($booking->payment_type),
                    $booking->payment_status,
                    $booking->booking_status,
                    $this->sanitizeCsvCell($booking->payment_method ?? '-'),
                    $booking->refund_status ?? '-',
                    (int) round($booking->refund_amount ?? 0),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function sanitizeCsvCell(?string $value): string
    {
        $text = (string) $value;
        if ($text !== '' && preg_match('/^[\s\x00]*[=+\-@\t\r]/', $text)) {
            return "'".$text;
        }

        return $text;
    }
}
