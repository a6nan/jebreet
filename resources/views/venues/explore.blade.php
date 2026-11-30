<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Explore Venue - JEBREET!</title></head>
<body>
    <a href="{{ route('home') }}">&larr; Kembali ke Home</a>
    <h1>Eksplorasi & Pencarian Venue</h1>

    <form method="GET" action="{{ route('venues.explore') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Nama venue / kota">
        <select name="sport_type">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(request('sport_type') === $cat)>{{ ucfirst($cat) }}</option>
            @endforeach
        </select>
        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Harga maks/jam">
        <input type="number" step="0.1" name="min_rating" value="{{ request('min_rating') }}" placeholder="Rating min (1-5)">
        <button type="submit">Filter</button>
    </form>
    <hr>

    @forelse($venues as $venue)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <img src="{{ $venue->image_url }}" alt="{{ $venue->name }}" width="260" style="display:block; margin-bottom:8px;">
            <h3>{{ $venue->name }} - {{ $venue->city }}</h3>
            <p>Kategori: {{ $venue->courts->pluck('sport_type')->unique()->implode(', ') }}</p>
            <p>Rating: {{ $venue->average_rating ?: 'Belum ada ulasan' }} | Mulai Rp {{ number_format($venue->starting_price) }}/jam</p>
            <a href="{{ route('venues.show', $venue) }}">Detail & Cek Ketersediaan</a>
        </div>
    @empty
        <p>Venue tidak ditemukan.</p>
    @endforelse
</body>
</html>
