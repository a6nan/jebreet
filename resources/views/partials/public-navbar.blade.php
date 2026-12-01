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
    <div class="max-w-[1200px] mx-auto h-[48px] md:h-[64px] px-[12px] md:px-[32px] xl:px-0 flex items-center justify-between">
        {{-- Left: Hamburger (Mobile) + Jebreet White Logo --}}
        <div class="flex items-center gap-[8px] shrink-0">
            <button
                type="button"
                id="mobile-nav-toggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mobile-nav-dropdown"
                class="md:hidden w-[30px] h-[30px] flex items-center justify-center rounded-[8px] text-white hover:bg-white/10 transition-colors cursor-pointer"
            >
                <svg class="w-[20px] h-[20px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            <a href="{{ route('home') }}" class="shrink-0 flex items-center" aria-label="JEBREET">
                <img src="{{ asset('assets/figma/jebreet-logo-white.svg') }}" alt="JEBREET" class="h-[28px] md:h-[44px] w-auto object-contain mt-[3px] md:mt-[6px]">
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
            <a href="{{ auth()->check() ? route('bookings.index') : route('login') }}" aria-label="Notifikasi" class="w-[28px] h-[28px] md:w-[24px] md:h-[24px] flex items-center justify-center hover:opacity-80 transition-opacity">
                <img src="{{ asset('assets/figma/home/d984e.svg') }}" alt="Notifikasi" class="w-[18px] h-[18px] md:w-[22px] md:h-[22px]">
            </a>

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="border md:border-[1.3px] border-white rounded-[20px] md:rounded-[39px] px-[10px] py-[5px] md:px-[16px] md:py-[5px] text-[10px] md:text-[13px] leading-none text-white hover:bg-white/10 transition-colors">
                        Admin
                    </a>
                @endif
                <a href="{{ route('profile.index') }}" class="border md:border-[1.3px] border-white {{ $active === 'profile' ? 'bg-white/15' : '' }} rounded-[20px] md:rounded-[39px] px-[10px] py-[5px] md:px-[16px] md:py-[5px] text-[10px] md:text-[13px] leading-none text-white hover:bg-white/10 transition-colors inline-flex items-center gap-[5px]">
                    <svg class="w-[12px] h-[12px] md:w-[14px] md:h-[14px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Profil</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="border md:border-[1.3px] border-white rounded-[20px] md:rounded-[39px] px-[11px] py-[5px] md:px-[20px] md:py-[5px] text-[10px] md:text-[13px] leading-none text-white hover:bg-white/10 transition-colors">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="border md:border-[1.3px] border-white rounded-[20px] md:rounded-[39px] px-[11px] py-[5px] md:px-[20px] md:py-[5px] text-[10px] md:text-[13px] leading-none text-white hover:bg-white/10 transition-colors">
                    Daftar
                </a>
            @endauth
        </div>
    </div>

    {{-- Mobile Dropdown Menu --}}
    <div id="mobile-nav-dropdown" class="md:hidden hidden bg-[#003f36]/95 backdrop-blur-md border-t border-white/15 px-[16px] py-[10px] shadow-lg">
        <nav class="flex flex-col gap-[4px] font-['Poppins',sans-serif] text-[13px] text-white">
            <a href="{{ route('home') }}" class="px-[10px] py-[8px] rounded-[8px] hover:bg-white/10 transition-colors {{ $active === 'home' ? 'font-semibold bg-white/10' : '' }}">Home</a>
            <a href="{{ route('matches.index') }}" class="px-[10px] py-[8px] rounded-[8px] hover:bg-white/10 transition-colors {{ $active === 'matches' ? 'font-semibold bg-white/10' : '' }}">Open Play</a>
            <a href="{{ route('venues.explore') }}" class="px-[10px] py-[8px] rounded-[8px] hover:bg-white/10 transition-colors {{ $active === 'explore' ? 'font-semibold bg-white/10' : '' }}">Venue Booking</a>
        </nav>
    </div>
</header>

<script>
(function() {
    const toggleBtn = document.getElementById('mobile-nav-toggle');
    const dropdown = document.getElementById('mobile-nav-dropdown');
    if (!toggleBtn || !dropdown) return;

    function setOpen(open) {
        dropdown.classList.toggle('hidden', !open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    toggleBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        setOpen(dropdown.classList.contains('hidden'));
    });

    document.addEventListener('click', function(e) {
        if (!dropdown.classList.contains('hidden') && !dropdown.contains(e.target) && !toggleBtn.contains(e.target)) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') setOpen(false);
    });
})();
</script>
