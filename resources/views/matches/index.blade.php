<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main Bersama (Mabar) - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] overflow-x-hidden flex flex-col">

    {{-- 1. NAVBAR (#003f36) --}}
    <header class="sticky top-0 z-40 bg-[#003f36] drop-shadow-[0px_2px_3px_rgba(0,0,0,0.25)]">
        <div class="max-w-[1200px] mx-auto h-[44px] md:h-[64px] px-[12px] md:px-[32px] xl:px-0 flex items-center justify-between">
            {{-- Jebreet White Logo --}}
            <a href="{{ route('home') }}" class="shrink-0 flex items-center" aria-label="JEBREET">
                <img src="{{ asset('assets/figma/jebreet-logo-white.svg') }}" alt="JEBREET" class="h-[28px] md:h-[44px] w-auto object-contain mt-[3px] md:mt-[6px]">
            </a>

            {{-- Center Nav Links --}}
            <nav class="flex items-center gap-[10px] md:gap-[28px] font-['Poppins',sans-serif] text-[8.5px] md:text-[14.4px] leading-none text-white whitespace-nowrap">
                <a href="{{ route('home') }}" class="hover:opacity-80 transition-opacity">Home</a>
                <a href="{{ route('matches.index') }}" class="hover:opacity-80 transition-opacity font-medium">Open Play</a>
                <a href="{{ route('venues.explore') }}" class="hover:opacity-80 transition-opacity">Venue Booking</a>
            </nav>

            {{-- Right Actions --}}
            <div class="flex items-center gap-[5px] md:gap-[13px] shrink-0 font-['Poppins',sans-serif]">
                <a href="{{ auth()->check() ? route('bookings.index') : route('login') }}" aria-label="Notifikasi" class="w-[11px] h-[11px] md:w-[21px] md:h-[21px] flex items-center justify-center hover:opacity-80">
                    <img src="{{ asset('assets/figma/home/d984e.svg') }}" alt="Notifikasi" class="w-full h-full">
                </a>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="border-[0.5px] md:border-[1.3px] border-white rounded-[15px] md:rounded-[39px] px-[6px] py-[2px] md:px-[16px] md:py-[4px] text-[6px] md:text-[13px] text-white hover:bg-white/10 transition-colors">
                            Admin
                        </a>
                    @else
                        <a href="{{ route('bookings.index') }}" class="border-[0.5px] md:border-[1.3px] border-white rounded-[15px] md:rounded-[39px] px-[6px] py-[2px] md:px-[16px] md:py-[4px] text-[6px] md:text-[13px] text-white hover:bg-white/10 transition-colors">
                            My Booking
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="border-[0.5px] md:border-[1.3px] border-white rounded-[15px] md:rounded-[39px] px-[6px] py-[2px] md:px-[16px] md:py-[4px] text-[6px] md:text-[13px] text-white hover:bg-white/10 transition-colors cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="border-[0.5px] md:border-[1.3px] border-white rounded-[15px] md:rounded-[39px] px-[7px] py-[2.5px] md:px-[20px] md:py-[4px] text-[6px] md:text-[13px] leading-none text-white hover:bg-white/10 transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="border-[0.5px] md:border-[1.3px] border-white rounded-[15px] md:rounded-[39px] px-[7px] py-[2.5px] md:px-[20px] md:py-[4px] text-[6px] md:text-[13px] leading-none text-white hover:bg-white/10 transition-colors">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 max-w-[1200px] mx-auto w-full px-[16px] sm:px-[24px] md:px-[32px] xl:px-0 pt-[20px] md:pt-[30px] pb-[48px] md:pb-[64px]">

        {{-- 2. BACK LINK & PAGE HEADER --}}
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-[10px] font-semibold text-[13px] md:text-[14px] text-[#073f36] hover:opacity-80 transition-opacity">
                <img src="{{ asset('assets/figma/explore/23532.svg') }}" alt="" class="w-[20px] h-[20px] md:w-[24px] md:h-[24px]">
                <span>Kembali ke Home</span>
            </a>

            <h1 class="mt-[16px] md:mt-[19px] font-['Poppins',sans-serif] font-bold text-[24px] sm:text-[32px] md:text-[40px] leading-[1.35] text-[#073f36]">
                Main Bersama &amp; Cari Lawan Sparring
            </h1>
            <p class="mt-[6px] font-normal text-[14px] md:text-[16px] leading-[1.5] text-[#586a60]">
                Temukan room open play atau ajak tim lain sparring sesuai jadwal dan level kemampuanmu.
            </p>
        </div>

        {{-- FLASH & VALIDATION MESSAGES --}}
        @if(session('status'))
            <div class="mt-[20px] rounded-[14px] bg-[#e8ede2] border border-[#c1dcc9] px-4 py-3 text-[13px] md:text-[14px] text-[#073f36] font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mt-[20px] rounded-[14px] bg-red-50 border border-red-200 px-4 py-3 text-[13px] md:text-[14px] text-red-700 font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- 3. FILTER BOX & SPORT PILLS --}}
        <section class="mt-[22px] md:mt-[28px]">
            <form method="GET" action="{{ route('matches.index') }}" class="bg-white border border-[#dce4db] rounded-[20px] p-[18px] md:px-[23px] md:pt-[19px] md:pb-[16px]">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-[14px] md:gap-[16px] items-end">
                    {{-- Olahraga --}}
                    <div class="lg:col-span-5">
                        <label for="filter-sport" class="block font-semibold text-[13px] leading-[1.5] text-[#073f36] mb-[8px]">
                            Cabang Olahraga
                        </label>
                        <div class="relative">
                            <select
                                id="filter-sport"
                                name="sport_type"
                                class="w-full appearance-none bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] h-[54px] pl-[15px] pr-[40px] text-[14px] text-[#586a60] focus:outline-none transition-colors cursor-pointer"
                            >
                                <option value="">Semua Olahraga</option>
                                <option value="futsal" @selected(request('sport_type')==='futsal')>Futsal</option>
                                <option value="badminton" @selected(request('sport_type')==='badminton')>Badminton</option>
                                <option value="padel" @selected(request('sport_type')==='padel')>Padel</option>
                                <option value="basket" @selected(request('sport_type')==='basket')>Basket</option>
                                <option value="mini_soccer" @selected(request('sport_type')==='mini_soccer')>Mini Soccer</option>
                            </select>
                            <img src="{{ asset('assets/figma/explore/94bcb.svg') }}" alt="" class="pointer-events-none absolute right-[12px] top-1/2 -translate-y-1/2 w-[24px] h-[24px]">
                        </div>
                    </div>

                    {{-- Level Skill --}}
                    <div class="lg:col-span-5">
                        <label for="filter-skill" class="block font-semibold text-[13px] leading-[1.5] text-[#073f36] mb-[8px]">
                            Level Permainan
                        </label>
                        <div class="relative">
                            <select
                                id="filter-skill"
                                name="skill_level"
                                class="w-full appearance-none bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] h-[54px] pl-[15px] pr-[40px] text-[14px] text-[#586a60] focus:outline-none transition-colors cursor-pointer"
                            >
                                <option value="">Semua Level</option>
                                <option value="all" @selected(request('skill_level')==='all')>Semua Level (Terbuka)</option>
                                <option value="beginner" @selected(request('skill_level')==='beginner')>Pemula (Beginner)</option>
                                <option value="intermediate" @selected(request('skill_level')==='intermediate')>Menengah (Intermediate)</option>
                                <option value="competitive" @selected(request('skill_level')==='competitive')>Kompetitif</option>
                            </select>
                            <img src="{{ asset('assets/figma/explore/94bcb.svg') }}" alt="" class="pointer-events-none absolute right-[12px] top-1/2 -translate-y-1/2 w-[24px] h-[24px]">
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="sm:col-span-2 lg:col-span-2">
                        <button
                            type="submit"
                            class="w-full h-[54px] bg-[#073f36] hover:bg-[#052e27] transition-colors rounded-[12px] flex items-center justify-center gap-[10px] text-white font-semibold text-[15px] cursor-pointer"
                        >
                            <img src="{{ asset('assets/figma/explore/00d83.svg') }}" alt="" class="w-[22px] h-[22px]">
                            <span>Filter Room</span>
                        </button>
                    </div>
                </div>

                <p class="mt-[12px] text-[11px] leading-[1.5] text-[#586a60]">
                    Saring room open play dan sparring berdasarkan cabang olahraga atau tingkat kemampuan pemain.
                </p>
            </form>

            {{-- Quick Sport Pills --}}
            @php
                $quickSports = [
                    '' => 'Semua olahraga',
                    'futsal' => 'Futsal',
                    'badminton' => 'Badminton',
                    'padel' => 'Padel',
                    'basket' => 'Basket',
                    'mini_soccer' => 'Mini Soccer',
                ];
            @endphp
            <div class="mt-[22px] md:mt-[26px] flex items-center gap-[12px] md:gap-[16px] overflow-x-auto no-scrollbar pb-1">
                @foreach($quickSports as $slug => $label)
                    @php
                        $isActive = $slug === '' ? !request('sport_type') : request('sport_type') === $slug;
                        $url = $slug === ''
                            ? route('matches.index', request()->except('sport_type'))
                            : route('matches.index', array_merge(request()->except('sport_type'), ['sport_type' => $slug]));
                    @endphp
                    <a
                        href="{{ $url }}"
                        class="shrink-0 h-[44px] md:h-[48px] px-[24px] md:px-[30px] rounded-[24px] flex items-center justify-center font-semibold text-[13px] md:text-[14px] transition-colors {{ $isActive ? 'bg-[#073f36] text-white' : 'bg-[#e6ede3] text-[#073f36] hover:bg-[#d7e3d3]' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 4. BUAT ROOM MAIN BERSAMA (@auth) --}}
        @auth
            <section class="mt-[28px] md:mt-[34px]">
                <div class="bg-white border border-[#dce4db] rounded-[20px] p-[18px] md:p-[24px]">
                    <div class="flex items-center justify-between gap-4 pb-[16px] border-b border-[#dce4db]">
                        <div>
                            <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[22px] text-[#073f36]">
                                Buat Room Main Bersama Baru
                            </h2>
                            <p class="text-[12px] md:text-[13px] text-[#586a60] mt-0.5">
                                Undang pemain lain untuk patungan lapangan atau cari lawan sparring timmu.
                            </p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('matches.store') }}" class="mt-[18px] space-y-[16px]">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-[14px]">
                            {{-- Judul --}}
                            <div class="md:col-span-5">
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Judul Room</label>
                                <input
                                    type="text"
                                    name="title"
                                    value="{{ old('title') }}"
                                    placeholder="Judul mabar (misal: Mabar Futsal Santai)"
                                    required
                                    class="w-full h-[48px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] placeholder:text-[#586a60] focus:outline-none"
                                >
                            </div>

                            {{-- Jenis Room --}}
                            <div class="md:col-span-3">
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Tipe Room</label>
                                <div class="relative">
                                    <select name="match_type" class="w-full appearance-none h-[48px] pl-[14px] pr-[38px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none cursor-pointer">
                                        <option value="open_play" @selected(old('match_type')==='open_play')>Open Play (Patungan)</option>
                                        <option value="sparring" @selected(old('match_type')==='sparring')>Sparring Tim</option>
                                    </select>
                                    <img src="{{ asset('assets/figma/explore/94bcb.svg') }}" alt="" class="pointer-events-none absolute right-[12px] top-1/2 -translate-y-1/2 w-[20px] h-[20px]">
                                </div>
                            </div>

                            {{-- Olahraga --}}
                            <div class="md:col-span-2">
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Olahraga</label>
                                <input
                                    type="text"
                                    name="sport_type"
                                    value="{{ old('sport_type') }}"
                                    placeholder="futsal / badminton"
                                    required
                                    class="w-full h-[48px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] placeholder:text-[#586a60] focus:outline-none"
                                >
                            </div>

                            {{-- Skill Level --}}
                            <div class="md:col-span-2">
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Level</label>
                                <div class="relative">
                                    <select name="skill_level" class="w-full appearance-none h-[48px] pl-[14px] pr-[36px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none cursor-pointer">
                                        <option value="all" @selected(old('skill_level')==='all')>Semua Level</option>
                                        <option value="beginner" @selected(old('skill_level')==='beginner')>Beginner</option>
                                        <option value="intermediate" @selected(old('skill_level')==='intermediate')>Intermediate</option>
                                        <option value="competitive" @selected(old('skill_level')==='competitive')>Competitive</option>
                                    </select>
                                    <img src="{{ asset('assets/figma/explore/94bcb.svg') }}" alt="" class="pointer-events-none absolute right-[10px] top-1/2 -translate-y-1/2 w-[20px] h-[20px]">
                                </div>
                            </div>
                        </div>

                        @if($myConfirmedBookings->isNotEmpty())
                            <div class="bg-[#f7f6f0] border border-[#dce4db] rounded-[14px] p-[14px]">
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">
                                    Pilih dari Jadwal Booking Saya (Opsional)
                                </label>
                                <div class="relative">
                                    <select name="booking_id" class="w-full appearance-none h-[46px] pl-[14px] pr-[38px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none cursor-pointer">
                                        <option value="">-- Atau isi venue &amp; jadwal manual di bawah --</option>
                                        @foreach($myConfirmedBookings as $b)
                                            <option value="{{ $b->id }}" @selected(old('booking_id')==$b->id)>
                                                {{ $b->booking_code }} - {{ $b->court->venue->name }} ({{ $b->booking_date->format('d/m') }} {{ substr($b->start_time,0,5) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <img src="{{ asset('assets/figma/explore/94bcb.svg') }}" alt="" class="pointer-events-none absolute right-[12px] top-1/2 -translate-y-1/2 w-[20px] h-[20px]">
                                </div>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-[14px]">
                            {{-- Venue manual --}}
                            <div class="lg:col-span-5">
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Venue (jika manual)</label>
                                <div class="relative">
                                    <select name="venue_id" class="w-full appearance-none h-[48px] pl-[14px] pr-[38px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#586a60] focus:outline-none cursor-pointer">
                                        <option value="">Pilih Venue (jika manual)</option>
                                        @foreach($venues as $v)
                                            <option value="{{ $v->id }}" @selected(old('venue_id')==$v->id)>{{ $v->name }} ({{ $v->city }})</option>
                                        @endforeach
                                    </select>
                                    <img src="{{ asset('assets/figma/explore/94bcb.svg') }}" alt="" class="pointer-events-none absolute right-[12px] top-1/2 -translate-y-1/2 w-[20px] h-[20px]">
                                </div>
                            </div>

                            {{-- Tanggal --}}
                            <div class="lg:col-span-3">
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Tanggal Main</label>
                                <input
                                    type="date"
                                    name="match_date"
                                    value="{{ old('match_date') }}"
                                    min="{{ now()->toDateString() }}"
                                    class="w-full h-[48px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                                >
                            </div>

                            {{-- Jam Mulai --}}
                            <div class="lg:col-span-2">
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Jam Mulai</label>
                                <input
                                    type="time"
                                    name="start_time"
                                    value="{{ old('start_time', '19:00') }}"
                                    class="w-full h-[48px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                                >
                            </div>

                            {{-- Jam Selesai --}}
                            <div class="lg:col-span-2">
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Jam Selesai</label>
                                <input
                                    type="time"
                                    name="end_time"
                                    value="{{ old('end_time', '21:00') }}"
                                    class="w-full h-[48px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-[14px] items-end">
                            {{-- Kuota --}}
                            <div class="lg:col-span-3">
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Kuota Pemain</label>
                                <input
                                    type="number"
                                    name="max_players"
                                    value="{{ old('max_players') }}"
                                    placeholder="Contoh: 10"
                                    min="2"
                                    required
                                    class="w-full h-[48px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] placeholder:text-[#586a60] focus:outline-none"
                                >
                            </div>

                            {{-- Biaya patungan --}}
                            <div class="lg:col-span-3">
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Patungan / Orang</label>
                                <div class="h-[48px] px-[14px] bg-white border border-[#dce4db] focus-within:border-[#073f36] rounded-[12px] flex items-center gap-[8px]">
                                    <span class="font-semibold text-[13px] text-[#586a60]">Rp</span>
                                    <input
                                        type="number"
                                        name="cost_per_person"
                                        value="{{ old('cost_per_person') }}"
                                        placeholder="25000"
                                        min="0"
                                        required
                                        class="w-full bg-transparent text-[14px] text-[#073f36] placeholder:text-[#586a60] focus:outline-none"
                                    >
                                </div>
                            </div>

                            {{-- Catatan --}}
                            <div class="lg:col-span-4">
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Catatan Tambahan</label>
                                <input
                                    type="text"
                                    name="description"
                                    value="{{ old('description') }}"
                                    placeholder="Misal: Bawa sepatu futsal, patungan di tempat"
                                    class="w-full h-[48px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] placeholder:text-[#586a60] focus:outline-none"
                                >
                            </div>

                            {{-- Submit --}}
                            <div class="lg:col-span-2">
                                <button
                                    type="submit"
                                    class="w-full h-[48px] bg-[#073f36] hover:bg-[#052e27] transition-colors rounded-[12px] font-semibold text-[14px] text-white cursor-pointer"
                                >
                                    Publikasikan Room
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        @endauth

        {{-- 5. DAFTAR ROOM TERBUKA --}}
        <section class="mt-[32px] md:mt-[40px]">
            <div class="flex items-center justify-between gap-4 mb-[20px] md:mb-[26px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[20px] md:text-[26px] leading-[1.4] text-[#073f36]">
                    Daftar Room Terbuka
                </h2>
                <span class="text-[13px] md:text-[14px] text-[#586a60] whitespace-nowrap">
                    {{ $matches->count() }} room tersedia
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[20px] md:gap-[24px]">
                @forelse($matches as $m)
                    @php
                        $approvedCount = $m->participants->where('status', 'approved')->count();
                        $fillPercent = $m->max_players > 0 ? min(100, (int) round(($approvedCount / $m->max_players) * 100)) : 0;
                        $venueName = $m->venue->name ?? $m->booking?->court?->venue?->name ?? '-';
                        $isParticipant = auth()->check() && $m->participants->contains('user_id', auth()->id());
                        $isCreator = auth()->check() && $m->creator_id === auth()->id();
                    @endphp

                    <article class="bg-[#faf9f4] border border-[#dce4db] rounded-[20px] p-[20px] flex flex-col justify-between">
                        <div>
                            {{-- Top Badges --}}
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-[6px]">
                                    <span class="bg-[#e6ede3] text-[#073f36] font-semibold text-[11px] px-[12px] py-[4px] rounded-[14px]">
                                        {{ $m->match_type === 'sparring' ? 'Sparring' : 'Open Play' }}
                                    </span>
                                    <span class="bg-[#e6ede3] text-[#073f36] font-semibold text-[11px] px-[12px] py-[4px] rounded-[14px]">
                                        {{ ucfirst(str_replace('_', ' ', $m->sport_type)) }}
                                    </span>
                                </div>

                                <span class="text-[11px] font-semibold px-[10px] py-[3px] rounded-[12px] uppercase {{ $m->status === 'open' ? 'bg-[#073f36] text-white' : 'bg-[#e8ede2] text-[#8b6500]' }}">
                                    {{ $m->status }}
                                </span>
                            </div>

                            {{-- Title --}}
                            <h3 class="mt-[14px] font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[1.35] text-[#073f36]">
                                {{ $m->title }}
                            </h3>

                            {{-- Venue & Schedule Meta --}}
                            <div class="mt-[12px] space-y-[8px] text-[13px] text-[#586a60]">
                                <div class="flex items-center gap-[8px]">
                                    <img src="{{ asset('assets/figma/explore/45e10.svg') }}" alt="" class="w-[16px] h-[16px] shrink-0">
                                    <span class="truncate">{{ $venueName }}</span>
                                </div>

                                <div class="flex items-center gap-[8px]">
                                    <svg class="w-[16px] h-[16px] shrink-0 text-[#073f36]" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z"/>
                                    </svg>
                                    <span>{{ $m->match_date->format('d M Y') }} &bull; {{ substr($m->start_time, 0, 5) }} - {{ substr($m->end_time, 0, 5) }}</span>
                                </div>

                                <div class="flex items-center justify-between text-[12px] pt-1">
                                    <span>Host: <strong class="text-[#073f36] font-semibold">{{ $m->creator->name }}</strong></span>
                                    <span>Level: <strong class="text-[#073f36] font-semibold">{{ ucfirst($m->skill_level) }}</strong></span>
                                </div>
                            </div>

                            {{-- Quota Progress --}}
                            <div class="mt-[14px] bg-white border border-[#dce4db] rounded-[12px] p-[12px]">
                                <div class="flex items-center justify-between text-[12px] mb-[6px]">
                                    <span class="text-[#586a60]">Kuota Pemain</span>
                                    <strong class="text-[#073f36]">{{ $approvedCount }}/{{ $m->max_players }}</strong>
                                </div>
                                <div class="w-full h-[6px] bg-[#e6ede3] rounded-full overflow-hidden">
                                    <div class="h-full bg-[#073f36] rounded-full" style="width: {{ $fillPercent }}%"></div>
                                </div>
                                @if($m->participants->isNotEmpty())
                                    <p class="mt-[8px] text-[11px] text-[#586a60] line-clamp-2">
                                        Peserta: {{ $m->participants->pluck('user.name')->implode(', ') }}
                                    </p>
                                @endif
                            </div>

                            @if($m->description)
                                <p class="mt-[10px] text-[12px] text-[#586a60] italic line-clamp-2">
                                    “{{ $m->description }}”
                                </p>
                            @endif
                        </div>

                        {{-- Price & Action --}}
                        <div class="pt-[16px]">
                            <div class="h-px bg-[#dce4db] mb-[14px]"></div>
                            <div class="flex items-end justify-between mb-[14px]">
                                <div>
                                    <p class="text-[12px] text-[#586a60]">Patungan / orang</p>
                                    <p class="font-semibold text-[20px] leading-[1.3] text-[#073f36]">
                                        Rp {{ number_format($m->cost_per_person, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            @auth
                                @if($isParticipant)
                                    @if(!$isCreator)
                                        <form method="POST" action="{{ route('matches.leave', $m) }}">
                                            @csrf
                                            <button type="submit" class="w-full h-[42px] bg-white border border-[#073f36] text-[#073f36] hover:bg-[#e6ede3] transition-colors rounded-[11px] font-semibold text-[14px] cursor-pointer">
                                                Keluar Room
                                            </button>
                                        </form>
                                    @else
                                        <div class="w-full h-[42px] bg-[#e6ede3] text-[#073f36] rounded-[11px] flex items-center justify-center font-semibold text-[13px]">
                                            Kamu Host Room Ini
                                        </div>
                                    @endif
                                @elseif($m->status === 'open')
                                    <form method="POST" action="{{ route('matches.join', $m) }}">
                                        @csrf
                                        <button type="submit" class="w-full h-[42px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white rounded-[11px] font-semibold text-[14px] cursor-pointer">
                                            Gabung Main
                                        </button>
                                    </form>
                                @else
                                    <div class="w-full h-[42px] bg-[#e8ede2] text-[#586a60] rounded-[11px] flex items-center justify-center font-semibold text-[13px]">
                                        Room Sudah Penuh
                                    </div>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="w-full h-[42px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white rounded-[11px] flex items-center justify-center font-semibold text-[14px]">
                                    Login untuk bergabung
                                </a>
                            @endauth
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 lg:col-span-3 bg-white border border-[#dce4db] rounded-[20px] p-10 text-center">
                        <p class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36]">
                            Belum ada room main bersama yang tersedia.
                        </p>
                        <p class="mt-1 text-[14px] text-[#586a60]">
                            @auth
                                Gunakan form di atas untuk membuat room open play atau sparring pertamamu!
                            @else
                                Masuk ke akunmu untuk membuat room main bersama baru.
                            @endauth
                        </p>
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    {{-- 6. FOOTER (#104f43) --}}
    <footer class="relative bg-[#104f43] text-[#f5f7f2] overflow-hidden mt-auto">
        <img src="{{ asset('assets/figma/home/6e456.svg') }}" alt="" class="md:hidden pointer-events-none absolute right-0 bottom-0 w-[170px] h-[180px]">
        <img src="{{ asset('assets/figma/home/9f2b9.svg') }}" alt="" class="hidden md:block pointer-events-none absolute right-0 bottom-0 w-[289px] h-[306px]">

        <div class="max-w-[1200px] mx-auto px-[20px] md:px-[32px] xl:px-0 pt-[30px] md:pt-[65px] pb-[28px] md:pb-[56px] relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-[24px] md:gap-[32px]">
                <div class="md:col-span-5 flex flex-col justify-between">
                    <div>
                        <div aria-label="JEBREET">
                            <img src="{{ asset('assets/figma/jebreet-logo-white.svg') }}" alt="JEBREET" class="h-[46px] md:h-[58px] w-auto object-contain -ml-[6px]">
                        </div>

                        <div class="mt-[16px] md:mt-[20px] flex items-start gap-[6px]">
                            <img src="{{ asset('assets/figma/home/2ed3d.svg') }}" alt="" class="w-[12px] h-[12px] md:w-[15px] md:h-[15px] mt-[1px] shrink-0">
                            <p class="font-['Poppins',sans-serif] text-[8px] md:text-[10.5px] leading-[11px] md:leading-[16px] text-[#d8e7df] max-w-[235px] md:max-w-[300px]">
                                Grand ITC Permata Hijau, Kantor Diamond No. 11 &amp; 12, Jl. Arteri Permata Hijau, Kota Administrasi Jakarta Selatan, DKI Jakarta, 12210, Indonesia
                            </p>
                        </div>
                    </div>

                    <div class="hidden md:flex items-center gap-[20px] mt-[48px]">
                        <a href="#" aria-label="Instagram" class="w-[20px] h-[20px] hover:opacity-80">
                            <img src="{{ asset('assets/figma/home/3a2ff.svg') }}" alt="Instagram" class="w-full h-full">
                        </a>
                        <a href="#" aria-label="TikTok" class="w-[20px] h-[20px] hover:opacity-80">
                            <img src="{{ asset('assets/figma/home/d6e44.svg') }}" alt="TikTok" class="w-full h-full">
                        </a>
                    </div>
                </div>

                <div class="md:col-span-4 grid grid-cols-2 gap-x-[18px]">
                    <div>
                        <h4 class="font-['Inter',sans-serif] font-semibold text-[14px] md:text-[18px] leading-[22px] text-[#f5f7f2]">Fitur</h4>
                        <ul class="mt-[6px] md:mt-[16px] space-y-[8px] md:space-y-[14px] font-['Inter',sans-serif] text-[13px] md:text-[15px] leading-[20px] text-[#d8e7df]">
                            <li><a href="{{ route('matches.index') }}" class="hover:text-white">Open Play</a></li>
                            <li><a href="{{ route('venues.explore') }}" class="hover:text-white">Venue Booking</a></li>
                            <li><a href="{{ auth()->check() ? route('bookings.index') : route('login') }}" class="hover:text-white">Riwayat Booking</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-['Inter',sans-serif] font-semibold text-[14px] md:text-[18px] leading-[22px] text-[#f5f7f2]">Tentang</h4>
                        <ul class="mt-[6px] md:mt-[16px] space-y-[8px] md:space-y-[14px] font-['Inter',sans-serif] text-[13px] md:text-[15px] leading-[20px] text-[#d8e7df]">
                            <li><a href="{{ route('home') }}" class="hover:text-white">Pusat Bantuan</a></li>
                            <li><a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a></li>
                            <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                        </ul>
                    </div>
                </div>

                <div class="md:col-span-3">
                    <h4 class="font-['Inter',sans-serif] font-semibold text-[14px] md:text-[18px] leading-[22px] text-[#f5f7f2]">Hubungi Kami</h4>
                    <div class="mt-[10px] md:mt-[16px] space-y-[10px] md:space-y-[14px] font-['Inter',sans-serif] text-[13px] md:text-[15px] leading-[20px] text-[#f5f7f2]">
                        <a href="mailto:halo@jebreet.id" class="flex items-center gap-[8px] hover:underline">
                            <img src="{{ asset('assets/figma/home/4751f.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                            <span>halo@jebreet.id</span>
                        </a>
                        <a href="tel:+6281234567890" class="flex items-center gap-[8px] hover:underline">
                            <img src="{{ asset('assets/figma/home/e7f96.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                            <span>+62 812-3456-7890</span>
                        </a>
                        <a href="{{ route('home') }}" class="flex items-center gap-[8px] hover:underline">
                            <img src="{{ asset('assets/figma/home/5f686.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                            <span>Contact us</span>
                        </a>
                    </div>

                    <div class="mt-[18px] flex md:hidden items-center gap-[16px]">
                        <a href="#" aria-label="Instagram" class="w-[20px] h-[20px] hover:opacity-80">
                            <img src="{{ asset('assets/figma/home/3a2ff.svg') }}" alt="Instagram" class="w-full h-full">
                        </a>
                        <a href="#" aria-label="TikTok" class="w-[20px] h-[20px] hover:opacity-80">
                            <img src="{{ asset('assets/figma/home/d6e44.svg') }}" alt="TikTok" class="w-full h-full">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
