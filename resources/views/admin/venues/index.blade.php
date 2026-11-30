<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kelola Venue - Admin</title></head>
<body>
    <a href="{{ route('admin.dashboard') }}">&larr; Dashboard Admin</a>
    <h1>Kelola Venue &amp; Lapangan</h1>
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

            @if(! empty($venue->gallery_urls))
                <div style="margin:6px 0;">
                    <strong>Gallery:</strong><br>
                    @foreach($venue->gallery_urls as $galleryUrl)
                        <img src="{{ $galleryUrl }}" alt="Gallery {{ $venue->name }}" width="80" style="margin-right:6px;">
                    @endforeach
                </div>
            @endif

            <details style="margin:8px 0;">
                <summary>Edit Venue &amp; Upload Multi-Foto Gallery</summary>
                <form method="POST" action="{{ route('admin.venues.update', $venue) }}" enctype="multipart/form-data" style="margin-top:8px;">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" value="{{ $venue->name }}" placeholder="Nama Venue" required>
                    <input type="text" name="city" value="{{ $venue->city }}" placeholder="Kota" required>
                    <input type="text" name="address" value="{{ $venue->address }}" placeholder="Alamat" required>
                    <input type="url" name="maps_url" value="{{ $venue->maps_url }}" placeholder="URL Maps">
                    <input type="time" name="open_time" value="{{ substr($venue->open_time, 0, 5) }}" required>
                    <input type="time" name="close_time" value="{{ substr($venue->close_time, 0, 5) }}" required>
                    <input type="text" name="facilities" value="{{ implode(', ', $venue->facilities ?? []) }}" placeholder="Fasilitas (koma)"><br>
                    <textarea name="description" placeholder="Deskripsi">{{ $venue->description }}</textarea>
                    <textarea name="reschedule_policy" placeholder="Kebijakan Reschedule">{{ $venue->reschedule_policy }}</textarea>
                    <textarea name="cancellation_policy" placeholder="Kebijakan Pembatalan">{{ $venue->cancellation_policy }}</textarea><br>
                    <label>Ganti Foto Utama:</label>
                    <input type="file" name="image" accept="image/*">
                    <label>Tambah Foto Gallery (bisa pilih banyak):</label>
                    <input type="file" name="gallery[]" accept="image/*" multiple>
                    <label><input type="checkbox" name="is_active" value="1" @checked($venue->is_active)> Aktif</label>
                    <button type="submit">Update Venue</button>
                </form>
            </details>

            <ul>
                @foreach($venue->courts as $court)
                    <li style="margin-bottom:8px;">
                        <img src="{{ $court->image_url }}" alt="{{ $court->name }}" width="90" style="vertical-align:middle; margin-right:6px;">
                        {{ $court->name }} [{{ $court->sport_type }}] - Weekday: Rp {{ number_format($court->price_per_hour) }} | Weekend: Rp {{ number_format($court->weekend_price_per_hour ?? $court->price_per_hour) }} | Happy Hour: -{{ $court->happy_hour_discount_percent }}% | Peak Hour: +{{ $court->peak_hour_surcharge_percent }}%
                        <form method="POST" action="{{ route('admin.courts.destroy', $court) }}" style="display:inline;">
                            @csrf @method('DELETE') <button type="submit">Hapus</button>
                        </form>

                        <details style="margin-top:4px;">
                            <summary>Edit Lapangan</summary>
                            <form method="POST" action="{{ route('admin.courts.update', $court) }}" enctype="multipart/form-data" style="margin-top:4px;">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $court->name }}" placeholder="Nama lapangan" required>
                                <input type="text" name="sport_type" value="{{ $court->sport_type }}" placeholder="Kategori olahraga" required>
                                <input type="text" name="surface_type" value="{{ $court->surface_type }}" placeholder="Jenis lantai">
                                <input type="number" name="price_per_hour" value="{{ (int) $court->price_per_hour }}" placeholder="Harga Weekday" required>
                                <input type="number" name="weekend_price_per_hour" value="{{ $court->weekend_price_per_hour ? (int) $court->weekend_price_per_hour : '' }}" placeholder="Harga Weekend">
                                <input type="number" name="happy_hour_discount_percent" value="{{ (int) $court->happy_hour_discount_percent }}" min="0" max="100" placeholder="Diskon Happy Hour (%)">
                                <input type="number" name="peak_hour_surcharge_percent" value="{{ (int) $court->peak_hour_surcharge_percent }}" min="0" max="200" placeholder="Surcharge Peak Hour (%)">
                                <input type="number" name="capacity" value="{{ $court->capacity }}" placeholder="Kapasitas" required>
                                <input type="file" name="image" accept="image/*">
                                <label><input type="checkbox" name="is_active" value="1" @checked($court->is_active)> Aktif</label>
                                <button type="submit">Update Lapangan</button>
                            </form>
                        </details>
                    </li>
                @endforeach
            </ul>

            <form method="POST" action="{{ route('admin.courts.store', $venue) }}" enctype="multipart/form-data">
                @csrf
                <input type="text" name="name" placeholder="Nama lapangan baru" required>
                <input type="text" name="sport_type" placeholder="Olahraga (futsal/badminton/padel)" list="sport-category-list" required>
                <input type="text" name="surface_type" placeholder="Jenis lantai">
                <input type="number" name="price_per_hour" placeholder="Harga Weekday" required>
                <input type="number" name="weekend_price_per_hour" placeholder="Harga Weekend">
                <input type="number" name="happy_hour_discount_percent" value="0" min="0" max="100" placeholder="Diskon Happy Hour (%)">
                <input type="number" name="peak_hour_surcharge_percent" value="0" min="0" max="200" placeholder="Surcharge Peak Hour (%)">
                <input type="number" name="capacity" value="10" required>
                <label>Foto Lapangan:</label>
                <input type="file" name="image" accept="image/*">
                <button type="submit">+ Tambah Lapangan</button>
            </form>
        </div>
    @endforeach

    @isset($categories)
        <datalist id="sport-category-list">
            @foreach($categories as $cat)
                <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
            @endforeach
        </datalist>
    @endisset
</body>
</html>
