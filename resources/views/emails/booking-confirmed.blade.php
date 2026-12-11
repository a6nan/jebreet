<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ($mode ?? 'receipt') === 'invoice' ? 'Invoice Pembayaran' : 'E-Receipt & E-Ticket' }} {{ $booking->booking_code }}</title>
</head>
<body style="margin:0;padding:24px 12px;background-color:#f7f6f0;font-family:Arial,Helvetica,sans-serif;color:#073f36;">
    @php
        $isInvoice = ($mode ?? 'receipt') === 'invoice';
        $paymentStatusLabel = match($booking->payment_status) {
            'paid' => 'Lunas',
            'dp_paid' => 'DP Lunas',
            'expired' => 'Kedaluwarsa',
            'failed' => 'Gagal',
            default => 'Menunggu Pembayaran',
        };
        $bookingStatusLabel = match($booking->booking_status) {
            'confirmed' => 'Terkonfirmasi',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => 'Menunggu',
        };
        $paymentMethodLabel = match($booking->payment_method) {
            'QRIS' => 'QRIS',
            'BCA_VA' => 'Virtual Account BCA',
            'MANDIRI_VA' => 'Virtual Account Mandiri',
            'BRI_VA' => 'Virtual Account BRI',
            'BNI_VA' => 'Virtual Account BNI',
            default => $booking->payment_method ?? '-',
        };
        $paymentTypeLabel = $booking->payment_type === 'dp' ? 'DP 50%' : 'Lunas 100%';
    @endphp

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background-color:#ffffff;border:1px solid #dce4db;border-radius:16px;overflow:hidden;">
        <tr>
            <td style="background-color:#003f36;padding:24px 28px;color:#ffffff;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td>
                            <div style="font-size:20px;font-weight:bold;letter-spacing:0.5px;">JEBREET</div>
                            <div style="margin-top:4px;font-size:12px;color:#cbdbcb;">
                                {{ $isInvoice ? 'INVOICE PEMBAYARAN' : 'E-RECEIPT & E-TICKET' }}
                            </div>
                        </td>
                        <td align="right" style="vertical-align:top;">
                            <span style="display:inline-block;padding:5px 12px;border-radius:999px;background-color:#dbe6b7;color:#073f36;font-size:11px;font-weight:bold;">
                                {{ $paymentStatusLabel }}
                            </span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td style="padding:24px 28px;">
                <p style="margin:0 0 8px 0;font-size:15px;">Halo <strong>{{ $booking->customer_name }}</strong>,</p>
                <p style="margin:0 0 18px 0;font-size:14px;line-height:1.5;color:#4b7062;">
                    @if($isInvoice)
                        Pesanan lapangan kamu sudah dibuat. Segera selesaikan pembayaran sebelum batas waktu berakhir agar slotmu aman.
                    @else
                        Pembayaran kamu sudah kami terima. Simpan email ini sebagai bukti pembayaran resmi (e-receipt) dan tunjukkan kode booking saat tiba di venue.
                    @endif
                </p>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#faf9f4;border:1px solid #dce4db;border-radius:12px;margin-bottom:18px;">
                    <tr>
                        <td style="padding:14px 16px;font-size:13px;line-height:1.6;">
                            <div style="margin-bottom:4px;"><strong>Kode Booking:</strong> {{ $booking->booking_code }}</div>
                            <div style="margin-bottom:4px;"><strong>Status Booking:</strong> {{ $bookingStatusLabel }}</div>
                            <div style="margin-bottom:4px;"><strong>Venue:</strong> {{ $booking->court->venue->name }} ({{ $booking->court->venue->city }})</div>
                            @if($booking->court->venue->address)
                                <div style="margin-bottom:4px;"><strong>Alamat:</strong> {{ $booking->court->venue->address }}</div>
                            @endif
                            <div style="margin-bottom:4px;"><strong>Lapangan:</strong> {{ $booking->court->name }}</div>
                            <div style="margin-bottom:4px;"><strong>Jadwal Main:</strong> {{ $booking->booking_date->format('d M Y') }}, {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration_hours }} jam)</div>
                            <div><strong>Pemesan:</strong> {{ $booking->customer_name }} ({{ $booking->customer_phone ?: '-' }} | {{ $booking->customer_email }})</div>
                        </td>
                    </tr>
                </table>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:13px;margin-bottom:18px;">
                    <tr>
                        <td colspan="2" style="padding:0 0 8px 0;font-size:14px;font-weight:bold;border-bottom:1px solid #dce4db;">
                            Rincian Pembayaran
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;color:#586a60;">Sewa Lapangan ({{ $booking->duration_hours }} jam)</td>
                        <td align="right" style="padding:8px 0;font-weight:bold;">Rp {{ number_format($booking->subtotal_price, 0, ',', '.') }}</td>
                    </tr>
                    @if(! empty($booking->addons))
                        <tr>
                            <td style="padding:6px 0;color:#586a60;">
                                Add-ons (@foreach($booking->addons as $addon){{ $addon['name'] ?? $addon['code'] }}@if(! $loop->last), @endif @endforeach)
                            </td>
                            <td align="right" style="padding:6px 0;font-weight:bold;">Rp {{ number_format($booking->addons_total ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    @if(($booking->discount_amount ?? 0) > 0)
                        <tr>
                            <td style="padding:6px 0;color:#177b6d;">Diskon Voucher {{ $booking->voucher_code ? '('.$booking->voucher_code.')' : '' }}</td>
                            <td align="right" style="padding:6px 0;color:#177b6d;font-weight:bold;">-Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    @if(($booking->points_discount ?? 0) > 0)
                        <tr>
                            <td style="padding:6px 0;color:#177b6d;">Potongan Jebreet Points ({{ number_format($booking->points_used ?? 0, 0, ',', '.') }} poin)</td>
                            <td align="right" style="padding:6px 0;color:#177b6d;font-weight:bold;">-Rp {{ number_format($booking->points_discount, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="padding:10px 0 6px 0;border-top:1px solid #dce4db;font-weight:bold;">Total Tagihan ({{ $paymentTypeLabel }})</td>
                        <td align="right" style="padding:10px 0 6px 0;border-top:1px solid #dce4db;font-weight:bold;font-size:15px;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0;color:#177b6d;">{{ $isInvoice ? 'Nominal Pembayaran Awal' : 'Sudah Dibayar' }}</td>
                        <td align="right" style="padding:6px 0;color:#177b6d;font-weight:bold;">Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}</td>
                    </tr>
                    @if($booking->remaining_amount > 0)
                        <tr>
                            <td style="padding:6px 0;color:#9b6500;">Sisa Tagihan (DP 50%)</td>
                            <td align="right" style="padding:6px 0;color:#9b6500;font-weight:bold;">Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td style="padding:6px 0;color:#586a60;">Metode Pembayaran</td>
                        <td align="right" style="padding:6px 0;">{{ $paymentMethodLabel }}</td>
                    </tr>
                    @if($isInvoice && $booking->payment_expires_at)
                        <tr>
                            <td style="padding:6px 0;color:#9b6500;">Batas Waktu Pembayaran</td>
                            <td align="right" style="padding:6px 0;color:#9b6500;font-weight:bold;">{{ $booking->payment_expires_at->format('d M Y H:i') }}</td>
                        </tr>
                    @endif
                </table>

                <div style="text-align:center;margin:22px 0 6px 0;">
                    <a
                        href="{{ $isInvoice ? route('bookings.show', $booking) : route('bookings.receipt', $booking) }}"
                        style="display:inline-block;padding:12px 24px;background-color:#073f36;color:#ffffff;text-decoration:none;border-radius:10px;font-size:14px;font-weight:bold;"
                    >
                        {{ $isInvoice ? 'Bayar Sekarang' : 'Lihat & Cetak E-Receipt' }}
                    </a>
                </div>
            </td>
        </tr>

        <tr>
            <td style="background-color:#faf9f4;border-top:1px solid #dce4db;padding:16px 28px;font-size:11px;line-height:1.5;color:#586a60;">
                <strong>Jebreet</strong> &bull; Kampus UNESA 1, Gedung A10, Jl. Ketintang Wiyata, Surabaya<br>
                Email: jebreetcourt@gmail.com &bull; WhatsApp: +62 813-5703-5751
            </td>
        </tr>
    </table>
</body>
</html>
