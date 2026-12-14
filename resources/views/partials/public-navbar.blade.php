@php
    $active = $active ?? '';
    $transparentOnTop = $transparentOnTop ?? false;
@endphp

<header
    @if($transparentOnTop)
        id="main-navbar"
        class="fixed top-0 left-0 right-0 z-40 transition-colors duration-75"
        style="background-color: rgba(0, 63, 54, 0);"
    @else
        class="sticky top-0 z-40 bg-[#003f36] drop-shadow-[0px_2px_3px_rgba(0,0,0,0.25)]"
    @endif
>
    <div class="max-w-[1200px] mx-auto h-[58px] md:h-[64px] px-[14px] md:px-[32px] xl:px-0 flex items-center justify-between">
        {{-- Left: Hamburger (Mobile) + Jebreet White Logo --}}
        <div class="flex items-center gap-[10px] shrink-0">
            <button
                type="button"
                id="mobile-nav-toggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobile-nav-dropdown"
                class="jb-press md:hidden w-[38px] h-[38px] flex items-center justify-center rounded-[10px] text-white hover:bg-white/10 transition-colors cursor-pointer"
            >
                <svg class="w-[24px] h-[24px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            <a href="{{ route('home') }}" class="shrink-0 flex items-center" aria-label="JEBREET">
                <img src="{{ asset('assets/figma/jebreet-logo-white.svg') }}" alt="JEBREET" class="h-[38px] md:h-[44px] w-auto object-contain mt-[4px] md:mt-[6px]">
            </a>
        </div>

        {{-- Center Nav Links (Desktop) --}}
        <nav class="hidden md:flex items-center gap-[28px] font-['Poppins',sans-serif] text-[14.4px] leading-none text-white whitespace-nowrap">
            <a href="{{ route('home') }}" class="hover:opacity-80 transition-opacity {{ $active === 'home' ? 'font-medium' : '' }}">Home</a>
            <a href="{{ route('matches.index') }}" class="hover:opacity-80 transition-opacity {{ $active === 'matches' ? 'font-medium' : '' }}">Open Play</a>
            <a href="{{ route('venues.explore') }}" class="hover:opacity-80 transition-opacity {{ $active === 'explore' ? 'font-medium' : '' }}">Venue Booking</a>
        </nav>

        {{-- Right Actions --}}
        <div class="flex items-center gap-[8px] md:gap-[13px] shrink-0 font-['Poppins',sans-serif]">
            @auth
                @php
                    $notif = $navNotifications ?? [
                        'unpaid' => 0,
                        'dp_pending' => 0,
                        'confirmed_upcoming' => 0,
                        'refund_pending' => 0,
                        'active_total' => 0,
                        'recent' => collect(),
                    ];
                    $activeTotal = (int) ($notif['active_total'] ?? 0);
                @endphp
                <div class="relative">
                    <button
                        type="button"
                        id="notif-toggle"
                        aria-label="Notifikasi"
                        aria-expanded="false"
                        aria-controls="notif-dropdown"
                        class="jb-press relative w-[34px] h-[34px] md:w-[30px] md:h-[30px] flex items-center justify-center rounded-full hover:bg-white/10 transition-colors cursor-pointer"
                    >
                        <img src="{{ asset('assets/figma/home/d984e.svg') }}" alt="Notifikasi" class="w-[21px] h-[21px]">
                        @if($activeTotal > 0)
                            <span class="absolute -top-[3px] -right-[4px] min-w-[18px] h-[18px] px-[5px] rounded-full bg-[#dbe6b7] text-[#073f36] text-[10px] font-bold leading-none inline-flex items-center justify-center ring-2 ring-[#003f36]">
                                {{ $activeTotal > 99 ? '99+' : $activeTotal }}
                            </span>
                        @endif
                    </button>

                    <div
                        id="notif-dropdown"
                        class="jb-popover-enter hidden fixed left-3 right-3 top-[64px] sm:absolute sm:left-auto sm:right-0 sm:top-full sm:mt-[12px] sm:w-[340px] z-50"
                    >
                        <div class="hidden sm:block absolute -top-[6px] right-[10px] w-[12px] h-[12px] rotate-45 bg-[#073f36] border-l border-t border-white/15"></div>
                        <div class="relative rounded-[18px] bg-white border border-[#dce4db] shadow-[0px_14px_34px_rgba(7,63,54,0.18)] overflow-hidden text-[#073f36] font-['Inter',sans-serif]">
                            {{-- Dropdown Header --}}
                            <div class="bg-[#073f36] px-[18px] py-[14px] flex items-center justify-between text-white">
                                <span class="font-['Poppins',sans-serif] font-semibold text-[14px]">Notifikasi</span>
                                <span class="text-[11.5px] font-semibold px-[10px] py-[3px] rounded-full bg-white/15 text-[#dbe6b7]">
                                    {{ $activeTotal }} aktif
                                </span>
                            </div>

                            {{-- Ringkasan Status Booking --}}
                            <div class="divide-y divide-[#eef1ec] px-[18px]">
                                <div class="py-[11px] flex items-center justify-between gap-3 text-[13px]">
                                    <span class="text-[#4b7062]">Menunggu Pembayaran</span>
                                    <span class="min-w-[28px] px-[9px] py-[2px] rounded-full text-center text-[11.5px] font-semibold {{ ($notif['unpaid'] ?? 0) > 0 ? 'bg-[#fef6e6] text-[#9b6500]' : 'bg-[#f1f3f0] text-[#586a60]' }}">
                                        {{ $notif['unpaid'] ?? 0 }}
                                    </span>
                                </div>
                                <div class="py-[11px] flex items-center justify-between gap-3 text-[13px]">
                                    <span class="text-[#4b7062]">Menunggu Pelunasan DP</span>
                                    <span class="min-w-[28px] px-[9px] py-[2px] rounded-full text-center text-[11.5px] font-semibold {{ ($notif['dp_pending'] ?? 0) > 0 ? 'bg-[#e6f4f1] text-[#177b6d]' : 'bg-[#f1f3f0] text-[#586a60]' }}">
                                        {{ $notif['dp_pending'] ?? 0 }}
                                    </span>
                                </div>
                                <div class="py-[11px] flex items-center justify-between gap-3 text-[13px]">
                                    <span class="text-[#4b7062]">Jadwal Terkonfirmasi</span>
                                    <span class="min-w-[28px] px-[9px] py-[2px] rounded-full text-center text-[11.5px] font-semibold {{ ($notif['confirmed_upcoming'] ?? 0) > 0 ? 'bg-[#dbe6b7] text-[#073f36]' : 'bg-[#f1f3f0] text-[#586a60]' }}">
                                        {{ $notif['confirmed_upcoming'] ?? 0 }}
                                    </span>
                                </div>
                                <div class="py-[11px] flex items-center justify-between gap-3 text-[13px]">
                                    <span class="text-[#4b7062]">Proses Refund</span>
                                    <span class="min-w-[28px] px-[9px] py-[2px] rounded-full text-center text-[11.5px] font-semibold {{ ($notif['refund_pending'] ?? 0) > 0 ? 'bg-[#fdf2f2] text-[#9b2c2c]' : 'bg-[#f1f3f0] text-[#586a60]' }}">
                                        {{ $notif['refund_pending'] ?? 0 }}
                                    </span>
                                </div>
                            </div>

                            {{-- Aktivitas Terbaru --}}
                            <div class="border-t border-[#dce4db] bg-[#faf9f4]/70 px-[18px] py-[11px]">
                                @if(($notif['recent'] ?? collect())->isNotEmpty())
                                    <p class="text-[11px] font-semibold text-[#586a60] uppercase tracking-wider mb-[6px]">Aktivitas Terbaru</p>
                                    <div class="space-y-[6px]">
                                        @foreach($notif['recent'] as $item)
                                            @php
                                                if ($item->refund_status) {
                                                    $itemBadge = match($item->refund_status) {
                                                        'completed' => 'bg-[#e8ede2] text-[#073f36]',
                                                        'rejected' => 'bg-[#fdf2f2] text-[#9b2c2c]',
                                                        default => 'bg-[#fef6e6] text-[#9b6500]',
                                                    };
                                                    $itemLabel = match($item->refund_status) {
                                                        'completed' => 'Refund Selesai',
                                                        'rejected' => 'Refund Ditolak',
                                                        default => 'Refund Diproses',
                                                    };
                                                } elseif ($item->booking_status === 'confirmed' && $item->payment_status === 'dp_paid') {
                                                    $itemBadge = 'bg-[#e6f4f1] text-[#177b6d]';
                                                    $itemLabel = 'DP Lunas';
                                                } elseif ($item->booking_status === 'confirmed') {
                                                    $itemBadge = 'bg-[#dbe6b7] text-[#073f36]';
                                                    $itemLabel = 'Terkonfirmasi';
                                                } elseif ($item->booking_status === 'cancelled') {
                                                    $itemBadge = 'bg-[#fdf2f2] text-[#9b2c2c]';
                                                    $itemLabel = 'Dibatalkan';
                                                } elseif ($item->booking_status === 'completed') {
                                                    $itemBadge = 'bg-[#e8ede2] text-[#073f36]';
                                                    $itemLabel = 'Selesai';
                                                } else {
                                                    $itemBadge = 'bg-[#fef6e6] text-[#9b6500]';
                                                    $itemLabel = 'Menunggu Bayar';
                                                }
                                            @endphp
                                            <a href="{{ route('bookings.show', $item) }}" class="flex items-center justify-between gap-2.5 rounded-[10px] px-[8px] py-[6px] -mx-[8px] hover:bg-white transition-colors">
                                                <div class="min-w-0">
                                                    <p class="text-[12.5px] font-semibold text-[#073f36] truncate">
                                                        {{ $item->court?->venue?->name ?? $item->booking_code }}
                                                    </p>
                                                    <p class="text-[11px] text-[#586a60] truncate">
                                                        {{ $item->booking_date?->format('d M Y') }} &bull; {{ substr((string) $item->start_time, 0, 5) }}-{{ substr((string) $item->end_time, 0, 5) }}
                                                    </p>
                                                </div>
                                                <span class="shrink-0 px-[8px] py-[2px] rounded-full text-[10.5px] font-semibold {{ $itemBadge }}">
                                                    {{ $itemLabel }}
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-[12px] text-[#586a60]">Belum ada aktivitas booking.</p>
                                @endif
                            </div>

                            {{-- Footer CTA --}}
                            <div class="border-t border-[#dce4db] bg-[#faf9f4] px-[18px] py-[12px]">
                                <a href="{{ route('bookings.index') }}" class="jb-press w-full h-[38px] rounded-[10px] bg-[#073f36] hover:bg-[#052e27] text-white font-['Poppins',sans-serif] font-semibold text-[12.5px] flex items-center justify-center transition-colors">
                                    Lihat Lebih Lanjut
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" aria-label="Notifikasi" class="w-[34px] h-[34px] md:w-[24px] md:h-[24px] flex items-center justify-center hover:opacity-80 transition-opacity">
                    <img src="{{ asset('assets/figma/home/d984e.svg') }}" alt="Notifikasi" class="w-[22px] h-[22px]">
                </a>
            @endauth

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="jb-press border md:border-[1.3px] border-white rounded-[24px] md:rounded-[39px] px-[12px] py-[6px] md:px-[16px] md:py-[5px] text-[12px] md:text-[13px] leading-none text-white hover:bg-white/10 transition-colors">
                        Admin
                    </a>
                @endif
                <a href="{{ route('profile.index') }}" class="jb-press border md:border-[1.3px] border-white {{ $active === 'profile' ? 'bg-white/15' : '' }} rounded-[24px] md:rounded-[39px] px-[12px] py-[6px] md:px-[16px] md:py-[5px] text-[12px] md:text-[13px] leading-none text-white hover:bg-white/10 transition-colors inline-flex items-center gap-[6px]">
                    <svg class="w-[14px] h-[14px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Profil</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="jb-press border md:border-[1.3px] border-white rounded-[24px] md:rounded-[39px] px-[13px] py-[6px] md:px-[20px] md:py-[5px] text-[12px] md:text-[13px] leading-none text-white hover:bg-white/10 transition-colors">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="jb-press border md:border-[1.3px] border-white rounded-[24px] md:rounded-[39px] px-[13px] py-[6px] md:px-[20px] md:py-[5px] text-[12px] md:text-[13px] leading-none text-white hover:bg-white/10 transition-colors">
                    Daftar
                </a>
            @endauth
        </div>
    </div>

    {{-- Mobile Dropdown Menu --}}
    <div id="mobile-nav-dropdown" class="jb-popover-enter md:hidden hidden bg-[#003f36]/95 backdrop-blur-md border-t border-white/15 px-[16px] py-[12px] shadow-lg">
        <nav class="flex flex-col gap-[4px] font-['Poppins',sans-serif] text-[14px] text-white">
            <a href="{{ route('home') }}" class="px-[12px] py-[10px] rounded-[8px] hover:bg-white/10 transition-colors {{ $active === 'home' ? 'font-semibold bg-white/10' : '' }}">Home</a>
            <a href="{{ route('matches.index') }}" class="px-[12px] py-[10px] rounded-[8px] hover:bg-white/10 transition-colors {{ $active === 'matches' ? 'font-semibold bg-white/10' : '' }}">Open Play</a>
            <a href="{{ route('venues.explore') }}" class="px-[12px] py-[10px] rounded-[8px] hover:bg-white/10 transition-colors {{ $active === 'explore' ? 'font-semibold bg-white/10' : '' }}">Venue Booking</a>
        </nav>
    </div>
</header>

<script>
(function() {
    const toggleBtn = document.getElementById('mobile-nav-toggle');
    const dropdown = document.getElementById('mobile-nav-dropdown');
    const notifToggle = document.getElementById('notif-toggle');
    const notifDropdown = document.getElementById('notif-dropdown');

    function setMobileOpen(open) {
        if (!toggleBtn || !dropdown) return;
        dropdown.classList.toggle('hidden', !open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    function setNotifOpen(open) {
        if (!notifToggle || !notifDropdown) return;
        notifDropdown.classList.toggle('hidden', !open);
        notifToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (toggleBtn && dropdown) {
        toggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            const shouldOpen = dropdown.classList.contains('hidden');
            setNotifOpen(false);
            setMobileOpen(shouldOpen);
        });
    }

    if (notifToggle && notifDropdown) {
        notifToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const shouldOpen = notifDropdown.classList.contains('hidden');
            setMobileOpen(false);
            setNotifOpen(shouldOpen);
        });
    }

    document.addEventListener('click', function(e) {
        if (dropdown && !dropdown.classList.contains('hidden') && !dropdown.contains(e.target) && !toggleBtn.contains(e.target)) {
            setMobileOpen(false);
        }
        if (notifDropdown && !notifDropdown.classList.contains('hidden') && !notifDropdown.contains(e.target) && !notifToggle.contains(e.target)) {
            setNotifOpen(false);
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            setMobileOpen(false);
            setNotifOpen(false);
        }
    });
})();
</script>
