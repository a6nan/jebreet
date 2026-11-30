<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>My Booking - JEBREET!</title></head>
<body>
    <a href="{{ route('home') }}">&larr; Home</a>
    <h1>Daftar Reservasi Saya</h1>

    <div style="border:1px solid #ccc; padding:10px; margin-bottom:12px;">
        <strong>Badge Loyalitas:</strong> {{ auth()->user()->badge }} |
        <strong>Saldo Jebreet Points:</strong> {{ number_format(auth()->user()->points ?? 0) }} poin
    </div>

    @forelse($bookings as $b)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <strong>{{ $b->booking_code }}</strong> - {{ $b->court->venue->name }} ({{ $b->court->name }})<br>
            Jadwal: {{ $b->booking_date->format('d M Y') }} | {{ substr($b->start_time,0,5) }} - {{ substr($b->end_time,0,5) }}<br>
            Total: Rp {{ number_format($b->total_price) }} | Status: <strong>{{ strtoupper($b->booking_status) }}</strong> ({{ strtoupper($b->payment_status) }})<br>
            @if(($b->points_used ?? 0) > 0 || ($b->points_earned ?? 0) > 0)
                <small>
                    Poin Ditukar: {{ number_format($b->points_used ?? 0) }} poin (-Rp {{ number_format($b->points_discount ?? 0) }}) |
                    Poin Didapat{{ $b->payment_status === 'paid' ? '' : ' (saat lunas)' }}: +{{ number_format($b->points_earned ?? 0) }} poin
                </small><br>
            @endif
            <a href="{{ route('bookings.show', $b) }}">Detail / E-Ticket / Kelola</a>
        </div>
    @empty
        <p>Belum ada riwayat booking.</p>
    @endforelse
</body>
</html>
