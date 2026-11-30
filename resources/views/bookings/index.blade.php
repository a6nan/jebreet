<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>My Booking - JEBREET!</title></head>
<body>
    <a href="{{ route('home') }}">&larr; Home</a>
    <h1>Daftar Reservasi Saya</h1>

    @forelse($bookings as $b)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <strong>{{ $b->booking_code }}</strong> - {{ $b->court->venue->name }} ({{ $b->court->name }})<br>
            Jadwal: {{ $b->booking_date->format('d M Y') }} | {{ substr($b->start_time,0,5) }} - {{ substr($b->end_time,0,5) }}<br>
            Total: Rp {{ number_format($b->total_price) }} | Status: <strong>{{ strtoupper($b->booking_status) }}</strong> ({{ strtoupper($b->payment_status) }})<br>
            <a href="{{ route('bookings.show', $b) }}">Detail / E-Ticket / Kelola</a>
        </div>
    @empty
        <p>Belum ada riwayat booking.</p>
    @endforelse
</body>
</html>
