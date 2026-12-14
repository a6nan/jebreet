<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $booking->refund_status === 'completed' ? 'Refund Selesai' : 'Pembaruan Pengajuan Refund' }} {{ $booking->booking_code }}</title>
</head>
<body style="margin:0;padding:24px 12px;background-color:#f7f6f0;font-family:Arial,Helvetica,sans-serif;color:#073f36;">
    @php
        $isCompleted = $booking->refund_status === 'completed';
        $badgeLabel = $isCompleted ? 'Refund Selesai' : 'Refund Ditolak';
        $badgeBg = $isCompleted ? '#dbe6b7' : '#f8d7da';
        $badgeColor = $isCompleted ? '#073f36' : '#842029';
    @endphp

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background-color:#ffffff;border:1px solid #dce4db;border-radius:16px;overflow:hidden;">
        <tr>
            <td style="background-color:#003f36;padding:24px 28px;color:#ffffff;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td>
                            <div style="font-size:20px;font-weight:bold;letter-spacing:0.5px;">JEBREET</div>
                            <div style="margin-top:4px;font-size:12px;color:#cbdbcb;">
                                STATUS PENGEMBALIAN DANA
                            </div>
                        </td>
                        <td align="right" style="vertical-align:top;">
                            <span style="display:inline-block;padding:5px 12px;border-radius:999px;background-color:{{ $badgeBg }};color:{{ $badgeColor }};font-size:11px;font-weight:bold;">
                                {{ $badgeLabel }}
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
                    @if($isCompleted)
                        Dana refund untuk booking <strong>{{ $booking->booking_code }}</strong> sudah ditransfer oleh tim admin. Kamu bisa melihat bukti transfernya langsung di halaman detail booking.
                    @else
                        Pengajuan refund untuk booking <strong>{{ $booking->booking_code }}</strong> belum dapat disetujui. Cek catatan dari admin di bawah untuk detailnya.
                    @endif
                </p>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#faf9f4;border:1px solid #dce4db;border-radius:12px;margin-bottom:18px;">
                    <tr>
                        <td style="padding:14px 16px;font-size:13px;line-height:1.6;">
                            <div style="margin-bottom:4px;"><strong>Kode Booking:</strong> {{ $booking->booking_code }}</div>
                            <div style="margin-bottom:4px;"><strong>Venue:</strong> {{ $booking->court->venue->name }} ({{ $booking->court->venue->city }})</div>
                            <div style="margin-bottom:4px;"><strong>Lapangan:</strong> {{ $booking->court->name }}</div>
                            <div><strong>Jadwal Main:</strong> {{ $booking->booking_date->format('d M Y') }}, {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration_hours }} jam)</div>
                        </td>
                    </tr>
                </table>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:13px;margin-bottom:18px;">
                    <tr>
                        <td colspan="2" style="padding:0 0 8px 0;font-size:14px;font-weight:bold;border-bottom:1px solid #dce4db;">
                            Rincian Refund
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 0;color:#586a60;">Nominal Refund</td>
                        <td align="right" style="padding:8px 0;font-weight:bold;font-size:15px;">Rp {{ number_format($booking->refund_amount ?? $booking->paid_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0;color:#586a60;">Bank / E-Wallet Tujuan</td>
                        <td align="right" style="padding:6px 0;">{{ $booking->refund_bank_name ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0;color:#586a60;">Nomor Rekening / Akun</td>
                        <td align="right" style="padding:6px 0;">{{ $booking->refund_account_number ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0;color:#586a60;">Atas Nama</td>
                        <td align="right" style="padding:6px 0;">{{ $booking->refund_account_holder ?: '-' }}</td>
                    </tr>
                    @if($booking->refund_processed_at)
                        <tr>
                            <td style="padding:6px 0;color:#586a60;">Tanggal Diproses</td>
                            <td align="right" style="padding:6px 0;">{{ $booking->refund_processed_at->format('d M Y H:i') }}</td>
                        </tr>
                    @endif
                    @if($booking->refund_admin_note)
                        <tr>
                            <td style="padding:6px 0;color:#586a60;vertical-align:top;">Catatan Admin</td>
                            <td align="right" style="padding:6px 0;color:#073f36;">{{ $booking->refund_admin_note }}</td>
                        </tr>
                    @endif
                </table>

                <div style="text-align:center;margin:22px 0 6px 0;">
                    <a
                        href="{{ route('bookings.show', $booking) }}"
                        style="display:inline-block;padding:12px 24px;background-color:#073f36;color:#ffffff;text-decoration:none;border-radius:10px;font-size:14px;font-weight:bold;"
                    >
                        {{ $isCompleted ? 'Lihat Detail & Bukti Transfer' : 'Lihat Detail Booking' }}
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
