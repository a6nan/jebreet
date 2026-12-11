<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>{{ $venue->name }} - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36] overflow-x-hidden flex flex-col">

    {{-- 1. NAVBAR (#003f36) --}}
    @include('partials.public-navbar', ['active' => 'explore'])

    {{-- MAIN CONTENT --}}
    <main class="flex-1 max-w-[1200px] mx-auto w-full px-[16px] sm:px-[24px] md:px-[32px] xl:px-0 pt-[22px] md:pt-[32px] pb-[48px] md:pb-[64px]">

        <div class="mb-[16px]">
            <a href="{{ route('venues.explore') }}" class="inline-flex items-center gap-[6px] text-[13px] font-semibold text-[#177b6d] hover:underline">
                &larr; Kembali ke Explore
            </a>
        </div>

        {{-- 2. VENUE HERO CARD --}}
        <section class="bg-white border border-[#dce4db] rounded-[22px] overflow-hidden shadow-[0px_6px_20px_0px_rgba(7,63,54,0.06)]">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-5 relative h-[220px] sm:h-[280px] lg:h-auto min-h-[260px] bg-[#e8ede2]">
                    <img src="{{ $venue->image_url }}" alt="{{ $venue->name }}" class="w-full h-full object-cover">
                    <div class="absolute top-[14px] left-[14px] inline-flex items-center gap-[6px] px-[12px] py-[5px] rounded-full bg-[#073f36]/90 text-white text-[12px] font-semibold">
                        <span>★</span>
                        <span>{{ $venue->average_rating ?: '-' }} / 5</span>
                        <span class="text-[#cbdbcb]">({{ $venue->visibleReviews->count() }} ulasan)</span>
                    </div>
                </div>

                <div class="lg:col-span-7 p-[20px] md:p-[30px] flex flex-col justify-between gap-[18px]">
                    <div>
                        <div class="flex flex-wrap items-center gap-[8px]">
                            <span class="px-[10px] py-[3px] rounded-full bg-[#e8ede2] text-[#073f36] font-semibold text-[11px]">
                                {{ $venue->city }}
                            </span>
                            <span class="px-[10px] py-[3px] rounded-full bg-[#f7f6f0] border border-[#dce4db] text-[#4b7062] font-semibold text-[11px]">
                                Jam Operasional: {{ substr($venue->open_time, 0, 5) }} - {{ substr($venue->close_time, 0, 5) }}
                            </span>
                        </div>

                        <h1 class="mt-[10px] font-['Poppins',sans-serif] font-bold text-[24px] md:text-[32px] leading-[1.2] text-[#073f36]">
                            {{ $venue->name }}
                        </h1>

                        <p class="mt-[8px] text-[13px] md:text-[14px] text-[#586a60] flex flex-wrap items-center gap-[6px]">
                            <span>{{ $venue->address }}, {{ $venue->city }}</span>
                            @if($venue->maps_url)
                                <a href="{{ $venue->maps_url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#177b6d] hover:underline whitespace-nowrap">
                                    (Buka Peta &rarr;)
                                </a>
                            @endif
                        </p>

                        @if($venue->description)
                            <p class="mt-[12px] text-[13px] md:text-[14px] leading-[1.6] text-[#4b7062]">
                                {{ $venue->description }}
                            </p>
                        @endif

                        @if(!empty($venue->facilities))
                            <div class="mt-[14px] flex flex-wrap gap-[6px]">
                                @foreach($venue->facilities as $facility)
                                    <span class="px-[10px] py-[4px] rounded-[8px] bg-[#f7f6f0] border border-[#dce4db] text-[12px] font-medium text-[#073f36]">
                                        {{ $facility }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="pt-[16px] border-t border-[#dce4db] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-[12px]">
                        <div>
                            <p class="text-[11px] text-[#586a60]">Mulai dari</p>
                            <p class="font-['Poppins',sans-serif] font-bold text-[20px] text-[#073f36]">
                                Rp {{ number_format($venue->starting_price, 0, ',', '.') }} <span class="text-[12px] font-normal text-[#586a60]">/ jam</span>
                            </p>
                        </div>
                        <a
                            href="{{ route('bookings.create', $venue) }}"
                            class="h-[48px] px-[24px] rounded-[12px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white font-['Poppins',sans-serif] font-semibold text-[14px] inline-flex items-center justify-center whitespace-nowrap"
                        >
                            Cek Ketersediaan &amp; Booking Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. DAFTAR LAPANGAN (COURTS) --}}
        <section class="mt-[28px] md:mt-[36px]">
            <div class="flex items-center justify-between gap-4 mb-[16px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[20px] md:text-[24px] text-[#073f36]">
                    Daftar Lapangan (Courts)
                </h2>
                <span class="text-[13px] text-[#586a60]">{{ $venue->courts->count() }} lapangan tersedia</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[18px]">
                @foreach($venue->courts as $court)
                    <article class="bg-white border border-[#dce4db] rounded-[18px] overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="h-[160px] bg-[#e8ede2] overflow-hidden">
                                <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="w-full h-full object-cover">
                            </div>
                            <div class="p-[16px]">
                                <div class="flex items-center gap-[6px]">
                                    <span class="px-[9px] py-[2px] rounded-full bg-[#e8ede2] text-[#073f36] font-semibold text-[11px]">
                                        {{ ucfirst(str_replace('_', ' ', $court->sport_type)) }}
                                    </span>
                                    @if($court->surface_type)
                                        <span class="px-[9px] py-[2px] rounded-full bg-[#f7f6f0] border border-[#dce4db] text-[#586a60] text-[11px]">
                                            {{ $court->surface_type }}
                                        </span>
                                    @endif
                                </div>
                                <h3 class="mt-[8px] font-['Poppins',sans-serif] font-bold text-[16px] text-[#073f36]">
                                    {{ $court->name }}
                                </h3>
                                <div class="mt-[8px] text-[13px] text-[#586a60] space-y-0.5">
                                    <p>Weekday: <strong class="text-[#073f36]">Rp {{ number_format($court->price_per_hour) }}/jam</strong></p>
                                    @if($court->weekend_price_per_hour)
                                        <p>Weekend: <strong class="text-[#073f36]">Rp {{ number_format($court->weekend_price_per_hour) }}/jam</strong></p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="px-[16px] pb-[16px]">
                            <a
                                href="{{ route('bookings.create', ['venue' => $venue, 'court_id' => $court->id]) }}"
                                class="w-full h-[40px] rounded-[10px] bg-[#e8ede2] hover:bg-[#073f36] text-[#073f36] hover:text-white transition-colors font-semibold text-[13px] inline-flex items-center justify-center"
                            >
                                Pilih &amp; Cek Slot
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- 4. KEBIJAKAN & ULASAN PENYEWA --}}
        <section class="mt-[28px] md:mt-[36px] grid grid-cols-1 lg:grid-cols-12 gap-[20px]">
            <div class="lg:col-span-5 bg-[#faf9f4] border border-[#dce4db] rounded-[20px] p-[20px] md:p-[24px] space-y-[12px] h-fit">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36]">
                    Kebijakan Venue
                </h2>
                <div class="text-[13px] text-[#586a60] space-y-[10px]">
                    <p><strong class="text-[#073f36]">Kebijakan Reschedule:</strong><br>{{ $venue->reschedule_policy ?: '-' }}</p>
                    <p><strong class="text-[#073f36]">Kebijakan Pembatalan:</strong><br>{{ $venue->cancellation_policy ?: '-' }}</p>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white border border-[#dce4db] rounded-[20px] p-[20px] md:p-[24px]">
                <div class="flex items-center justify-between gap-3 pb-[12px] border-b border-[#dce4db]">
                    <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36]">
                        Ulasan Penyewa
                    </h2>
                    <span class="px-[10px] py-[3px] rounded-full bg-[#e8ede2] text-[#073f36] font-semibold text-[12px]">
                        Rating Rata-rata: {{ $venue->average_rating ?: '-' }}/5
                    </span>
                </div>

                <div class="mt-[14px] space-y-[12px]">
                    @forelse($venue->visibleReviews as $review)
                        <div class="rounded-[14px] bg-[#faf9f4] border border-[#dce4db] p-[14px]">
                            <div class="flex items-center justify-between gap-2">
                                <strong class="font-['Poppins',sans-serif] text-[14px] text-[#073f36]">{{ $review->user->name }}</strong>
                                <span class="text-[12px] font-semibold text-[#b47800]">★ {{ $review->rating }}/5</span>
                            </div>
                            <p class="mt-[4px] text-[13px] text-[#4b7062]">{{ $review->comment }}</p>
                        </div>
                    @empty
                        <p class="text-[13px] text-[#586a60] py-4 text-center">Belum ada ulasan untuk venue ini.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    {{-- 5. FOOTER (#104f43) --}}
    <footer class="relative bg-[#104f43] text-[#f5f7f2] overflow-hidden mt-auto">
        <img src="{{ asset('assets/figma/home/6e456.svg') }}" alt="" class="md:hidden pointer-events-none absolute right-0 bottom-0 w-[170px] h-[180px]">
        <img src="{{ asset('assets/figma/home/9f2b9.svg') }}" alt="" class="hidden md:block pointer-events-none absolute right-0 bottom-0 w-[289px] h-[306px]">

        <div class="max-w-[1200px] mx-auto px-[20px] md:px-[32px] xl:px-0 pt-[30px] md:pt-[65px] pb-[28px] md:pb-[56px] relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-[24px] md:gap-[32px]">
                <div class="md:col-span-5">
                    <img src="{{ asset('assets/figma/jebreet-logo-white.svg') }}" alt="JEBREET" class="h-[46px] md:h-[58px] w-auto object-contain -ml-[6px]">
                    <p class="mt-[16px] font-['Poppins',sans-serif] text-[9px] md:text-[10.5px] leading-[14px] text-[#d8e7df] max-w-[300px]">
                        Grand ITC Permata Hijau, Kantor Diamond No. 11 &amp; 12, Jl. Arteri Permata Hijau, Jakarta Selatan, 12210
                    </p>
                </div>
                <div class="md:col-span-3 md:pt-[18px]">
                    <h4 class="font-['Poppins',sans-serif] font-bold text-[10px] md:text-[13px] tracking-[1px] text-[#f5f7f2] uppercase">NAVIGASI</h4>
                    <ul class="mt-[12px] space-y-[10px] font-['Poppins',sans-serif] text-[10px] md:text-[13px] text-[#d8e7df]">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                        <li><a href="{{ route('matches.index') }}" class="hover:text-white">Open Play</a></li>
                        <li><a href="{{ route('venues.explore') }}" class="hover:text-white">Venue Booking</a></li>
                    </ul>
                </div>
                <div class="md:col-span-4 md:pt-[18px]">
                    <h4 class="font-['Poppins',sans-serif] font-bold text-[10px] md:text-[13px] tracking-[1px] text-[#f5f7f2] uppercase">HUBUNGI KAMI</h4>
                    <div class="mt-[12px] space-y-[8px] font-['Poppins',sans-serif] text-[10px] md:text-[13px] text-[#d8e7df]">
                        <p>jebreetcourt@gmail.com</p>
                        <p>+62 852-9444-1919</p>
                    </div>
                </div>
            </div>
            <div class="mt-[28px] pt-[16px] border-t border-white/15">
                <p class="font-['Poppins',sans-serif] text-[9px] md:text-[11px] text-[#c0d7cc]">© 2026 Jebreet. Seluruh hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

</body>
</html>
