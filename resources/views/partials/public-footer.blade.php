<footer class="relative bg-[#104f43] text-[#f5f7f2] overflow-hidden mt-auto">
    <img src="{{ asset('assets/figma/home/6e456.svg') }}" alt="" class="md:hidden pointer-events-none absolute right-0 bottom-0 w-[170px] h-[180px]">
    <img src="{{ asset('assets/figma/home/9f2b9.svg') }}" alt="" class="hidden md:block pointer-events-none absolute right-0 bottom-0 w-[289px] h-[306px]">

    <div class="max-w-[1200px] mx-auto px-[20px] md:px-[32px] xl:px-0 pt-[30px] md:pt-[65px] pb-[28px] md:pb-[56px] relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-[24px] md:gap-[32px]">
            {{-- Brand & Alamat --}}
            <div class="md:col-span-5 flex flex-col justify-between">
                <div>
                    <div aria-label="JEBREET">
                        <img src="{{ asset('assets/figma/jebreet-logo-white.svg') }}" alt="JEBREET" class="h-[46px] md:h-[58px] w-auto object-contain -ml-[6px]">
                    </div>

                    <div class="mt-[16px] md:mt-[20px] flex items-start gap-[6px]">
                        <img src="{{ asset('assets/figma/home/2ed3d.svg') }}" alt="" class="w-[12px] h-[12px] md:w-[15px] md:h-[15px] mt-[2px] shrink-0">
                        <p class="font-['Poppins',sans-serif] text-[11px] md:text-[12px] leading-[16px] md:leading-[18px] text-[#d8e7df] max-w-[280px] md:max-w-[320px]">
                            Kampus UNESA 1, Gedung A10,<br>Jl. Ketintang Wiyata,<br>Ketintang, Gayungan, Surabaya, Jawa Timur 60231
                        </p>
                    </div>
                </div>
            </div>

            {{-- Navigasi --}}
            <div class="md:col-span-3 md:pt-[18px]">
                <h4 class="font-['Inter',sans-serif] font-semibold text-[14px] md:text-[18px] leading-[22px] text-[#f5f7f2]">Navigasi</h4>
                <ul class="mt-[8px] md:mt-[16px] space-y-[8px] md:space-y-[14px] font-['Inter',sans-serif] text-[13px] md:text-[15px] leading-[20px] text-[#d8e7df]">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                    <li><a href="{{ route('matches.index') }}" class="hover:text-white">Open Play</a></li>
                    <li><a href="{{ route('venues.explore') }}" class="hover:text-white">Cari Venue</a></li>
                    <li><a href="{{ auth()->check() ? route('bookings.index') : route('login') }}" class="hover:text-white">Booking Saya</a></li>
                    <li><a href="{{ route('terms') }}" class="hover:text-white">Syarat &amp; Ketentuan</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-white">Kebijakan Privasi</a></li>
                </ul>
            </div>

            {{-- Hubungi Kami --}}
            <div class="md:col-span-4 md:pt-[18px]">
                <h4 class="font-['Inter',sans-serif] font-semibold text-[14px] md:text-[18px] leading-[22px] text-[#f5f7f2]">Hubungi Kami</h4>
                <div class="mt-[10px] md:mt-[16px] space-y-[10px] md:space-y-[14px] font-['Inter',sans-serif] text-[13px] md:text-[15px] leading-[20px] text-[#f5f7f2]">
                    <a href="mailto:jebreetcourt@gmail.com" class="flex items-center gap-[8px] hover:underline">
                        <img src="{{ asset('assets/figma/home/4751f.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                        <span>jebreetcourt@gmail.com</span>
                    </a>
                    <a href="https://wa.me/6281357035751" target="_blank" rel="noopener noreferrer" class="flex items-center gap-[8px] hover:underline">
                        <img src="{{ asset('assets/figma/home/e7f96.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                        <span>+62 813-5703-5751</span>
                    </a>
                    @if($hasChatDrawer ?? false)
                        <button type="button" onclick="toggleChatDrawer()" class="flex items-center gap-[8px] hover:underline cursor-pointer">
                            <img src="{{ asset('assets/figma/home/5f686.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                            <span>Chat Admin</span>
                        </button>
                    @else
                        <a href="https://wa.me/6281357035751" target="_blank" rel="noopener noreferrer" class="flex items-center gap-[8px] hover:underline">
                            <img src="{{ asset('assets/figma/home/5f686.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                            <span>Chat WhatsApp</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-[28px] md:mt-[42px] pt-[16px] md:pt-[22px] border-t border-white/15">
            <p class="font-['Poppins',sans-serif] text-[10px] md:text-[11px] leading-[16px] text-[#c0d7cc]">
                © 2026 Jebreet.
            </p>
        </div>
    </div>
</footer>
