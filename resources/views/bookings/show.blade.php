<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Detail Booking {{ $booking->booking_code }}</title></head>
<body>
    <a href="{{ route('bookings.index') }}">&larr; My Booking</a>
    <h1>Detail & E-Ticket: {{ $booking->booking_code }}</h1>

    @if(session('status')) <p style="color:green;">{{ session('status') }}</p> @endif
    @if($errors->any()) <p style="color:red;">{{ $errors->first() }}</p> @endif

    <p><strong>Venue:</strong> {{ $booking->court->venue->name }} - {{ $booking->court->name }}</p>
    <p><strong>Pemesan:</strong> {{ $booking->customer_name }} ({{ $booking->customer_phone }})</p>
    <p><strong>Jadwal:</strong> {{ $booking->booking_date->format('d M Y') }}, {{ substr($booking->start_time,0,5) }} - {{ substr($booking->end_time,0,5) }} ({{ $booking->duration_hours }} jam)</p>
    @if(! empty($booking->addons))
        <p>
            <strong>Add-ons:</strong>
            @foreach($booking->addons as $addon)
                {{ $addon['name'] ?? $addon['code'] }} (Rp {{ number_format($addon['price'] ?? 0) }})@if(! $loop->last), @endif
            @endforeach
            | Total Add-ons: Rp {{ number_format($booking->addons_total ?? 0) }}
        </p>
    @endif
    <p><strong>Total Tagihan:</strong> Rp {{ number_format($booking->total_price) }} (Dibayar: Rp {{ number_format($booking->paid_amount) }} - {{ strtoupper($booking->payment_type) }})</p>
    @if(($booking->points_used ?? 0) > 0 || ($booking->points_earned ?? 0) > 0)
        <p>
            <strong>Jebreet Points:</strong>
            Ditukar {{ number_format($booking->points_used ?? 0) }} poin (-Rp {{ number_format($booking->points_discount ?? 0) }}) |
            Poin Didapat{{ $booking->payment_status === 'paid' ? '' : ' (saat lunas)' }}: +{{ number_format($booking->points_earned ?? 0) }} poin
        </p>
    @endif
    @if($booking->payment_status === 'dp_paid' && $booking->remaining_amount > 0)
        <p><strong>Sisa Tagihan (DP 50%):</strong> Rp {{ number_format($booking->remaining_amount) }}</p>
    @endif
    <p><strong>Status Booking:</strong> {{ strtoupper($booking->booking_status) }} | <strong>Status Pembayaran:</strong> {{ strtoupper($booking->payment_status) }}</p>

    @php
        $isPelunasanMode = $booking->payment_status === 'dp_paid' && $booking->booking_status !== 'cancelled' && $booking->remaining_amount > 0;
        $hasPelunasanToken = $booking->snap_token && str_ends_with((string) $booking->midtrans_order_id, '-PELUNASAN');
    @endphp

    @if(($booking->payment_status === 'unpaid' && $booking->booking_status !== 'cancelled') || $isPelunasanMode)
        <hr>
        <h3>Pembayaran Midtrans ({{ $booking->payment_method }})</h3>

        @if($isPelunasanMode)
            <p>Sisa tagihan DP 50% yang harus dilunasi: <strong>Rp {{ number_format($booking->remaining_amount) }}</strong></p>

            <form method="POST" action="{{ route('bookings.pay-remaining', $booking) }}" style="margin-bottom:10px;">
                @csrf
                <button type="submit">Lunasi Sisa DP 50% via Midtrans</button>
            </form>

            @if($hasPelunasanToken)
                <button type="button" id="pay-button">Bayar Pelunasan Sekarang (Midtrans Snap)</button>
                @if($booking->payment_url)
                    <a href="{{ $booking->payment_url }}" target="_blank" style="margin-left:10px;">Buka Halaman Pembayaran</a>
                @endif

                <form id="verify-payment-form" method="POST" action="{{ route('bookings.pay', $booking) }}" style="margin-top:10px;">
                    @csrf
                    <button type="submit">Cek Status Pelunasan Midtrans</button>
                </form>
            @endif
        @else
            <p>Nominal yang harus dibayar: <strong>Rp {{ number_format($booking->paid_amount) }}</strong></p>
            @if($booking->payment_expires_at)
                <p>Batas waktu pembayaran: {{ $booking->payment_expires_at->format('d M Y H:i') }}</p>
            @endif

            @if($booking->snap_token)
                <button type="button" id="pay-button">Bayar Sekarang (Midtrans Snap)</button>
                @if($booking->payment_url)
                    <a href="{{ $booking->payment_url }}" target="_blank" style="margin-left:10px;">Buka Halaman Pembayaran</a>
                @endif
            @endif

            <form id="verify-payment-form" method="POST" action="{{ route('bookings.pay', $booking) }}" style="margin-top:10px;">
                @csrf
                <button type="submit">
                    {{ $booking->snap_token ? 'Cek Status Pembayaran Midtrans' : 'Buat Token Pembayaran Midtrans' }}
                </button>
            </form>
        @endif

        @if(($booking->payment_status === 'unpaid' || $hasPelunasanToken) && $booking->snap_token && config('services.midtrans.client_key'))
            @php
                $isMidtransProd = filter_var(config('services.midtrans.is_production'), FILTER_VALIDATE_BOOLEAN);
                $snapJsUrl = $isMidtransProd
                    ? 'https://app.midtrans.com/snap/snap.js'
                    : 'https://app.sandbox.midtrans.com/snap/snap.js';
            @endphp
            <script src="{{ $snapJsUrl }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
            <script>
                document.getElementById('pay-button')?.addEventListener('click', function () {
                    window.snap.pay(@json($booking->snap_token), {
                        onSuccess: function () {
                            document.getElementById('verify-payment-form')?.submit();
                        },
                        onPending: function () {
                            document.getElementById('verify-payment-form')?.submit();
                        },
                        onError: function () {
                            alert('Pembayaran gagal diproses oleh Midtrans.');
                        }
                    });
                });
            </script>
        @endif
    @endif

    @if(in_array($booking->booking_status, ['pending', 'confirmed']))
        <hr>
        <h3>Reschedule Jadwal (Sisa kuota: {{ max(0, 1 - $booking->reschedule_count) }}x)</h3>
        <form method="POST" action="{{ route('bookings.reschedule', $booking) }}">
            @csrf
            <input type="date" name="new_date" min="{{ now()->toDateString() }}" required>
            <input type="number" name="new_start_hour" min="7" max="22" placeholder="Jam mulai (misal 19)" required>
            <button type="submit">Ajukan Reschedule</button>
        </form>

        <h3>Pembatalan</h3>
        <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
            @csrf
            <button type="submit">Batalkan Booking</button>
        </form>
    @endif

    @if($booking->booking_status === 'completed')
        <hr>
        <h3>Kirim Rating & Ulasan Venue</h3>
        <form method="POST" action="{{ route('reviews.store', $booking) }}">
            @csrf
            <label>Rating (1-5):</label>
            <input type="number" name="rating" min="1" max="5" value="{{ $booking->review->rating ?? 5 }}" required><br>
            <textarea name="comment" placeholder="Tulis pengalaman bermain di sini...">{{ $booking->review->comment ?? '' }}</textarea><br>
            <button type="submit">Simpan Ulasan</button>
        </form>
    @endif
</body>
</html>
