<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>{{ $venue->name }} - JEBREET!</title></head>
<body>
    <a href="{{ route('venues.explore') }}">&larr; Kembali ke Explore</a>
    <h1>{{ $venue->name }}</h1>
    <img src="{{ $venue->image_url }}" alt="{{ $venue->name }}" width="400" style="display:block; margin-bottom:10px;">
    <p><strong>Lokasi:</strong> {{ $venue->address }}, {{ $venue->city }}
        @if($venue->maps_url) (<a href="{{ $venue->maps_url }}" target="_blank">Buka Peta</a>) @endif
    </p>
    <p><strong>Jam Operasional:</strong> {{ substr($venue->open_time, 0, 5) }} - {{ substr($venue->close_time, 0, 5) }}</p>
    <p><strong>Deskripsi:</strong> {{ $venue->description }}</p>
    <p><strong>Fasilitas:</strong> {{ implode(', ', $venue->facilities ?? []) }}</p>
    <p><strong>Kebijakan Reschedule:</strong> {{ $venue->reschedule_policy }}</p>
    <p><strong>Kebijakan Pembatalan:</strong> {{ $venue->cancellation_policy }}</p>

    <h2>Daftar Lapangan (Courts)</h2>
    <ul>
        @foreach($venue->courts as $court)
            <li style="margin-bottom:10px;">
            <img src="{{ $court->image_url }}" alt="{{ $court->name }}" width="160" style="display:block; margin-bottom:4px;">
            <strong>{{ $court->name }}</strong> ({{ ucfirst($court->sport_type) }} - {{ $court->surface_type }})
            | Weekday: Rp {{ number_format($court->price_per_hour) }}/jam
            @if($court->weekend_price_per_hour)
                | Weekend: Rp {{ number_format($court->weekend_price_per_hour) }}/jam
            @endif
        </li>
        @endforeach
    </ul>

    <p>
        <a href="{{ route('bookings.create', $venue) }}">
            <button type="button"><strong>Cek Ketersediaan & Booking Sekarang</strong></button>
        </a>
    </p>

    <hr>
    <h2>Ulasan Penyewa (Rating Rata-rata: {{ $venue->average_rating ?: '-' }}/5)</h2>
    @forelse($venue->visibleReviews as $review)
        <div style="border-bottom:1px solid #eee; padding:6px 0;">
            <strong>{{ $review->user->name }}</strong> ({{ $review->rating }}/5): {{ $review->comment }}
        </div>
    @empty
        <p>Belum ada ulasan untuk venue ini.</p>
    @endforelse
</body>
</html>
