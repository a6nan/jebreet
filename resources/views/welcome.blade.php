<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>JEBREET! - Reservasi Lapangan Olahraga</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] overflow-x-hidden flex flex-col">

    {{-- 1. NAVBAR (transparent at top, gradual #003f36 on scroll) --}}
    @include('partials.public-navbar', ['active' => 'home', 'transparentOnTop' => true])

    {{-- 2. HERO BANNER --}}
    <section class="relative w-full min-h-[340px] sm:min-h-[420px] md:h-[580px] overflow-hidden flex items-center">
        {{-- Mobile Hero Image --}}
        <img src="{{ asset('assets/figma/home/36ef6.webp') }}" alt="Find Your Court Play Your Game" class="md:hidden absolute inset-0 w-full h-full object-cover object-bottom">
        {{-- Desktop Hero Image --}}
        <img src="{{ asset('assets/figma/home/b10de.webp') }}" alt="Find Your Court Play Your Game" class="hidden md:block absolute inset-0 w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-r from-[#003f36]/55 via-[#003f36]/20 to-transparent md:bg-none shadow-[inset_0px_4px_3px_0px_rgba(0,0,0,0.25)]"></div>

        <div class="relative z-10 w-full max-w-[1200px] mx-auto px-[20px] md:px-[32px] xl:px-0 pt-[64px] pb-[32px] md:pt-[80px] md:pb-0">
            <h1 class="font-['Poppins',sans-serif] font-bold text-[clamp(30px,7.5vw,64px)] leading-[1.15] bg-gradient-to-br from-white via-[#aacebf] to-[#549d7e] bg-clip-text text-transparent max-w-[92%] sm:max-w-[480px] md:max-w-[650px]">
                Find Your Court<br>Play Your Game!
            </h1>

            {{-- Search Bar --}}
            <form action="{{ route('venues.explore') }}" method="GET" class="mt-[20px] sm:mt-[26px] md:mt-[36px] w-full max-w-[360px] sm:max-w-[440px] md:max-w-[579px] h-[44px] md:h-[54px] bg-white/90 border-[0.6px] border-[#536b61] rounded-[12px] md:rounded-[15px] shadow-[0px_8px_24px_0px_rgba(0,63,54,0.10)] md:shadow-[0px_12px_36px_0px_rgba(0,63,54,0.06)] pl-[14px] md:pl-[27px] pr-[5px] md:pr-[6px] flex items-center gap-[10px] md:gap-[16px]">
                <img src="{{ asset('assets/figma/home/badab.svg') }}" alt="" class="w-[18px] h-[18px] md:w-[24px] md:h-[24px] shrink-0">
                <input
                    type="text"
                    name="q"
                    placeholder="Cari venue atau olahraga . . . ."
                    class="w-full bg-transparent font-['Poppins',sans-serif] text-[13px] md:text-[15px] text-[#073f36] placeholder:text-[#4b7062] focus:outline-none"
                >
                <button type="submit" aria-label="Cari" class="w-[34px] h-[34px] md:w-[42px] md:h-[42px] rounded-[8px] md:rounded-[9px] bg-[#177b6d] flex items-center justify-center shrink-0 cursor-pointer hover:bg-[#0f5e53] transition-colors">
                    <img src="{{ asset('assets/figma/home/9a3a2.svg') }}" alt="Cari" class="w-[16px] h-[16px] md:w-[22px] md:h-[22px]">
                </button>
            </form>
        </div>
    </section>

    {{-- 3. PILIHAN OLAHRAGA FAVORITMU --}}
    <section class="max-w-[1200px] mx-auto w-full pt-[24px] md:pt-[56px] pb-[10px] md:pb-[20px]">
        <div class="px-[20px] md:px-[32px] xl:px-0 flex items-center justify-between gap-3">
            <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] sm:text-[22px] md:text-[28px] leading-[24px] md:leading-[29px] text-[#073f36]">
                Pilihan Olahraga Favoritmu
            </h2>
            <a href="{{ route('venues.explore') }}" class="inline-flex items-center gap-[6px] md:gap-[8px] font-['Poppins',sans-serif] font-bold text-[12px] sm:text-[13px] md:text-[14px] text-[#073f36] hover:opacity-80 shrink-0">
                <span>Lihat Semua</span>
                <img src="{{ asset('assets/figma/home/0d4fb.svg') }}" alt="" class="w-[14px] h-[14px] md:w-[19px] md:h-[21px]">
            </a>
        </div>

        @php
            $sportCards = [
                ['label' => 'Basket', 'slug' => 'basket', 'icon' => 'assets/figma/home/ca918.svg', 'size' => 'w-[34px] h-[34px] md:w-[52px] md:h-[52px]'],
                ['label' => 'Futsal', 'slug' => 'futsal', 'icon' => 'assets/figma/home/dc865.svg', 'size' => 'w-[36px] h-[36px] md:w-[56px] md:h-[56px]'],
                ['label' => 'Tennis', 'slug' => 'tenis', 'icon' => 'assets/figma/home/6ef85.svg', 'size' => 'w-[32px] h-[32px] md:w-[49px] md:h-[49px]'],
                ['label' => 'Padel', 'slug' => 'padel', 'icon' => 'assets/figma/home/5d872.svg', 'size' => 'w-[34px] h-[34px] md:w-[52px] md:h-[52px]'],
                ['label' => 'Badminton', 'slug' => 'badminton', 'icon' => 'assets/figma/home/84d8b.svg', 'size' => 'w-[30px] h-[30px] md:w-[45px] md:h-[45px]'],
            ];
        @endphp

        <div class="relative mt-[12px] md:mt-[22px]">
            <div id="sport-carousel" class="px-[20px] md:px-[32px] xl:px-0 flex md:grid md:grid-cols-5 items-center gap-[12px] md:gap-[25px] overflow-x-auto no-scrollbar scroll-smooth snap-x snap-mandatory py-[4px]">
                @foreach($sportCards as $sport)
                    <a
                        href="{{ route('venues.explore', ['sport_type' => $sport['slug']]) }}"
                        class="snap-start shrink-0 w-[96px] h-[88px] sm:w-[112px] sm:h-[98px] md:w-full md:h-[112px] rounded-[12px] md:rounded-[16px] bg-[rgba(193,220,201,0.55)] hover:bg-[rgba(193,220,201,0.85)] transition-colors flex flex-col items-center justify-center gap-[6px] md:gap-[8px] px-2"
                    >
                        <img src="{{ asset($sport['icon']) }}" alt="{{ $sport['label'] }}" class="{{ $sport['size'] }} object-contain opacity-65">
                        <span class="font-['Inter',sans-serif] font-semibold text-[12px] sm:text-[13px] md:text-[15px] leading-[16px] md:leading-[22px] text-[#073c38]/80 text-center">
                            {{ $sport['label'] }}
                        </span>
                    </a>
                @endforeach
            </div>

            {{-- Mobile Left Scroll Cue --}}
            <button
                type="button"
                id="sport-scroll-left"
                aria-label="Geser kategori ke kiri"
                class="md:hidden hidden absolute left-[6px] top-1/2 -translate-y-1/2 z-10 w-[28px] h-[28px] rounded-full bg-white/95 border border-[#dce4db] shadow-md flex items-center justify-center text-[#073f36] cursor-pointer"
            >
                <svg class="w-[14px] h-[14px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
            </button>

            {{-- Mobile Right Fade + Scroll Cue --}}
            <div id="sport-fade-right" class="md:hidden pointer-events-none absolute right-0 top-0 bottom-0 w-[44px] bg-gradient-to-l from-[#f7f6f0] via-[#f7f6f0]/75 to-transparent"></div>
            <button
                type="button"
                id="sport-scroll-right"
                aria-label="Geser kategori ke kanan"
                class="md:hidden absolute right-[8px] top-1/2 -translate-y-1/2 z-10 w-[28px] h-[28px] rounded-full bg-white/95 border border-[#dce4db] shadow-md flex items-center justify-center text-[#073f36] cursor-pointer"
            >
                <svg class="w-[14px] h-[14px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="9 18 15 12 9 6"></polyline>
                </svg>
            </button>
        </div>

        {{-- Mobile Scroll Indicator Hint --}}
        <div class="md:hidden mt-[6px] px-[20px] flex items-center justify-between text-[11px] text-[#586a60]">
            <span>Geser ke kanan untuk lihat semua olahraga</span>
            <div class="w-[48px] h-[4px] rounded-full bg-[#dce4db] overflow-hidden">
                <div id="sport-scroll-bar" class="h-full w-1/2 rounded-full bg-[#073f36] transition-all duration-150"></div>
            </div>
        </div>
    </section>

    {{-- 4. REKOMENDASI VENUE --}}
    <section class="max-w-[1200px] mx-auto w-full px-[20px] md:px-[32px] xl:px-0 pt-[20px] md:pt-[44px] pb-[24px] md:pb-[56px]">
        <div class="flex items-center justify-between gap-3 mb-[16px] md:mb-[32px]">
            <h2 class="font-['Inter',sans-serif] font-bold text-[18px] sm:text-[22px] md:text-[28px] leading-[24px] md:leading-[30px] text-[#073c38]">
                Rekomendasi Venue
            </h2>
            <a href="{{ route('venues.explore') }}" class="inline-flex items-center gap-[6px] md:gap-[8px] font-['Poppins',sans-serif] font-bold text-[12px] sm:text-[13px] md:text-[14px] text-[#073f36] hover:opacity-80 shrink-0">
                <span>Lihat Semua</span>
                <img src="{{ asset('assets/figma/home/0d4fb.svg') }}" alt="" class="w-[14px] h-[14px] md:w-[19px] md:h-[21px]">
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-[18px] md:gap-[24px]">
            @forelse($popularVenues as $venue)
                <article class="bg-[#faf9f4] rounded-[17px] md:rounded-[18.65px] shadow-[0px_4px_12px_0px_rgba(18,62,53,0.08)] overflow-hidden flex flex-col justify-between">
                    {{-- Venue Photo --}}
                    <div class="relative h-[146px] md:h-[160px] w-full overflow-hidden">
                        <img
                            src="{{ $venue->image_url }}"
                            alt="{{ $venue->name }}"
                            class="w-full h-full object-cover"
                        >
                        <a
                            href="{{ route('venues.show', $venue) }}"
                            aria-label="Simpan favorit"
                            class="absolute right-[12px] top-[12px] w-[34px] h-[34px] md:w-[37px] md:h-[37px] rounded-full bg-[#073c38]/85 flex items-center justify-center hover:bg-[#073c38] transition-colors"
                        >
                            <img src="{{ asset('assets/figma/home/ad140.svg') }}" alt="Favorit" class="w-[20px] h-[20px] md:w-[22px] md:h-[22px]">
                        </a>
                    </div>

                    {{-- Venue Details --}}
                    <div class="px-[16px] pt-[11px] pb-[14px] md:px-[18px] md:pt-[14px] md:pb-[16px] flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-['Inter',sans-serif] font-bold text-[16px] md:text-[17.5px] leading-[23px] md:leading-[25px] text-[#073c38]">
                                {{ $venue->name }}
                            </h3>

                            <div class="mt-[4px] flex items-center gap-[6px]">
                                <span class="font-['Inter',sans-serif] font-medium text-[12px] md:text-[13px] leading-[17px] text-[#b47800]">
                                    ★ {{ $venue->average_rating ? number_format($venue->average_rating, 1) : 'Baru' }}
                                </span>
                                <span class="font-['Inter',sans-serif] font-normal text-[12px] md:text-[13px] leading-[17px] text-[#516264]">
                                    ({{ $venue->visibleReviews->count() }})
                                </span>
                            </div>

                            <div class="mt-[4px] flex items-center gap-[6px]">
                                <img src="{{ asset('assets/figma/home/a9072.svg') }}" alt="" class="w-[14px] h-[14px] md:w-[15px] md:h-[15px] shrink-0">
                                <span class="font-['Inter',sans-serif] font-normal text-[12px] md:text-[13px] leading-[17px] text-[#516264] truncate">
                                    {{ $venue->city }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-[14px] md:mt-[16px] flex items-end justify-between">
                            <div>
                                <p class="font-['Inter',sans-serif] font-normal text-[11px] md:text-[12px] leading-[16px] text-[#073c38]">
                                    Mulai dari
                                </p>
                                <p class="font-['Inter',sans-serif] font-bold text-[15px] md:text-[16.5px] leading-[22px] text-[#073c38]">
                                    Rp {{ number_format($venue->starting_price, 0, ',', '.') }} / sesi
                                </p>
                            </div>

                            <a
                                href="{{ route('venues.show', $venue) }}"
                                aria-label="Lihat {{ $venue->name }}"
                                class="w-[38px] h-[38px] md:w-[41px] md:h-[41px] rounded-full bg-[#e0eada] hover:bg-[#cfe0c6] transition-colors flex items-center justify-center shrink-0"
                            >
                                <img src="{{ asset('assets/figma/home/75862.svg') }}" alt="Lihat" class="w-[20px] h-[20px] md:w-[22px] md:h-[22px]">
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="md:col-span-3 bg-[#faf9f4] rounded-[17px] p-8 text-center shadow-[0px_4px_12px_0px_rgba(18,62,53,0.08)]">
                    <p class="text-[14px] font-semibold text-[#073c38]">Belum ada venue tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- 5. CTA OPEN PLAY --}}
    <section class="max-w-[1200px] mx-auto w-full px-[20px] md:px-[32px] xl:px-0 py-[24px] md:py-[40px] flex flex-col items-center gap-[16px] md:gap-[24px]">
        {{-- Teks Open Play --}}
        <div class="flex flex-col gap-[4px] md:gap-[6px] items-center justify-center px-[20px] py-[4px]">
            <p class="font-['Poppins',sans-serif] font-medium leading-[18px] md:leading-[22px] text-[#4b7062] text-[12px] md:text-[15px] text-center">
                Cari teman online dan bermain bersama
            </p>
            <div class="bg-[rgba(232,237,226,0.85)] flex items-center justify-center overflow-hidden px-[14px] md:px-[20px] py-[2px] md:py-[4px] rounded-[999px]">
                <h2 class="font-['Poppins',sans-serif] font-extrabold leading-[28px] md:leading-[38px] text-[#073f36] text-[22px] md:text-[32px] text-center tracking-[-0.4px] whitespace-nowrap">
                    Open Play
                </h2>
            </div>
        </div>

        {{-- Laptop Showcase Image --}}
        <img src="{{ asset('assets/figma/home/ef7c1.webp') }}" alt="Jebreet Open Play - Cari Teman Main Bersama" class="w-full h-[244px] md:w-[780px] md:h-[487.5px] object-cover">

        {{-- Tombol Cari Sekarang --}}
        <a
            href="{{ route('matches.index') }}"
            class="bg-[#073f36] hover:bg-[#052e27] transition-colors flex items-center justify-center overflow-hidden px-[28px] md:px-[34px] py-[12px] md:py-[14px] rounded-[999px] shadow-[0px_6px_14px_0px_rgba(7,63,54,0.22)] font-['Poppins',sans-serif] font-semibold leading-[18px] text-[#f7f6f0] text-[13px] md:text-[14px] whitespace-nowrap"
        >
            Cari Sekarang
        </a>
    </section>

    {{-- 6. TESTIMONI PEMAIN --}}
    <section class="max-w-[1200px] mx-auto w-full px-[20px] md:px-[32px] xl:px-0 pt-[20px] md:pt-[48px] pb-[32px] md:pb-[64px] space-y-[20px] md:space-y-[28px]">
        {{-- Section Header --}}
        <div class="flex flex-col items-center text-center">
            <div class="inline-flex items-center px-[12px] md:px-[16px] py-[4px] rounded-[12px] md:rounded-[15px] bg-[#e8ede2]">
                <span class="font-['Poppins',sans-serif] font-bold text-[11px] md:text-[11.5px] leading-[16px] md:leading-[20px] text-[#0a5145]">
                    Our Testimonials
                </span>
            </div>

            <div class="mt-[8px] md:mt-[10px] flex flex-wrap items-center justify-center gap-[6px] md:gap-[8px]">
                <span class="font-['Poppins',sans-serif] font-bold text-[20px] sm:text-[24px] md:text-[27px] leading-[28px] md:leading-[42px] text-[#0a5145]">
                    Apa kata mereka tentang
                </span>
                {{-- Inline Jebreet Dark Green Wordmark --}}
                <span class="relative inline-block w-[70px] h-[18px] md:w-[95px] md:h-[24px]" aria-label="jebreet">
                    <span class="origin-top-left scale-[1.25] md:scale-[1.7] w-[56px] h-[14px] relative block">
                        <img src="{{ asset('assets/figma/home/f4673.svg') }}" alt="" class="absolute left-[3.7px] top-0 w-[3.7px] h-[3.7px]">
                        <img src="{{ asset('assets/figma/home/fdc61.svg') }}" alt="" class="absolute left-[51px] top-[1.6px] w-[2.5px] h-[4.4px] -skew-x-[11.44deg]">
                        <img src="{{ asset('assets/figma/home/2ea4e.svg') }}" alt="j" class="absolute left-0 top-[4.5px] w-[5.2px] h-[9.5px] -skew-x-[11.44deg]">
                        <img src="{{ asset('assets/figma/home/9d467.svg') }}" alt="e" class="absolute left-[5.6px] top-[4.3px] w-[7.6px] h-[8.3px] -skew-x-[11.44deg]">
                        <img src="{{ asset('assets/figma/home/44235.svg') }}" alt="b" class="absolute left-[13.8px] top-[1.6px] w-[7.9px] h-[11px] -skew-x-[11.44deg]">
                        <img src="{{ asset('assets/figma/home/df9bd.svg') }}" alt="r" class="absolute left-[22.5px] top-[4.3px] w-[5.3px] h-[8px] -skew-x-[11.44deg]">
                        <img src="{{ asset('assets/figma/home/6caac.svg') }}" alt="e" class="absolute left-[28.6px] top-[4.3px] w-[7.6px] h-[8.3px] -skew-x-[11.44deg]">
                        <img src="{{ asset('assets/figma/home/7b423.svg') }}" alt="e" class="absolute left-[37px] top-[4.3px] w-[7.6px] h-[8.3px] -skew-x-[11.44deg]">
                        <img src="{{ asset('assets/figma/home/89155.svg') }}" alt="t" class="absolute left-[45px] top-[2.2px] w-[5.5px] h-[10.3px] -skew-x-[11.44deg]">
                    </span>
                </span>
            </div>

            <p class="mt-[4px] md:mt-[8px] font-['Inter',sans-serif] text-[12px] md:text-[16px] leading-[19px] md:leading-[24px] text-[#4b7062]">
                Dari cari lapangan sampai selesai main,<br>ini cerita mereka.
            </p>
        </div>

        {{-- Testimonial Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-[12px] md:gap-[24px]">
            @forelse ($testimonials as $index => $testimonial)
                @php
                    $isFeatured = $index === 0;
                    $rating = max(1, min(5, (int) $testimonial->rating));
                    $stars = trim(str_repeat('★ ', $rating) . str_repeat('☆ ', 5 - $rating));
                    $sportLabel = strtoupper(str_replace('_', ' ', $testimonial->booking?->court?->sport_type ?? 'SPORT'));
                @endphp
                <div class="{{ $isFeatured ? 'bg-[#073f36]' : 'bg-[#f7f6f0] border border-[#d8e0d2]' }} rounded-[14px] p-[20px] flex flex-col justify-between gap-[16px] md:min-h-[220px]">
                    <div class="flex items-center justify-between font-['Inter',sans-serif] font-medium">
                        <span class="{{ $isFeatured ? 'text-[#dbe6b7]' : 'text-[#b47800]' }} text-[13px] leading-[18px]">{{ $stars }}</span>
                        <span class="{{ $isFeatured ? 'text-[#e8ede2]' : 'text-[#4b7062]' }} text-[10px] leading-[18px] tracking-wide">{{ $sportLabel }}</span>
                    </div>
                    <p class="font-['Inter',sans-serif] {{ $isFeatured ? 'font-medium text-[16px] leading-[25px] text-[#f7f6f0]' : 'font-normal text-[14px] leading-[22px] text-[#073f36]' }}">
                        “{{ $testimonial->comment }}”
                    </p>
                    <div>
                        <p class="font-['Inter',sans-serif] font-semibold text-[12px] leading-[18px] {{ $isFeatured ? 'text-[#f7f6f0]' : 'text-[#073f36]' }}">
                            {{ $testimonial->user?->name ?? 'Pemain Jebreet' }}
                        </p>
                        <p class="font-['Inter',sans-serif] text-[10px] leading-[16px] {{ $isFeatured ? 'text-[#cbdbcb]' : 'text-[#4b7062]' }}">
                            Main di {{ $testimonial->venue?->name ?? 'Jebreet Venue' }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="md:col-span-3 bg-[#f7f6f0] border border-[#d8e0d2] rounded-[14px] p-[24px] text-center">
                    <p class="font-['Inter',sans-serif] text-[14px] text-[#4b7062]">
                        Belum ada testimoni pemain yang ditampilkan. Jadilah yang pertama berbagi pengalaman bermainmu!
                    </p>
                </div>
            @endforelse
        </div>

        {{-- Share Story CTA --}}
        <div class="bg-[#e8ede2] rounded-[14px] p-[18px] md:px-[28px] md:py-[24px] flex flex-col md:flex-row md:items-center md:justify-between gap-[12px]">
            <div>
                <h3 class="font-['Poppins',sans-serif] font-bold text-[15px] md:text-[22px] leading-[23px] md:leading-[28px] text-[#073f36]">
                    Habis main? Giliran ceritamu.
                </h3>
                <p class="font-['Inter',sans-serif] text-[11px] md:text-[14px] leading-[18px] text-[#4b7062] mt-[2px]">
                    Ceritamu bantu pemain lain memilih lapangan.
                </p>
            </div>
            <a
                href="{{ auth()->check() ? route('bookings.index') : route('login') }}"
                class="w-full md:w-[220px] md:h-[48px] bg-[#073f36] hover:bg-[#052e27] transition-colors rounded-[8px] p-[12px] flex items-center justify-center font-['Inter',sans-serif] font-semibold text-[13px] leading-[20px] text-[#f7f6f0] shrink-0"
            >
                Tulis testimoni
            </a>
        </div>
    </section>

    {{-- 7. FOOTER (#104f43) --}}
    <footer class="relative bg-[#104f43] text-[#f5f7f2] overflow-hidden mt-auto">
        {{-- Bottom-right green wave (Mobile & Desktop) --}}
        <img src="{{ asset('assets/figma/home/6e456.svg') }}" alt="" class="md:hidden pointer-events-none absolute right-0 bottom-0 w-[170px] h-[180px]">
        <img src="{{ asset('assets/figma/home/9f2b9.svg') }}" alt="" class="hidden md:block pointer-events-none absolute right-0 bottom-0 w-[289px] h-[306px]">

        <div class="max-w-[1200px] mx-auto px-[20px] md:px-[32px] xl:px-0 pt-[30px] md:pt-[65px] pb-[28px] md:pb-[56px] relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-[24px] md:gap-[32px]">
                {{-- Brand & Address --}}
                <div class="md:col-span-5 flex flex-col justify-between">
                    <div>
                        <div aria-label="JEBREET">
                            <img src="{{ asset('assets/figma/jebreet-logo-white.svg') }}" alt="JEBREET" class="h-[46px] md:h-[58px] w-auto object-contain -ml-[6px]">
                        </div>

                        {{-- Address --}}
                        <div class="mt-[16px] md:mt-[20px] flex items-start gap-[6px]">
                            <img src="{{ asset('assets/figma/home/2ed3d.svg') }}" alt="" class="w-[12px] h-[12px] md:w-[15px] md:h-[15px] mt-[1px] shrink-0">
                            <p class="font-['Poppins',sans-serif] text-[11px] md:text-[12px] leading-[16px] md:leading-[18px] text-[#d8e7df] max-w-[280px] md:max-w-[320px]">
                                Kampus UNESA 1, Gedung A10,<br> Jl. Ketintang Wiyata,<br>Ketintang, Gayungan, Surabaya, East Java 60231
                        </div>
                    </div>

                    {{-- Social Icons (Desktop position) --}}
                    <div class="hidden md:flex items-center gap-[20px] mt-[48px]">
                        <a href="#" aria-label="Instagram" class="w-[20px] h-[20px] hover:opacity-80">
                            <img src="{{ asset('assets/figma/home/3a2ff.svg') }}" alt="Instagram" class="w-full h-full">
                        </a>
                        <a href="#" aria-label="TikTok" class="w-[20px] h-[20px] hover:opacity-80">
                            <img src="{{ asset('assets/figma/home/d6e44.svg') }}" alt="TikTok" class="w-full h-full">
                        </a>
                    </div>
                </div>

                {{-- Fitur & Tentang --}}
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
                            <li><a href="#gemini-chat-toggle" onclick="toggleChatDrawer()" class="hover:text-white">Pusat Bantuan</a></li>
                            <li><a href="#" class="hover:text-white">Syarat &amp; Ketentuan</a></li>
                            <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                        </ul>
                    </div>
                </div>

                {{-- Hubungi Kami --}}
                <div class="md:col-span-3">
                    <h4 class="font-['Inter',sans-serif] font-semibold text-[14px] md:text-[18px] leading-[22px] text-[#f5f7f2]">Hubungi Kami</h4>
                    <div class="mt-[10px] md:mt-[16px] space-y-[10px] md:space-y-[14px] font-['Inter',sans-serif] text-[13px] md:text-[15px] leading-[20px] text-[#f5f7f2]">
                        <a href="mailto:jebreetcourt@gmail.com" class="flex items-center gap-[8px] hover:underline">
                            <img src="{{ asset('assets/figma/home/4751f.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                            <span>jebreetcourt@gmail.com</span>
                        </a>
                        <a href="https://wa.me/6281357035751" class="flex items-center gap-[8px] hover:underline">
                            <img src="{{ asset('assets/figma/home/e7f96.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                            <span>+62 813-5703-5751</span>
                        </a>
                        <button type="button" onclick="toggleChatDrawer()" class="flex items-center gap-[8px] hover:underline cursor-pointer">
                            <img src="{{ asset('assets/figma/home/5f686.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                            <span>Contact us</span>
                        </button>
                    </div>

                    {{-- Social Icons (Mobile position) --}}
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

    {{-- Floating Gemini AI Assistant Drawer --}}
    <div class="fixed bottom-4 right-4 z-50 flex flex-col items-end">
        <div id="gemini-chatbox" class="hidden mb-2 w-[320px] sm:w-[360px] bg-white border border-[#d8e0d2] rounded-[16px] shadow-xl overflow-hidden">
            <div class="bg-[#003f36] text-white px-4 py-2.5 flex items-center justify-between">
                <span class="font-['Poppins',sans-serif] font-semibold text-[12px]">Admin JEBREET!</span>
                <button type="button" onclick="toggleChatDrawer()" class="text-white/80 hover:text-white text-sm cursor-pointer">&times;</button>
            </div>
            <div id="chat-messages" class="h-[200px] overflow-y-auto p-3 space-y-2 text-[12px] bg-[#faf9f4] text-[#073c38]">
                <div><em>Halo! Yuk ngobrol dengan Admin Jebreet.</em></div>
            </div>
            <form id="chat-form" class="p-2 bg-white border-t border-[#d8e0d2] flex gap-1.5">
                <input type="text" id="chat-input" placeholder="Tulis pertanyaan..." class="flex-1 text-[12px] px-2.5 py-1.5 rounded-[8px] border border-[#d9dcd9] focus:outline-none focus:border-[#073f36]" required>
                <button type="submit" class="px-3 py-1.5 bg-[#073f36] text-white rounded-[8px] text-[12px] font-semibold hover:bg-[#0b5748] cursor-pointer">Kirim</button>
            </form>
        </div>

        <button
            id="gemini-chat-toggle"
            type="button"
            onclick="toggleChatDrawer()"
            aria-label="Tanya Asisten AI Jebreet"
            class="w-[46px] h-[46px] rounded-full bg-[#073f36] text-white shadow-lg border border-white/20 flex items-center justify-center hover:bg-[#0b5748] transition-colors cursor-pointer"
        >
            <img src="{{ asset('assets/figma/home/5f686.svg') }}" alt="Chat AI" class="w-[20px] h-[20px]">
        </button>
    </div>

    <script>
    (function () {
        const navbar = document.getElementById('main-navbar');
        if (!navbar) return;

        function updateNavbarOnScroll() {
            const scrollY = window.scrollY || window.pageYOffset || 0;
            const progress = Math.min(Math.max(scrollY / 160, 0), 1);
            navbar.style.backgroundColor = `rgba(0, 63, 54, ${progress.toFixed(3)})`;
            navbar.style.boxShadow = progress > 0.05
                ? `0 2px 10px rgba(0, 0, 0, ${(0.25 * progress).toFixed(3)})`
                : 'none';
            navbar.style.backdropFilter = progress > 0.05
                ? `blur(${(8 * progress).toFixed(1)}px)`
                : 'none';
        }

        window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
        updateNavbarOnScroll();
    })();

    function toggleChatDrawer() {
        const box = document.getElementById('gemini-chatbox');
        if (box) {
            box.classList.toggle('hidden');
        }
    }

    function isSafeUrl(url) {
        return /^(https?:\/\/|\/)/i.test(url);
    }

    function appendTextWithAutoLinks(container, plainText) {
        const urlRegex = /(https?:\/\/[^\s<>"')]+)/gi;
        let lastIndex = 0;
        let match;

        while ((match = urlRegex.exec(plainText)) !== null) {
            if (match.index > lastIndex) {
                container.appendChild(document.createTextNode(plainText.slice(lastIndex, match.index)));
            }
            const url = match[1];
            if (isSafeUrl(url)) {
                const link = document.createElement('a');
                link.href = url;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.className = 'underline text-[#0b5748] font-medium';
                link.textContent = url;
                container.appendChild(link);
            } else {
                container.appendChild(document.createTextNode(url));
            }
            lastIndex = urlRegex.lastIndex;
        }

        if (lastIndex < plainText.length) {
            container.appendChild(document.createTextNode(plainText.slice(lastIndex)));
        }
    }

    function appendChatMessage(sender, text, allowLinks = false) {
        const box = document.getElementById('chat-messages');
        const row = document.createElement('div');
        const label = document.createElement('strong');
        label.textContent = sender + ': ';
        row.appendChild(label);

        if (!allowLinks) {
            row.appendChild(document.createTextNode(text));
        } else {
            const anchorRegex = /<a\s+[^>]*href=["']([^"']+)["'][^>]*>(.*?)<\/a>/gi;
            let lastIndex = 0;
            let match;

            while ((match = anchorRegex.exec(text)) !== null) {
                if (match.index > lastIndex) {
                    appendTextWithAutoLinks(row, text.slice(lastIndex, match.index));
                }

                const href = match[1].trim();
                const linkText = match[2].replace(/<[^>]*>/g, '').trim() || href;
                if (isSafeUrl(href)) {
                    const link = document.createElement('a');
                    link.href = href;
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                    link.className = 'underline text-[#0b5748] font-medium';
                    link.textContent = linkText;
                    row.appendChild(link);
                } else {
                    row.appendChild(document.createTextNode(linkText));
                }
                lastIndex = anchorRegex.lastIndex;
            }

            if (lastIndex < text.length) {
                appendTextWithAutoLinks(row, text.slice(lastIndex));
            }
        }

        box.appendChild(row);
        box.scrollTop = box.scrollHeight;
    }

    document.getElementById('chat-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const input = document.getElementById('chat-input');
        const msg = input.value.trim();
        if (!msg) return;

        appendChatMessage('Kamu', msg, false);
        input.value = '';

        try {
            const res = await fetch("{{ route('chat.gemini', [], false) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: msg })
            });

            if (res.status === 429) {
                appendChatMessage('Jebreet AI', 'Terlalu banyak permintaan. Tunggu sebentar sebelum mengirim pesan lagi.', false);
                return;
            }

            const data = await res.json();
            appendChatMessage('Jebreet AI', data.reply ?? 'Maaf, terjadi gangguan.', true);
        } catch (err) {
            appendChatMessage('Jebreet AI', 'Maaf, koneksi ke asisten sedang bermasalah. Silakan coba lagi.', false);
        }
    });

    (function () {
        const carousel = document.getElementById('sport-carousel');
        const btnLeft = document.getElementById('sport-scroll-left');
        const btnRight = document.getElementById('sport-scroll-right');
        const fadeRight = document.getElementById('sport-fade-right');
        const bar = document.getElementById('sport-scroll-bar');
        if (!carousel || !btnLeft || !btnRight || !fadeRight || !bar) return;

        function updateScrollCue() {
            const maxScroll = carousel.scrollWidth - carousel.clientWidth;
            if (maxScroll <= 4) {
                btnLeft.classList.add('hidden');
                btnRight.classList.add('hidden');
                fadeRight.classList.add('hidden');
                return;
            }
            const atStart = carousel.scrollLeft <= 8;
            const atEnd = carousel.scrollLeft >= maxScroll - 8;
            btnLeft.classList.toggle('hidden', atStart);
            btnRight.classList.toggle('hidden', atEnd);
            fadeRight.classList.toggle('hidden', atEnd);

            const ratio = Math.min(1, Math.max(0, carousel.scrollLeft / maxScroll));
            bar.style.transform = 'translateX(' + (ratio * 100) + '%)';
        }

        btnLeft.addEventListener('click', function () {
            carousel.scrollBy({ left: -160, behavior: 'smooth' });
        });
        btnRight.addEventListener('click', function () {
            carousel.scrollBy({ left: 160, behavior: 'smooth' });
        });
        carousel.addEventListener('scroll', updateScrollCue, { passive: true });
        window.addEventListener('resize', updateScrollCue);
        updateScrollCue();
    })();
    </script>
</body>
</html>
