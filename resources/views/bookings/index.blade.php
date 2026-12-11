<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>My Booking - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36] overflow-x-hidden flex flex-col">

    {{-- 1. NAVBAR (#003f36) --}}
    @include('partials.public-navbar', ['active' => 'bookings'])

    {{-- MAIN CONTENT --}}
    <main class="flex-1 max-w-[1200px] mx-auto w-full px-[16px] sm:px-[24px] md:px-[32px] xl:px-0 pt-[24px] md:pt-[34px] pb-[48px] md:pb-[64px]">

        {{-- 2. HEADER & LOYALTY CARD --}}
        <section class="bg-[#073f36] rounded-[22px] p-[22px] md:p-[32px] text-[#f7f6f0] shadow-[0px_8px_24px_0px_rgba(7,63,54,0.14)]">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-[18px]">
                <div>
                    <a href="{{ route('profile.index') }}" class="inline-flex items-center gap-[6px] text-[12px] font-medium text-[#cbdbcb] hover:text-white transition-colors">
                        &larr; Kembali ke Profil Akun
                    </a>
                    <h1 class="mt-[8px] font-['Poppins',sans-serif] font-bold text-[24px] md:text-[32px] leading-[1.2] text-white">
                        Daftar Reservasi Saya
                    </h1>
                    <p class="mt-[4px] text-[13px] md:text-[14px] text-[#cbdbcb]">
                        Pantau status pembayaran, e-ticket, reschedule, hingga ulasan venue di satu tempat.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-[10px] shrink-0">
                    <div class="rounded-[14px] bg-white/10 border border-white/15 px-[16px] py-[10px]">
                        <p class="text-[11px] text-[#cbdbcb]">Badge Loyalitas</p>
                        <p class="font-['Poppins',sans-serif] font-bold text-[14px] text-[#dbe6b7]">{{ auth()->user()->badge }}</p>
                    </div>
                    <div class="rounded-[14px] bg-white/10 border border-white/15 px-[16px] py-[10px]">
                        <p class="text-[11px] text-[#cbdbcb]">Saldo Jebreet Points</p>
                        <p class="font-['Poppins',sans-serif] font-bold text-[14px] text-white">{{ number_format(auth()->user()->points ?? 0) }} poin</p>
                    </div>
                    <a
                        href="{{ route('venues.explore') }}"
                        class="h-[46px] px-[18px] rounded-[12px] bg-[#dbe6b7] hover:bg-[#cddba1] text-[#073f36] font-['Poppins',sans-serif] font-semibold text-[13px] inline-flex items-center justify-center transition-colors"
                    >
                        + Booking Baru
                    </a>
                </div>
            </div>
        </section>

        {{-- 3. DAFTAR BOOKING --}}
        <section class="mt-[24px] md:mt-[30px] space-y-[14px]">
            @forelse($bookings as $b)
                @php
                    $bookingBadge = match($b->booking_status) {
                        'confirmed' => 'bg-[#e8ede2] text-[#073f36]',
                        'completed' => 'bg-[#dbe6b7] text-[#073f36]',
                        'cancelled' => 'bg-[#fdf2f2] text-[#9b2c2c]',
                        default => 'bg-[#fef6e6] text-[#9b6500]',
                    };
                    $paymentBadge = match($b->payment_status) {
                        'paid' => 'bg-[#e8ede2] text-[#073f36]',
                        'dp_paid' => 'bg-[#e6f4f1] text-[#177b6d]',
                        'refunded' => 'bg-[#eef2f5] text-[#4b5c6b]',
                        default => 'bg-[#fdf2f2] text-[#9b2c2c]',
                    };
                @endphp

                <article class="bg-white border border-[#dce4db] hover:border-[#073f36]/40 transition-colors rounded-[20px] p-[18px] md:p-[24px]">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-[16px]">
                        <div class="space-y-[8px] min-w-0">
                            <div class="flex flex-wrap items-center gap-[8px]">
                                <span class="font-['Poppins',sans-serif] font-bold text-[13px] md:text-[14px] text-[#177b6d]">
                                    {{ $b->booking_code }}
                                </span>
                                <span class="px-[10px] py-[2px] rounded-full text-[11px] font-semibold {{ $bookingBadge }}">
                                    {{ strtoupper($b->booking_status) }}
                                </span>
                                <span class="px-[10px] py-[2px] rounded-full text-[11px] font-semibold {{ $paymentBadge }}">
                                    {{ strtoupper($b->payment_status) }}
                                </span>
                            </div>

                            <div>
                                <h2 class="font-['Poppins',sans-serif] font-bold text-[17px] md:text-[19px] text-[#073f36] truncate">
                                    {{ $b->court->venue->name }}
                                </h2>
                                <p class="text-[13px] md:text-[14px] text-[#586a60]">
                                    {{ $b->court->name }}
                                    <span class="mx-1.5">•</span>
                                    {{ $b->booking_date->format('d M Y') }} | {{ substr($b->start_time,0,5) }} - {{ substr($b->end_time,0,5) }}
                                </p>
                            </div>

                            @if(($b->points_used ?? 0) > 0 || ($b->points_earned ?? 0) > 0)
                                <p class="text-[12px] text-[#4b7062] bg-[#f7f6f0] inline-block px-[10px] py-[4px] rounded-[8px] border border-[#dce4db]">
                                    Poin Ditukar: <strong>{{ number_format($b->points_used ?? 0) }} poin</strong> (-Rp {{ number_format($b->points_discount ?? 0) }})
                                    <span class="mx-1.5">|</span>
                                    Poin Didapat{{ $b->payment_status === 'paid' ? '' : ' (saat lunas)' }}: <strong>+{{ number_format($b->points_earned ?? 0) }} poin</strong>
                                </p>
                            @endif
                        </div>

                        <div class="flex flex-row md:flex-col items-center md:items-end justify-between gap-[10px] shrink-0 pt-[12px] md:pt-0 border-t md:border-t-0 border-[#dce4db]">
                            <div class="md:text-right">
                                <p class="text-[11px] text-[#586a60]">Total Tagihan</p>
                                <p class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] text-[#073f36]">
                                    Rp {{ number_format($b->total_price) }}
                                </p>
                            </div>

                            <a
                                href="{{ route('bookings.show', $b) }}"
                                class="h-[42px] px-[18px] rounded-[12px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white font-['Poppins',sans-serif] font-semibold text-[13px] inline-flex items-center justify-center whitespace-nowrap"
                            >
                                Detail / E-Ticket / Kelola
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="bg-white border border-[#dce4db] rounded-[20px] p-[36px] text-center">
                    <p class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36]">
                        Belum ada riwayat booking.
                    </p>
                    <p class="mt-[4px] text-[14px] text-[#586a60]">
                        Yuk cari lapangan olahraga favoritmu dan buat reservasi pertama!
                    </p>
                    <a
                        href="{{ route('venues.explore') }}"
                        class="mt-[18px] inline-flex items-center justify-center h-[44px] px-[22px] rounded-[12px] bg-[#073f36] hover:bg-[#052e27] text-white font-['Poppins',sans-serif] font-semibold text-[13px] transition-colors"
                    >
                        Jelajahi Venue
                    </a>
                </div>
            @endforelse
        </section>
    </main>

    {{-- 4. FOOTER (#104f43) --}}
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
                </div>
                <div class="md:col-span-3 md:pt-[18px]">
                    <h4 class="font-['Poppins',sans-serif] font-bold text-[10px] md:text-[13px] tracking-[1px] text-[#f5f7f2] uppercase">NAVIGASI</h4>
                    <ul class="mt-[12px] md:mt-[18px] space-y-[10px] md:space-y-[14px] font-['Poppins',sans-serif] text-[9px] md:text-[13px] text-[#d8e7df]">
                        <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                        <li><a href="{{ route('matches.index') }}" class="hover:text-white">Open Play</a></li>
                        <li><a href="{{ route('venues.explore') }}" class="hover:text-white">Venue Booking</a></li>
                    </ul>
                </div>
                <div class="md:col-span-4 md:pt-[18px]">
                    <h4 class="font-['Poppins',sans-serif] font-bold text-[10px] md:text-[13px] tracking-[1px] text-[#f5f7f2] uppercase">HUBUNGI KAMI</h4>
                    <div class="mt-[12px] md:mt-[18px] space-y-[10px] font-['Poppins',sans-serif] text-[9px] md:text-[13px] text-[#d8e7df]">
                        <p>jebreetcourt@gmail.com</p>
                        <p>+62 852-9444-1919</p>
                    </div>
                </div>
            </div>
            <div class="mt-[28px] md:mt-[42px] pt-[16px] md:pt-[22px] border-t border-white/15">
                <p class="font-['Poppins',sans-serif] text-[8.5px] md:text-[11px] leading-[14px] md:leading-[18px] text-[#c0d7cc]">
                    © 2026 Jebreet. Seluruh hak cipta dilindungi.
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
