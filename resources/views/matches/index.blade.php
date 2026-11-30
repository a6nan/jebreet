<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Main Bersama (Mabar) - JEBREET!</title></head>
<body>
    <a href="{{ route('home') }}">&larr; Home</a>
    <h1>Main Bersama & Cari Lawan Sparring</h1>

    @if(session('status')) <p style="color:green;">{{ session('status') }}</p> @endif
    @if($errors->any()) <p style="color:red;">{{ $errors->first() }}</p> @endif

    <form method="GET" action="{{ route('matches.index') }}">
        <select name="sport_type">
            <option value="">Semua Olahraga</option>
            <option value="futsal" @selected(request('sport_type')==='futsal')>Futsal</option>
            <option value="badminton" @selected(request('sport_type')==='badminton')>Badminton</option>
            <option value="padel" @selected(request('sport_type')==='padel')>Padel</option>
            <option value="basket" @selected(request('sport_type')==='basket')>Basket</option>
            <option value="mini_soccer" @selected(request('sport_type')==='mini_soccer')>Mini Soccer</option>
        </select>
        <select name="skill_level">
            <option value="">Semua Level</option>
            <option value="all">Semua Level</option>
            <option value="beginner">Pemula (Beginner)</option>
            <option value="intermediate">Menengah (Intermediate)</option>
            <option value="competitive">Kompetitif</option>
        </select>
        <button type="submit">Filter Room</button>
    </form>

    @auth
    <hr>
    <h3>Buat Room Main Bersama Baru</h3>
    <form method="POST" action="{{ route('matches.store') }}">
        @csrf
        <input type="text" name="title" placeholder="Judul mabar (misal: Mabar Futsal Santai)" required>
        <select name="match_type">
            <option value="open_play">Open Play (Patungan)</option>
            <option value="sparring">Sparring Tim</option>
        </select>
        <input type="text" name="sport_type" placeholder="Olahraga (futsal/badminton)" required>
        <select name="skill_level">
            <option value="all">Semua Level</option>
            <option value="beginner">Beginner</option>
            <option value="intermediate">Intermediate</option>
            <option value="competitive">Competitive</option>
        </select><br><br>

        @if($myConfirmedBookings->isNotEmpty())
            <label>Pilih dari Jadwal Booking Saya (Opsional):</label>
            <select name="booking_id">
                <option value="">-- Atau isi manual di bawah --</option>
                @foreach($myConfirmedBookings as $b)
                    <option value="{{ $b->id }}">{{ $b->booking_code }} - {{ $b->court->venue->name }} ({{ $b->booking_date->format('d/m') }} {{ substr($b->start_time,0,5) }})</option>
                @endforeach
            </select><br><br>
        @endif

        <select name="venue_id">
            <option value="">Pilih Venue (jika manual)</option>
            @foreach($venues as $v)
                <option value="{{ $v->id }}">{{ $v->name }} ({{ $v->city }})</option>
            @endforeach
        </select>
        <input type="date" name="match_date" min="{{ now()->toDateString() }}">
        <input type="time" name="start_time" value="19:00">
        <input type="time" name="end_time" value="21:00"><br><br>

        <input type="number" name="max_players" placeholder="Kuota pemain (misal 10)" min="2" required>
        <input type="number" name="cost_per_person" placeholder="Patungan / orang (Rp)" min="0" required>
        <input type="text" name="description" placeholder="Catatan tambahan">
        <button type="submit">Publikasikan Room</button>
    </form>
    @endauth

    <hr>
    <h2>Daftar Room Terbuka</h2>
    @forelse($matches as $m)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <strong>{{ $m->title }}</strong> [{{ strtoupper($m->match_type) }} - {{ strtoupper($m->sport_type) }}] | Level: {{ ucfirst($m->skill_level) }}<br>
            Venue: {{ $m->venue->name ?? $m->booking?->court?->venue?->name ?? '-' }} |
            Jadwal: {{ $m->match_date->format('d M Y') }} ({{ substr($m->start_time,0,5) }} - {{ substr($m->end_time,0,5) }})<br>
            Host: {{ $m->creator->name }} | Patungan: Rp {{ number_format($m->cost_per_person) }}/orang |
            Kuota: <strong>{{ $m->participants->where('status','approved')->count() }}/{{ $m->max_players }}</strong> ({{ strtoupper($m->status) }})<br>
            Peserta: {{ $m->participants->pluck('user.name')->implode(', ') }}<br>

            @auth
                @if($m->participants->contains('user_id', auth()->id()))
                    @if($m->creator_id !== auth()->id())
                        <form method="POST" action="{{ route('matches.leave', $m) }}" style="display:inline;">
                            @csrf <button type="submit">Keluar Room</button>
                        </form>
                    @endif
                @elseif($m->status === 'open')
                    <form method="POST" action="{{ route('matches.join', $m) }}" style="display:inline;">
                        @csrf <button type="submit">Gabung Main</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}">Login untuk bergabung</a>
            @endauth
        </div>
    @empty
        <p>Belum ada room main bersama yang tersedia.</p>
    @endforelse
</body>
</html>
