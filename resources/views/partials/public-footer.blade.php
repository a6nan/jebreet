{{-- FOOTER (#104f43) --}}
<footer class="relative bg-[#104f43] text-[#f5f7f2] overflow-hidden mt-auto">
    {{-- Bottom-right green wave (Mobile & Desktop) --}}
    <img src="{{ asset('assets/figma/home/6e456.svg') }}" alt="" class="md:hidden pointer-events-none absolute right-0 bottom-0 w-[170px] h-[180px]">
    <img src="{{ asset('assets/figma/home/9f2b9.svg') }}" alt="" class="hidden md:block pointer-events-none absolute right-0 bottom-0 w-[289px] h-[306px]">

    <div class="max-w-[1200px] mx-auto px-[20px] md:px-[32px] xl:px-0 pt-[36px] md:pt-[64px] pb-[28px] md:pb-[44px] relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-[24px] md:gap-[32px]">
            {{-- Brand & Address --}}
            <div class="md:col-span-5 flex flex-col justify-between">
                <div>
                    <div aria-label="JEBREET">
                        <img src="{{ asset('assets/figma/jebreet-logo-white.svg') }}" alt="JEBREET" class="h-[46px] md:h-[58px] w-auto object-contain -ml-[6px]">
                    </div>

                    {{-- Address --}}
                    <div class="mt-[16px] md:mt-[20px] flex items-start gap-[8px]">
                        <img src="{{ asset('assets/figma/home/2ed3d.svg') }}" alt="" class="w-[12px] h-[12px] md:w-[14px] md:h-[14px] mt-[2px] shrink-0">
                        <p class="font-['Poppins',sans-serif] text-[11px] md:text-[13px] leading-[16px] md:leading-[19px] text-[#d8e7df] max-w-[280px] md:max-w-[310px]">
                            Grand ITC Permata Hijau, Kantor Diamond No. 11 &amp; 12, Jl. Arteri Permata Hijau, Kota Administrasi Jakarta Selatan, DKI Jakarta, 12210, Indonesia
                        </p>
                    </div>
                </div>

                {{-- Social Icons (Desktop position) --}}
                <div class="hidden md:flex items-center gap-[20px] mt-[40px]">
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
                    <h4 class="font-['Inter',sans-serif] font-semibold text-[15px] md:text-[18px] leading-[22px] text-[#f5f7f2]">Fitur</h4>
                    <ul class="mt-[10px] md:mt-[18px] space-y-[10px] md:space-y-[16px] font-['Inter',sans-serif] text-[13px] md:text-[15px] leading-[20px] text-[#d8e7df]">
                        <li><a href="{{ route('matches.index') }}" class="hover:text-white transition-colors">Open Play</a></li>
                        <li><a href="{{ route('venues.explore') }}" class="hover:text-white transition-colors">Venue Booking</a></li>
                        <li><a href="{{ auth()->check() ? route('bookings.index') : route('login') }}" class="hover:text-white transition-colors">Riwayat Booking</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-['Inter',sans-serif] font-semibold text-[15px] md:text-[18px] leading-[22px] text-[#f5f7f2]">Tentang</h4>
                    <ul class="mt-[10px] md:mt-[18px] space-y-[10px] md:space-y-[16px] font-['Inter',sans-serif] text-[13px] md:text-[15px] leading-[20px] text-[#d8e7df]">
                        <li><a href="{{ route('terms') }}" class="hover:text-white transition-colors">Syarat &amp; Ketentuan</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-white transition-colors">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>

            {{-- Hubungi Kami --}}
            <div class="md:col-span-3">
                <h4 class="font-['Inter',sans-serif] font-semibold text-[15px] md:text-[18px] leading-[22px] text-[#f5f7f2]">Hubungi Kami</h4>
                <div class="mt-[10px] md:mt-[18px] space-y-[10px] md:space-y-[16px] font-['Inter',sans-serif] text-[13px] md:text-[15px] leading-[20px] text-[#f5f7f2]">
                    <a href="mailto:halo@jebreet.id" class="flex items-center gap-[8px] hover:underline">
                        <img src="{{ asset('assets/figma/home/4751f.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                        <span>halo@jebreet.id</span>
                    </a>
                    <a href="tel:+6281234567890" class="flex items-center gap-[8px] hover:underline">
                        <img src="{{ asset('assets/figma/home/e7f96.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                        <span>+62 812-3456-7890</span>
                    </a>
                    <a href="{{ route('home') }}#gemini-chat-toggle" onclick="if(typeof toggleChatDrawer==='function'){toggleChatDrawer();return false;}" class="flex items-center gap-[8px] hover:underline">
                        <img src="{{ asset('assets/figma/home/5f686.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                        <span>Contact us</span>
                    </a>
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

        <div class="mt-[28px] md:mt-[36px] pt-[16px] md:pt-[20px] border-t border-[#66a68f]/35">
            <p class="font-['Poppins',sans-serif] text-[10px] md:text-[11px] leading-[16px] text-[#c0d7cc]">
                © 2026 Jebreet. Seluruh hak cipta dilindungi.
            </p>
        </div>
    </div>
</footer>
