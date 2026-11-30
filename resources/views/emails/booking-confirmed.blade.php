<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket Booking {{ $booking->booking_code }}</title>
</head>
<body>
    <h2>E-Ticket Reservasi Lapangan - JEBREET!</h2>
    <p>Halo <strong>{{ $booking->customer_name }}</strong>,</p>
    <p>Pembayaran kamu telah kami terima. Berikut detail E-Ticket reservasi kamu:</p>

    <table cellpadding="6" cellspacing="0" border="1">
        <tr>
            <td><strong>Kode Booking</strong></td>
            <td>{{ $booking->booking_code }}</td>
        </tr>
        <tr>
            <td><strong>Venue</strong></td>
            <td>{{ $booking->court->venue->name }} ({{ $booking->court->venue->city }})</td>
        </tr>
        <tr>
            <td><strong>Lapangan</strong></td>
            <td>{{ $booking->court->name }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal &amp; Jam</strong></td>
            <td>{{ $booking->booking_date->format('d M Y') }}, {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration_hours }} jam)</td>
        </tr>
        @if(! empty($booking->addons))
        <tr>
            <td><strong>Add-ons</strong></td>
            <td>
                @foreach($booking->addons as $addon)
                    {{ $addon['name'] ?? $addon['code'] }} (Rp {{ number_format($addon['price'] ?? 0) }})@if(! $loop->last), @endif
                @endforeach
            </td>
        </tr>
        @endif
        <tr>
            <td><strong>Total Tagihan</strong></td>
            <td>Rp {{ number_format($booking->total_price) }}</td>
        </tr>
        <tr>
            <td><strong>Sudah Dibayar</strong></td>
            <td>Rp {{ number_format($booking->paid_amount) }}</td>
        </tr>
        @if($booking->remaining_amount > 0)
        <tr>
            <td><strong>Sisa Tagihan (DP 50%)</strong></td>
            <td>Rp {{ number_format($booking->remaining_amount) }}</td>
        </tr>
        @endif
        <tr>
            <td><strong>Status Pembayaran</strong></td>
            <td>{{ strtoupper($booking->payment_status) }}</td>
        </tr>
        <tr>
            <td><strong>Status Booking</strong></td>
            <td>{{ strtoupper($booking->booking_status) }}</td>
        </tr>
    </table>

    <p>
        Lihat detail dan kelola booking kamu di:
        <a href="{{ route('bookings.show', $booking) }}">{{ route('bookings.show', $booking) }}</a>
    </p>
    <p>Terima kasih telah bermain bersama JEBREET!</p>
</body>
</html>
