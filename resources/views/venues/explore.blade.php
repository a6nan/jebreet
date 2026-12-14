<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Cari Venue Olahraga - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] overflow-x-hidden flex flex-col">

    {{-- 1. NAVBAR (#003f36) --}}
    @include('partials.public-navbar', ['active' => 'explore'])

    {{-- MAIN CONTENT --}}
    <main class="flex-1 max-w-[1200px] mx-auto w-full px-[16px] sm:px-[24px] md:px-[32px] xl:px-0 pt-[20px] md:pt-[30px] pb-[48px] md:pb-[64px]">

        {{-- 2. BACK LINK & PAGE HEADER --}}
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-[10px] font-semibold text-[13px] md:text-[14px] text-[#073f36] hover:opacity-80 transition-opacity">
                <img src="{{ asset('assets/figma/explore/23532.svg') }}" alt="" class="w-[20px] h-[20px] md:w-[24px] md:h-[24px]">
                <span>Kembali ke Home</span>
            </a>

            <h1 class="mt-[16px] md:mt-[19px] font-['Poppins',sans-serif] font-bold text-[24px] sm:text-[32px] md:text-[40px] leading-[1.35] text-[#073f36]">
                Cari Venue Olahraga
            </h1>
            <p class="mt-[6px] font-normal text-[14px] md:text-[16px] leading-[1.5] text-[#586a60]">
                Pilih lapangan, cek jadwal kosong, lalu langsung booking.
            </p>
        </div>

        {{-- 3. FILTER BOX --}}
        <section class="mt-[22px] md:mt-[28px]">
            <form method="GET" action="{{ route('venues.explore') }}" class="bg-white border border-[#dce4db] rounded-[20px] p-[18px] md:px-[23px] md:pt-[19px] md:pb-[16px]">
                @if(request()->filled('sport_type'))
                    <input type="hidden" name="sport_type" value="{{ request('sport_type') }}">
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-[14px] md:gap-[16px] items-end">
                    {{-- Nama venue / kota --}}
                    <div class="sm:col-span-2 lg:col-span-4">
                        <label for="filter-q" class="block font-semibold text-[13px] leading-[1.5] text-[#073f36] mb-[8px]">
                            Nama venue / kota
                        </label>
                        <div class="bg-white border border-[#dce4db] focus-within:border-[#073f36] rounded-[12px] h-[54px] px-[14px] flex items-center gap-[10px] transition-colors">
                            <img src="{{ asset('assets/figma/explore/7f961.svg') }}" alt="" class="w-[24px] h-[24px] shrink-0">
                            <input
                                id="filter-q"
                                type="text"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Cari nama venue atau kota"
                                class="w-full bg-transparent text-[14px] text-[#073f36] placeholder:text-[#586a60] focus:outline-none"
                            >
                        </div>
                    </div>

                    {{-- Harga maksimum / jam --}}
                    <div class="lg:col-span-3">
                        <label for="filter-price" class="block font-semibold text-[13px] leading-[1.5] text-[#073f36] mb-[8px]">
                            Harga maksimum / jam
                        </label>
                        <div class="bg-white border border-[#dce4db] focus-within:border-[#073f36] rounded-[12px] h-[54px] px-[15px] flex items-center gap-[10px] transition-colors">
                            <span class="font-semibold text-[14px] text-[#586a60] shrink-0">Rp</span>
                            <input
                                id="filter-price"
                                type="number"
                                name="max_price"
                                value="{{ request('max_price') }}"
                                placeholder="Tanpa batas"
                                min="0"
                                class="w-full bg-transparent text-[14px] text-[#073f36] placeholder:text-[#586a60] focus:outline-none"
                            >
                        </div>
                    </div>

                    {{-- Rating minimum (1–5) --}}
                    <div class="lg:col-span-3">
                        <label for="filter-rating" class="block font-semibold text-[13px] leading-[1.5] text-[#073f36] mb-[8px]">
                            Rating minimum (1–5)
                        </label>
                        <div class="relative">
                            <select
                                id="filter-rating"
                                name="min_rating"
                                class="w-full appearance-none bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] h-[54px] pl-[15px] pr-[40px] text-[14px] text-[#586a60] focus:outline-none transition-colors cursor-pointer"
                            >
                                <option value="">Semua rating</option>
                                @foreach(['4.5' => '4.5+', '4.0' => '4.0+', '3.5' => '3.5+', '3.0' => '3.0+'] as $val => $label)
                                    <option value="{{ $val }}" @selected((string) request('min_rating') === (string) $val)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <img src="{{ asset('assets/figma/explore/94bcb.svg') }}" alt="" class="pointer-events-none absolute right-[12px] top-1/2 -translate-y-1/2 w-[24px] h-[24px]">
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="sm:col-span-2 lg:col-span-2">
                        <button
                            type="submit"
                            class="jb-press w-full h-[54px] bg-[#073f36] hover:bg-[#052e27] transition-colors rounded-[12px] flex items-center justify-center gap-[10px] text-white font-semibold text-[16px] cursor-pointer"
                        >
                            <img src="{{ asset('assets/figma/explore/00d83.svg') }}" alt="" class="w-[24px] h-[24px]">
                            <span>Filter</span>
                        </button>
                    </div>
                </div>

                <p class="mt-[12px] text-[11px] leading-[1.5] text-[#586a60]">
                    Cari venue berdasarkan nama, kota, harga, atau rating.
                </p>
            </form>

            {{-- 4. CATEGORY PILLS --}}
            <div class="mt-[22px] md:mt-[28px] flex items-center gap-[12px] md:gap-[16px] overflow-x-auto no-scrollbar pb-1">
                <a
                    href="{{ route('venues.explore', request()->except('sport_type')) }}"
                    class="shrink-0 h-[44px] md:h-[48px] px-[24px] md:px-[32px] rounded-[24px] flex items-center justify-center font-semibold text-[13px] md:text-[14px] transition-colors {{ !request('sport_type') ? 'bg-[#073f36] text-white' : 'bg-[#e6ede3] text-[#073f36] hover:bg-[#d7e3d3]' }}"
                >
                    Semua olahraga
                </a>

                @foreach($categories as $cat)
                    <a
                        href="{{ route('venues.explore', array_merge(request()->except('sport_type'), ['sport_type' => $cat])) }}"
                        class="shrink-0 h-[44px] md:h-[48px] px-[24px] md:px-[32px] rounded-[24px] flex items-center justify-center font-semibold text-[13px] md:text-[14px] transition-colors {{ request('sport_type') === $cat ? 'bg-[#073f36] text-white' : 'bg-[#e6ede3] text-[#073f36] hover:bg-[#d7e3d3]' }}"
                    >
                        {{ ucfirst(str_replace('_', ' ', $cat)) }}
                    </a>
                @endforeach
            </div>
        </section>

        {{-- 5. RESULTS SECTION --}}
        <section class="mt-[30px] md:mt-[36px]">
            <div class="flex items-center justify-between gap-4 mb-[20px] md:mb-[26px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[20px] md:text-[26px] leading-[1.4] text-[#073f36]">
                    Venue pilihan untukmu
                </h2>
                <span class="text-[13px] md:text-[14px] text-[#586a60] whitespace-nowrap">
                    {{ $venues->count() }} venue ditemukan
                </span>
            </div>

            <div data-reveal-stagger class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[20px] md:gap-[24px]">
                @forelse($venues as $venue)
                    <article data-reveal class="jb-card bg-[#faf9f4] border border-[#dce4db] rounded-[20px] overflow-hidden flex flex-col justify-between">
                        <div>
                            {{-- Venue Photo --}}
                            <div class="h-[192px] w-full overflow-hidden">
                                <img
                                    src="{{ $venue->image_url }}"
                                    alt="{{ $venue->name }}"
                                    class="jb-card-img w-full h-full object-cover"
                                >
                            </div>

                            {{-- Details --}}
                            <div class="px-[19px] pt-[18px]">
                                <h3 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[1.4] text-[#073f36]">
                                    {{ $venue->name }}
                                </h3>

                                <div class="mt-[8px] flex items-center gap-[8px]">
                                    <img src="{{ asset('assets/figma/explore/45e10.svg') }}" alt="" class="w-[16px] h-[16px] shrink-0">
                                    <span class="text-[14px] leading-[1.4] text-[#586a60] truncate">
                                        {{ $venue->city }}
                                    </span>
                                </div>

                                {{-- Sport Type Tags --}}
                                <div class="mt-[14px] flex flex-wrap gap-[8px]">
                                    @foreach($venue->courts->pluck('sport_type')->unique() as $sport)
                                        <span class="bg-[#e6ede3] text-[#073f36] font-semibold text-[12px] leading-[1.4] px-[14px] py-[4px] rounded-[14px]">
                                            {{ ucfirst(str_replace('_', ' ', $sport)) }}
                                        </span>
                                    @endforeach
                                </div>

                                {{-- Rating --}}
                                <div class="mt-[16px]">
                                    @if($venue->average_rating)
                                        <span class="font-semibold text-[14px] leading-[1.4] text-[#8b6500]">
                                            ★ {{ number_format($venue->average_rating, 1) }}
                                        </span>
                                    @else
                                        <span class="text-[14px] leading-[1.4] text-[#586a60]">
                                            Belum ada ulasan
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Price & CTA --}}
                        <div class="px-[19px] pb-[20px] pt-[16px]">
                            <div class="h-px bg-[#dce4db] mb-[16px]"></div>
                            <p class="text-[12px] leading-[1.4] text-[#586a60]">Mulai dari</p>
                            <div class="mt-[2px] flex items-baseline gap-[6px]">
                                <span class="font-semibold text-[22px] leading-[1.4] text-[#073f36]">
                                    Rp {{ number_format($venue->starting_price, 0, ',', '.') }}
                                </span>
                                <span class="text-[14px] leading-[1.4] text-[#586a60]">/ jam</span>
                            </div>

                            <a
                                href="{{ route('venues.show', $venue) }}"
                                class="jb-press mt-[18px] w-full h-[42px] bg-[#073f36] hover:bg-[#052e27] transition-colors rounded-[11px] flex items-center justify-center font-semibold text-[14px] text-white"
                            >
                                Lihat Jadwal
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="md:col-span-2 lg:col-span-3 bg-white border border-[#dce4db] rounded-[20px] p-10 text-center">
                        <p class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36]">Venue tidak ditemukan.</p>
                        <p class="mt-1 text-[14px] text-[#586a60]">Coba ubah kata kunci atau reset filter pencarianmu.</p>
                        <a href="{{ route('venues.explore') }}" class="mt-4 inline-flex items-center justify-center px-5 py-2.5 rounded-[11px] bg-[#073f36] text-white font-semibold text-[13px] hover:bg-[#052e27] transition-colors">
                            Reset Filter
                        </a>
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    {{-- 6. FOOTER (#104f43) --}}
    @include('partials.public-footer')
</body>
</html>
