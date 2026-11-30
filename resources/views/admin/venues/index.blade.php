<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kelola Venue - Admin</title></head>
<body>
    <a href="{{ route('admin.dashboard') }}">&larr; Dashboard Admin</a>
    <h1>Kelola Venue & Lapangan</h1>
    @if(session('status')) <p style="color:green;">{{ session('status') }}</p> @endif
    @if($errors->any()) <p style="color:red;">{{ $errors->first() }}</p> @endif

    <h3>Tambah Venue Baru</h3>
    <form method="POST" action="{{ route('admin.venues.store') }}" enctype="multipart/form-data">
        @csrf
        <input type="text" name="name" placeholder="Nama Venue" required>
        <input type="text" name="city" placeholder="Kota" required>
        <input type="text" name="address" placeholder="Alamat lengkap" required>
        <input type="time" name="open_time" value="08:00" required>
        <input type="time" name="close_time" value="23:00" required>
        <input type="text" name="facilities" placeholder="Fasilitas (pisahkan koma)">
        <label>Foto Venue:</label>
        <input type="file" name="image" accept="image/*">
        <button type="submit">Simpan Venue</button>
    </form>
    <hr>

    @foreach($venues as $venue)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:15px;">
            <img src="{{ $venue->image_url }}" alt="{{ $venue->name }}" width="160" style="display:block; margin-bottom:6px;">
            <strong>{{ $venue->name }}</strong> ({{ $venue->city }})
            <form method="POST" action="{{ route('admin.venues.destroy', $venue) }}" style="display:inline;">
                @csrf @method('DELETE') <button type="submit">Hapus Venue</button>
            </form>

            <ul>
                @foreach($venue->courts as $court)
                    <li style="margin-bottom:8px;">
                        <img src="{{ $court->image_url }}" alt="{{ $court->name }}" width="90" style="vertical-align:middle; margin-right:6px;">
                        {{ $court->name }} [{{ $court->sport_type }}] - Weekday: Rp {{ number_format($court->price_per_hour) }} | Weekend: Rp {{ number_format($court->weekend_price_per_hour ?? $court->price_per_hour) }}
                        <form method="POST" action="{{ route('admin.courts.destroy', $court) }}" style="display:inline;">
                            @csrf @method('DELETE') <button type="submit">Hapus</button>
                        </form>
                    </li>
                @endforeach
            </ul>

            <form method="POST" action="{{ route('admin.courts.store', $venue) }}" enctype="multipart/form-data">
                @csrf
                <input type="text" name="name" placeholder="Nama lapangan baru" required>
                <input type="text" name="sport_type" placeholder="Olahraga (futsal/badminton/padel)" required>
                <input type="text" name="surface_type" placeholder="Jenis lantai">
                <input type="number" name="price_per_hour" placeholder="Harga Weekday" required>
                <input type="number" name="weekend_price_per_hour" placeholder="Harga Weekend">
                <input type="number" name="capacity" value="10" required>
                <label>Foto Lapangan:</label>
                <input type="file" name="image" accept="image/*">
                <button type="submit">+ Tambah Lapangan</button>
            </form>
        </div>
    @endforeach
</body>
</html>