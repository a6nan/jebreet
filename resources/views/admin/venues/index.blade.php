<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Kelola Venue - Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36]">

    <div class="min-h-screen flex flex-col lg:flex-row">
        @include('admin.partials.sidebar', ['active' => 'venues', 'mobileTitle' => 'Kelola Venue'])

        {{-- MAIN CONTENT --}}
        <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 xl:p-10">
            <div class="max-w-[1160px] mx-auto space-y-6">

                {{-- Back & Header --}}
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-[#073f36] hover:opacity-80 transition-opacity">
                        <img src="{{ asset('assets/figma/explore/23532.svg') }}" alt="" class="w-4 h-4">
                        <span>Dashboard Admin</span>
                    </a>

                    <h1 class="mt-3 font-['Poppins',sans-serif] font-bold text-[24px] sm:text-[28px] leading-[1.3] text-[#073f36]">
                        Kelola Venue &amp; Lapangan
                    </h1>
                    <p class="mt-1 text-[13px] sm:text-[14px] text-[#586a60]">
                        Tambah arena baru, atur jam operasional, galeri foto, serta tarif dinamis per unit lapangan.
                    </p>
                </div>

                {{-- Flash & Validation --}}
                @if(session('status'))
                    <div class="rounded-[14px] bg-[#e8ede2] border border-[#c1dcc9] px-4 py-3 text-[13px] text-[#073f36] font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-[14px] bg-red-50 border border-red-200 px-4 py-3 text-[13px] text-red-700 font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Tambah Venue Baru --}}
                <section class="bg-white border border-[#dce4db] rounded-[20px] p-5">
                    <h2 class="font-['Poppins',sans-serif] font-bold text-[17px] text-[#073f36] mb-4">
                        Tambah Venue Baru
                    </h2>

                    <form method="POST" action="{{ route('admin.venues.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
                        @csrf
                        <div class="lg:col-span-3">
                            <label class="block font-semibold text-[12px] text-[#073f36] mb-1">Nama Venue</label>
                            <input type="text" name="name" placeholder="Nama Venue" required class="w-full h-[42px] px-3 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] focus:outline-none">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block font-semibold text-[12px] text-[#073f36] mb-1">Kota</label>
                            <input type="text" name="city" placeholder="Kota" required class="w-full h-[42px] px-3 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] focus:outline-none">
                        </div>

                        <div class="lg:col-span-4">
                            <label class="block font-semibold text-[12px] text-[#073f36] mb-1">Alamat Lengkap</label>
                            <input type="text" name="address" placeholder="Alamat lengkap" required class="w-full h-[42px] px-3 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] focus:outline-none">
                        </div>

                        <div class="lg:col-span-3 grid grid-cols-2 gap-2">
                            <div>
                                <label class="block font-semibold text-[12px] text-[#073f36] mb-1">Buka</label>
                                <input type="time" name="open_time" value="08:00" required class="w-full h-[42px] px-2.5 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] focus:outline-none">
                            </div>
                            <div>
                                <label class="block font-semibold text-[12px] text-[#073f36] mb-1">Tutup</label>
                                <input type="time" name="close_time" value="23:00" required class="w-full h-[42px] px-2.5 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] focus:outline-none">
                            </div>
                        </div>

                        <div class="lg:col-span-5">
                            <label class="block font-semibold text-[12px] text-[#073f36] mb-1">Fasilitas (pisahkan koma)</label>
                            <input type="text" name="facilities" placeholder="Parkir Luas, Wi-Fi, Kantin" class="w-full h-[42px] px-3 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] focus:outline-none">
                        </div>

                        <div class="lg:col-span-4">
                            <label class="block font-semibold text-[12px] text-[#073f36] mb-1">Foto Venue</label>
                            <input type="file" name="image" accept="image/*" class="w-full text-[12px] text-[#586a60] file:mr-3 file:py-2 file:px-3 file:rounded-[8px] file:border-0 file:bg-[#e6ede3] file:text-[#073f36] file:font-semibold hover:file:bg-[#d7e3d3]">
                        </div>

                        <div class="lg:col-span-3">
                            <button type="submit" class="w-full h-[42px] rounded-[10px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white font-semibold text-[13px] cursor-pointer">
                                Simpan Venue
                            </button>
                        </div>
                    </form>
                </section>

                {{-- Daftar Venue --}}
                <section class="space-y-6">
                    @foreach($venues as $venue)
                        <article class="bg-white border border-[#dce4db] rounded-[20px] overflow-hidden">
                            {{-- Venue Header --}}
                            <div class="bg-[#faf9f4] p-5 border-b border-[#dce4db] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="flex items-start sm:items-center gap-4 min-w-0">
                                    <img src="{{ $venue->image_url }}" alt="{{ $venue->name }}" class="w-[96px] h-[72px] rounded-[12px] object-cover shrink-0 border border-[#dce4db]">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36] truncate">
                                                {{ $venue->name }}
                                            </h2>
                                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $venue->is_active ? 'bg-[#e6ede3] text-[#073f36]' : 'bg-slate-200 text-slate-600' }}">
                                                {{ $venue->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </div>
                                        <p class="text-[13px] text-[#586a60] mt-0.5">
                                            {{ $venue->city }} &bull; Buka {{ substr($venue->open_time, 0, 5) }} - {{ substr($venue->close_time, 0, 5) }}
                                        </p>
                                        <p class="text-[12px] text-[#586a60] truncate mt-0.5">{{ $venue->address }}</p>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('admin.venues.destroy', $venue) }}" class="shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="h-[36px] px-3.5 rounded-[10px] bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-[12px] transition-colors cursor-pointer">
                                        Hapus Venue
                                    </button>
                                </form>
                            </div>

                            <div class="p-5 space-y-5">
                                {{-- Gallery --}}
                                @if(! empty($venue->gallery_urls))
                                    <div>
                                        <p class="text-[12px] font-semibold text-[#586a60] mb-2">Gallery Foto</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach($venue->gallery_urls as $galleryUrl)
                                                <img src="{{ $galleryUrl }}" alt="Gallery {{ $venue->name }}" class="w-[84px] h-[60px] rounded-[10px] object-cover border border-[#dce4db]">
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Edit Venue Accordion --}}
                                <details class="bg-[#f7f6f0] border border-[#dce4db] rounded-[14px] p-4">
                                    <summary class="font-semibold text-[13px] text-[#073f36] cursor-pointer select-none">
                                        Edit Venue &amp; Galeri Foto
                                    </summary>

                                    <form method="POST" action="{{ route('admin.venues.update', $venue) }}" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                                        @csrf
                                        @method('PUT')

                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#586a60] mb-1">Nama Venue</label>
                                                <input type="text" name="name" value="{{ $venue->name }}" placeholder="Nama Venue" required class="w-full h-[40px] px-3 bg-white border border-[#dce4db] rounded-[10px] text-[13px]">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#586a60] mb-1">Kota</label>
                                                <input type="text" name="city" value="{{ $venue->city }}" placeholder="Kota" required class="w-full h-[40px] px-3 bg-white border border-[#dce4db] rounded-[10px] text-[13px]">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#586a60] mb-1">Alamat</label>
                                                <input type="text" name="address" value="{{ $venue->address }}" placeholder="Alamat" required class="w-full h-[40px] px-3 bg-white border border-[#dce4db] rounded-[10px] text-[13px]">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#586a60] mb-1">URL Google Maps</label>
                                                <input type="url" name="maps_url" value="{{ $venue->maps_url }}" placeholder="URL Maps" class="w-full h-[40px] px-3 bg-white border border-[#dce4db] rounded-[10px] text-[13px]">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#586a60] mb-1">Jam Buka</label>
                                                <input type="time" name="open_time" value="{{ substr($venue->open_time, 0, 5) }}" required class="w-full h-[40px] px-3 bg-white border border-[#dce4db] rounded-[10px] text-[13px]">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#586a60] mb-1">Jam Tutup</label>
                                                <input type="time" name="close_time" value="{{ substr($venue->close_time, 0, 5) }}" required class="w-full h-[40px] px-3 bg-white border border-[#dce4db] rounded-[10px] text-[13px]">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#586a60] mb-1">Fasilitas (koma)</label>
                                                <input type="text" name="facilities" value="{{ implode(', ', $venue->facilities ?? []) }}" placeholder="Fasilitas (koma)" class="w-full h-[40px] px-3 bg-white border border-[#dce4db] rounded-[10px] text-[13px]">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#586a60] mb-1">Deskripsi</label>
                                                <textarea name="description" rows="2" placeholder="Deskripsi" class="w-full p-2.5 bg-white border border-[#dce4db] rounded-[10px] text-[13px]">{{ $venue->description }}</textarea>
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#586a60] mb-1">Kebijakan Reschedule</label>
                                                <textarea name="reschedule_policy" rows="2" placeholder="Kebijakan Reschedule" class="w-full p-2.5 bg-white border border-[#dce4db] rounded-[10px] text-[13px]">{{ $venue->reschedule_policy }}</textarea>
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#586a60] mb-1">Kebijakan Pembatalan</label>
                                                <textarea name="cancellation_policy" rows="2" placeholder="Kebijakan Pembatalan" class="w-full p-2.5 bg-white border border-[#dce4db] rounded-[10px] text-[13px]">{{ $venue->cancellation_policy }}</textarea>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-center">
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#586a60] mb-1">Ganti Foto Utama</label>
                                                <input type="file" name="image" accept="image/*" class="w-full text-[12px] text-[#586a60]">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-semibold text-[#586a60] mb-1">Tambah Foto Gallery (multi)</label>
                                                <input type="file" name="gallery[]" accept="image/*" multiple class="w-full text-[12px] text-[#586a60]">
                                            </div>
                                            <div class="flex items-center justify-between gap-3 pt-3 sm:pt-0">
                                                <label class="inline-flex items-center gap-2 text-[13px] font-medium text-[#073f36] cursor-pointer">
                                                    <input type="checkbox" name="is_active" value="1" @checked($venue->is_active) class="w-4 h-4 accent-[#073f36]">
                                                    <span>Aktif</span>
                                                </label>
                                                <button type="submit" class="h-[38px] px-4 rounded-[10px] bg-[#073f36] hover:bg-[#052e27] text-white font-semibold text-[13px] cursor-pointer">
                                                    Update Venue
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </details>

                                {{-- Daftar Lapangan --}}
                                <div>
                                    <h3 class="font-['Poppins',sans-serif] font-bold text-[15px] text-[#073f36] mb-3">
                                        Unit Lapangan ({{ $venue->courts->count() }})
                                    </h3>

                                    <div class="space-y-3">
                                        @forelse($venue->courts as $court)
                                            <div class="bg-[#faf9f4] border border-[#dce4db] rounded-[14px] p-4 space-y-3">
                                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                                    <div class="flex items-center gap-3 min-w-0">
                                                        <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="w-[76px] h-[54px] rounded-[10px] object-cover shrink-0 border border-[#dce4db]">
                                                        <div class="min-w-0">
                                                            <div class="flex flex-wrap items-center gap-2">
                                                                <p class="font-semibold text-[14px] text-[#073f36]">{{ $court->name }}</p>
                                                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-[#e6ede3] text-[#073f36]">
                                                                    {{ $court->sport_type }}
                                                                </span>
                                                            </div>
                                                            <p class="text-[12px] text-[#586a60] mt-0.5">
                                                                Weekday: <strong class="text-[#073f36]">Rp {{ number_format($court->price_per_hour, 0, ',', '.') }}</strong> &bull;
                                                                Weekend: <strong class="text-[#073f36]">Rp {{ number_format($court->weekend_price_per_hour ?? $court->price_per_hour, 0, ',', '.') }}</strong> &bull;
                                                                Happy Hour: -{{ $court->happy_hour_discount_percent }}% &bull;
                                                                Peak Hour: +{{ $court->peak_hour_surcharge_percent }}%
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <form method="POST" action="{{ route('admin.courts.destroy', $court) }}" class="shrink-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="h-[32px] px-3 rounded-[8px] bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-[12px] cursor-pointer">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>

                                                <details class="bg-white border border-[#dce4db] rounded-[10px] p-3">
                                                    <summary class="text-[12px] font-semibold text-[#073f36] cursor-pointer select-none">
                                                        Edit Lapangan
                                                    </summary>
                                                    <form method="POST" action="{{ route('admin.courts.update', $court) }}" enctype="multipart/form-data" class="mt-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 items-end">
                                                        @csrf
                                                        @method('PUT')
                                                        <div>
                                                            <label class="block text-[11px] text-[#586a60] mb-1">Nama Lapangan</label>
                                                            <input type="text" name="name" value="{{ $court->name }}" placeholder="Nama lapangan" required class="w-full h-[36px] px-2.5 border border-[#dce4db] rounded-[8px] text-[12px]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] text-[#586a60] mb-1">Olahraga</label>
                                                            <input type="text" name="sport_type" value="{{ $court->sport_type }}" placeholder="Kategori olahraga" required class="w-full h-[36px] px-2.5 border border-[#dce4db] rounded-[8px] text-[12px]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] text-[#586a60] mb-1">Jenis Lantai</label>
                                                            <input type="text" name="surface_type" value="{{ $court->surface_type }}" placeholder="Jenis lantai" class="w-full h-[36px] px-2.5 border border-[#dce4db] rounded-[8px] text-[12px]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] text-[#586a60] mb-1">Harga Weekday</label>
                                                            <input type="number" name="price_per_hour" value="{{ (int) $court->price_per_hour }}" placeholder="Harga Weekday" required class="w-full h-[36px] px-2.5 border border-[#dce4db] rounded-[8px] text-[12px]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] text-[#586a60] mb-1">Harga Weekend</label>
                                                            <input type="number" name="weekend_price_per_hour" value="{{ $court->weekend_price_per_hour ? (int) $court->weekend_price_per_hour : '' }}" placeholder="Harga Weekend" class="w-full h-[36px] px-2.5 border border-[#dce4db] rounded-[8px] text-[12px]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] text-[#586a60] mb-1">Diskon Happy Hour (%)</label>
                                                            <input type="number" name="happy_hour_discount_percent" value="{{ (int) $court->happy_hour_discount_percent }}" min="0" max="100" class="w-full h-[36px] px-2.5 border border-[#dce4db] rounded-[8px] text-[12px]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] text-[#586a60] mb-1">Surcharge Peak (%)</label>
                                                            <input type="number" name="peak_hour_surcharge_percent" value="{{ (int) $court->peak_hour_surcharge_percent }}" min="0" max="200" class="w-full h-[36px] px-2.5 border border-[#dce4db] rounded-[8px] text-[12px]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] text-[#586a60] mb-1">Kapasitas</label>
                                                            <input type="number" name="capacity" value="{{ $court->capacity }}" placeholder="Kapasitas" required class="w-full h-[36px] px-2.5 border border-[#dce4db] rounded-[8px] text-[12px]">
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] text-[#586a60] mb-1">Foto Lapangan</label>
                                                            <input type="file" name="image" accept="image/*" class="w-full text-[11px] text-[#586a60]">
                                                        </div>
                                                        <div class="flex items-center justify-between gap-2">
                                                            <label class="inline-flex items-center gap-1.5 text-[12px] cursor-pointer">
                                                                <input type="checkbox" name="is_active" value="1" @checked($court->is_active) class="w-4 h-4 accent-[#073f36]">
                                                                <span>Aktif</span>
                                                            </label>
                                                            <button type="submit" class="h-[36px] px-3 rounded-[8px] bg-[#073f36] hover:bg-[#052e27] text-white font-semibold text-[12px] cursor-pointer">
                                                                Update Lapangan
                                                            </button>
                                                        </div>
                                                    </form>
                                                </details>
                                            </div>
                                        @empty
                                            <p class="text-[13px] text-[#586a60]">Belum ada unit lapangan pada venue ini.</p>
                                        @endforelse
                                    </div>
                                </div>

                                {{-- Tambah Lapangan Baru --}}
                                <div class="bg-[#f7f6f0] border border-[#dce4db] rounded-[14px] p-4">
                                    <p class="font-semibold text-[13px] text-[#073f36] mb-3">+ Tambah Lapangan Baru</p>
                                    <form method="POST" action="{{ route('admin.courts.store', $venue) }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 items-end">
                                        @csrf
                                        <div>
                                            <label class="block text-[11px] text-[#586a60] mb-1">Nama Lapangan</label>
                                            <input type="text" name="name" placeholder="Nama lapangan baru" required class="w-full h-[38px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px]">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] text-[#586a60] mb-1">Olahraga</label>
                                            <input type="text" name="sport_type" placeholder="futsal/badminton/padel" list="sport-category-list" required class="w-full h-[38px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px]">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] text-[#586a60] mb-1">Jenis Lantai</label>
                                            <input type="text" name="surface_type" placeholder="Jenis lantai" class="w-full h-[38px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px]">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] text-[#586a60] mb-1">Harga Weekday</label>
                                            <input type="number" name="price_per_hour" placeholder="Harga Weekday" required class="w-full h-[38px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px]">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] text-[#586a60] mb-1">Harga Weekend</label>
                                            <input type="number" name="weekend_price_per_hour" placeholder="Harga Weekend" class="w-full h-[38px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px]">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] text-[#586a60] mb-1">Diskon Happy Hour (%)</label>
                                            <input type="number" name="happy_hour_discount_percent" value="0" min="0" max="100" class="w-full h-[38px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px]">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] text-[#586a60] mb-1">Surcharge Peak (%)</label>
                                            <input type="number" name="peak_hour_surcharge_percent" value="0" min="0" max="200" class="w-full h-[38px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px]">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] text-[#586a60] mb-1">Kapasitas</label>
                                            <input type="number" name="capacity" value="10" required class="w-full h-[38px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px]">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] text-[#586a60] mb-1">Foto Lapangan</label>
                                            <input type="file" name="image" accept="image/*" class="w-full text-[11px] text-[#586a60]">
                                        </div>
                                        <div>
                                            <button type="submit" class="w-full h-[38px] px-3 rounded-[8px] bg-[#073f36] hover:bg-[#052e27] text-white font-semibold text-[12px] cursor-pointer">
                                                + Tambah Lapangan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>
            </div>
        </main>
    </div>

    @isset($categories)
        <datalist id="sport-category-list">
            @foreach($categories as $cat)
                <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
            @endforeach
        </datalist>
    @endisset

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-sidebar-overlay');
            if (sidebar && overlay) {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            }
        }
    </script>
</body>
</html>
