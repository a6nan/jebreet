<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Buat Akun Baru - Jebreet</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#111513] lg:bg-white min-h-screen flex items-center justify-center lg:items-stretch lg:justify-start font-['Poppins',sans-serif] antialiased">

    {{-- Desktop Left Brand Panel --}}
    <div class="hidden lg:flex lg:w-[49%] bg-[#f7f6f0] flex-col justify-between p-[48px] xl:p-[64px] min-h-screen">
        <div>
            {{-- Jebreet Logo --}}
            <a href="{{ route('home') }}" class="relative inline-block w-[200px] h-[51px]" aria-label="Jebreet">
                <div class="relative w-[56px] h-[54px] inline-block">
                    <img src="{{ asset('assets/figma/auth/da809.svg') }}" alt="" class="absolute left-[22.5px] top-0 w-[7.5px] h-[7.5px]">
                    <img src="{{ asset('assets/figma/auth/7564b.svg') }}" alt="" class="absolute left-[6.8px] top-[9.8px] w-[28px] h-[19px]">
                    <img src="{{ asset('assets/figma/auth/f8a0c.svg') }}" alt="" class="absolute left-[3.4px] top-[25.3px] w-[19.5px] h-[24.6px]">
                    <img src="{{ asset('assets/figma/auth/22037.svg') }}" alt="" class="absolute left-[14px] top-[14.2px] w-[30.7px] h-[18.1px]">
                    <img src="{{ asset('assets/figma/auth/c8c1b.svg') }}" alt="" class="absolute left-[3.5px] top-[0.7px] w-[4.5px] h-[4.9px]">
                    <img src="{{ asset('assets/figma/auth/71f98.svg') }}" alt="" class="absolute left-[6.5px] top-[4.1px] w-[2.3px] h-[2.8px]">
                    <img src="{{ asset('assets/figma/auth/9bcea.svg') }}" alt="" class="absolute left-[43.1px] top-[1.5px] w-[12px] h-[12px]">
                    <img src="{{ asset('assets/figma/auth/cb9ea.svg') }}" alt="" class="absolute left-0 top-[21.2px] w-[10.1px] h-[3.4px]">
                    <img src="{{ asset('assets/figma/auth/58990.svg') }}" alt="" class="absolute left-[0.2px] top-[25px] w-[7.6px] h-[3px]">
                </div>
                <div class="absolute left-[67px] top-[9px] w-[138px] h-[34px]">
                    <img src="{{ asset('assets/figma/auth/83ab7.svg') }}" alt="" class="absolute left-[9.5px] top-0 w-[8.5px] h-[8.5px]">
                    <img src="{{ asset('assets/figma/auth/8b2b4.svg') }}" alt="" class="absolute left-[119px] top-[4px] w-[7.6px] h-[10px]">
                    <img src="{{ asset('assets/figma/auth/04d4b.svg') }}" alt="j" class="absolute left-0 top-[10.7px] w-[16.3px] h-[21.6px] -skew-x-[11.31deg]">
                    <img src="{{ asset('assets/figma/auth/8fdb2.svg') }}" alt="e" class="absolute left-[13.4px] top-[10.2px] w-[21.2px] h-[18.8px] -skew-x-[11.31deg]">
                    <img src="{{ asset('assets/figma/auth/59b2f.svg') }}" alt="b" class="absolute left-[32.2px] top-[4px] w-[23.1px] h-[25px] -skew-x-[11.31deg]">
                    <img src="{{ asset('assets/figma/auth/07f08.svg') }}" alt="r" class="absolute left-[52.3px] top-[10.3px] w-[15.8px] h-[18.2px] -skew-x-[11.31deg]">
                    <img src="{{ asset('assets/figma/auth/3797d.svg') }}" alt="e" class="absolute left-[66.3px] top-[10.2px] w-[21.2px] h-[18.8px] -skew-x-[11.31deg]">
                    <img src="{{ asset('assets/figma/auth/ac997.svg') }}" alt="e" class="absolute left-[85.4px] top-[10.2px] w-[21.2px] h-[18.8px] -skew-x-[11.31deg]">
                    <img src="{{ asset('assets/figma/auth/11e11.svg') }}" alt="t" class="absolute left-[103.9px] top-[5.5px] w-[17.5px] h-[23.5px] -skew-x-[11.31deg]">
                </div>
            </a>

            <h2 class="mt-[48px] font-bold text-[42px] xl:text-[48px] leading-[1.2] text-[#003f36]">
                Find Your Court<br>Play Your Game!
            </h2>
        </div>

        <div class="mt-8 flex items-center justify-center">
            <img src="{{ asset('assets/figma/home/ef7c1.webp') }}" alt="Aplikasi Jebreet di Perangkat" class="w-full max-w-[600px] h-auto object-contain rounded-[16px]">
        </div>
    </div>

    {{-- Right / Mobile Form Panel --}}
    <div class="w-full lg:w-[51%] flex items-center justify-center p-0 sm:p-4 lg:p-10">
        <div class="relative w-full max-w-[390px] sm:max-w-[460px] min-h-[844px] sm:min-h-[820px] bg-white sm:rounded-[32px] shadow-[0px_8px_24px_0px_rgba(13,26,18,0.14)] overflow-hidden flex flex-col justify-between">
            {{-- Top-left green wave decoration --}}
            <div class="pointer-events-none absolute left-0 top-0 w-[160px] h-[74px] sm:w-[190px] sm:h-[88px]">
                <img src="{{ asset('assets/figma/auth/518a1.svg') }}" alt="" class="block w-full h-full object-fill">
            </div>

            {{-- Bottom cream & sage wave decoration --}}
            <div class="pointer-events-none absolute left-0 bottom-0 w-full h-[76px]">
                <img src="{{ asset('assets/figma/auth/cad47.svg') }}" alt="" class="block w-full h-full object-cover">
            </div>

            {{-- Close button --}}
            <a href="{{ route('home') }}" aria-label="Tutup" class="absolute right-[18px] top-[18px] z-20 w-[38px] h-[38px] rounded-full bg-[#f5f3f1] flex items-center justify-center hover:bg-[#ebe7e3] transition-colors">
                <img src="{{ asset('assets/figma/auth/f65fb.svg') }}" alt="Tutup" class="w-[20px] h-[20px]">
            </a>

            {{-- Main Content --}}
            <div class="relative z-10 px-[26px] pt-[42px] pb-[26px] flex-1 flex flex-col justify-between">
                <div>
                    {{-- Jebreet Logo --}}
                    <div class="mx-auto mb-[14px] relative w-[210px] h-[54px]" aria-label="Jebreet">
                        <div class="absolute left-0 top-0 w-[56px] h-[54px]">
                            <img src="{{ asset('assets/figma/auth/da809.svg') }}" alt="" class="absolute left-[22.5px] top-0 w-[7.5px] h-[7.5px]">
                            <img src="{{ asset('assets/figma/auth/7564b.svg') }}" alt="" class="absolute left-[6.8px] top-[9.8px] w-[28px] h-[19px]">
                            <img src="{{ asset('assets/figma/auth/f8a0c.svg') }}" alt="" class="absolute left-[3.4px] top-[25.3px] w-[19.5px] h-[24.6px]">
                            <img src="{{ asset('assets/figma/auth/22037.svg') }}" alt="" class="absolute left-[14px] top-[14.2px] w-[30.7px] h-[18.1px]">
                            <img src="{{ asset('assets/figma/auth/c8c1b.svg') }}" alt="" class="absolute left-[3.5px] top-[0.7px] w-[4.5px] h-[4.9px]">
                            <img src="{{ asset('assets/figma/auth/71f98.svg') }}" alt="" class="absolute left-[6.5px] top-[4.1px] w-[2.3px] h-[2.8px]">
                            <img src="{{ asset('assets/figma/auth/9bcea.svg') }}" alt="" class="absolute left-[43.1px] top-[1.5px] w-[12px] h-[12px]">
                            <img src="{{ asset('assets/figma/auth/cb9ea.svg') }}" alt="" class="absolute left-0 top-[21.2px] w-[10.1px] h-[3.4px]">
                            <img src="{{ asset('assets/figma/auth/58990.svg') }}" alt="" class="absolute left-[0.2px] top-[25px] w-[7.6px] h-[3px]">
                        </div>
                        <div class="absolute left-[67px] top-[9px] w-[138px] h-[34px]">
                            <img src="{{ asset('assets/figma/auth/83ab7.svg') }}" alt="" class="absolute left-[9.5px] top-0 w-[8.5px] h-[8.5px]">
                            <img src="{{ asset('assets/figma/auth/8b2b4.svg') }}" alt="" class="absolute left-[119px] top-[4px] w-[7.6px] h-[10px]">
                            <img src="{{ asset('assets/figma/auth/04d4b.svg') }}" alt="j" class="absolute left-0 top-[10.7px] w-[16.3px] h-[21.6px] -skew-x-[11.31deg]">
                            <img src="{{ asset('assets/figma/auth/8fdb2.svg') }}" alt="e" class="absolute left-[13.4px] top-[10.2px] w-[21.2px] h-[18.8px] -skew-x-[11.31deg]">
                            <img src="{{ asset('assets/figma/auth/59b2f.svg') }}" alt="b" class="absolute left-[32.2px] top-[4px] w-[23.1px] h-[25px] -skew-x-[11.31deg]">
                            <img src="{{ asset('assets/figma/auth/07f08.svg') }}" alt="r" class="absolute left-[52.3px] top-[10.3px] w-[15.8px] h-[18.2px] -skew-x-[11.31deg]">
                            <img src="{{ asset('assets/figma/auth/3797d.svg') }}" alt="e" class="absolute left-[66.3px] top-[10.2px] w-[21.2px] h-[18.8px] -skew-x-[11.31deg]">
                            <img src="{{ asset('assets/figma/auth/ac997.svg') }}" alt="e" class="absolute left-[85.4px] top-[10.2px] w-[21.2px] h-[18.8px] -skew-x-[11.31deg]">
                            <img src="{{ asset('assets/figma/auth/11e11.svg') }}" alt="t" class="absolute left-[103.9px] top-[5.5px] w-[17.5px] h-[23.5px] -skew-x-[11.31deg]">
                        </div>
                    </div>

                    {{-- Heading --}}
                    <h1 class="text-center font-semibold text-[26px] leading-[34px] text-[#111513] tracking-[-0.01em]">
                        Buat Akun Baru
                    </h1>
                    <p class="mt-[4px] text-center font-normal text-[14px] leading-[21px] text-[#525653]">
                        Daftar sekarang dan mulai booking<br>lapangan favoritmu!
                    </p>

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="mt-3 rounded-[12px] bg-red-50 border border-red-200 px-3.5 py-2 text-[12px] text-red-700 font-medium">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form --}}
                    <form method="POST" action="{{ route('register') }}" class="mt-[20px] space-y-[12px]">
                        @csrf

                        {{-- Nama Lengkap --}}
                        <div class="bg-white border-[1.5px] border-[#d9dcd9] focus-within:border-[#0b5748] rounded-[14px] h-[48px] px-[18px] flex items-center gap-[16px] transition-colors">
                            <img src="{{ asset('assets/figma/auth/667e0.svg') }}" alt="" class="w-[20px] h-[20px] shrink-0">
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                required
                                autocomplete="name"
                                class="w-full bg-transparent text-[14px] leading-[21px] text-[#111513] placeholder:text-[#515552] focus:outline-none"
                            >
                        </div>

                        {{-- Email --}}
                        <div class="bg-white border-[1.5px] border-[#d9dcd9] focus-within:border-[#0b5748] rounded-[14px] h-[48px] px-[18px] flex items-center gap-[16px] transition-colors">
                            <img src="{{ asset('assets/figma/auth/a65ea.svg') }}" alt="" class="w-[20px] h-[20px] shrink-0">
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email"
                                required
                                autocomplete="email"
                                class="w-full bg-transparent text-[14px] leading-[21px] text-[#111513] placeholder:text-[#515552] focus:outline-none"
                            >
                        </div>

                        {{-- Nomor HP --}}
                        <div class="bg-white border-[1.5px] border-[#d9dcd9] focus-within:border-[#0b5748] rounded-[14px] h-[48px] px-[18px] flex items-center gap-[16px] transition-colors">
                            <img src="{{ asset('assets/figma/auth/f877a.svg') }}" alt="" class="w-[20px] h-[20px] shrink-0">
                            <input
                                type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                placeholder="Masukkan nomor HP (opsional)"
                                autocomplete="tel"
                                class="w-full bg-transparent text-[14px] leading-[21px] text-[#111513] placeholder:text-[#515552] focus:outline-none"
                            >
                        </div>

                        {{-- Password --}}
                        <div class="bg-white border-[1.5px] border-[#d9dcd9] focus-within:border-[#0b5748] rounded-[14px] h-[48px] px-[18px] flex items-center gap-[16px] transition-colors">
                            <img src="{{ asset('assets/figma/auth/5c187.svg') }}" alt="" class="w-[20px] h-[20px] shrink-0">
                            <input
                                id="reg-password"
                                type="password"
                                name="password"
                                placeholder="Buat password"
                                required
                                autocomplete="new-password"
                                class="w-full bg-transparent text-[14px] leading-[21px] text-[#111513] placeholder:text-[#515552] focus:outline-none"
                            >
                            <button type="button" onclick="togglePasswordVisibility('reg-password')" aria-label="Tampilkan password" class="shrink-0 p-1 opacity-80 hover:opacity-100">
                                <img src="{{ asset('assets/figma/auth/73d7f.svg') }}" alt="" class="w-[20px] h-[20px]">
                            </button>
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div class="bg-white border-[1.5px] border-[#d9dcd9] focus-within:border-[#0b5748] rounded-[14px] h-[48px] px-[18px] flex items-center gap-[16px] transition-colors">
                            <img src="{{ asset('assets/figma/auth/5c187.svg') }}" alt="" class="w-[20px] h-[20px] shrink-0">
                            <input
                                id="reg-password-confirm"
                                type="password"
                                name="password_confirmation"
                                placeholder="Konfirmasi password"
                                required
                                autocomplete="new-password"
                                class="w-full bg-transparent text-[14px] leading-[21px] text-[#111513] placeholder:text-[#515552] focus:outline-none"
                            >
                            <button type="button" onclick="togglePasswordVisibility('reg-password-confirm')" aria-label="Tampilkan password" class="shrink-0 p-1 opacity-80 hover:opacity-100">
                                <img src="{{ asset('assets/figma/auth/73d7f.svg') }}" alt="" class="w-[20px] h-[20px]">
                            </button>
                        </div>

                        {{-- Submit --}}
                        <div class="pt-[4px]">
                            <button
                                type="submit"
                                class="w-full h-[52px] rounded-[14px] bg-gradient-to-r from-[#1a7560] to-[#0b5748] border border-[#075342] text-white font-semibold text-[17px] leading-[24px] flex items-center justify-center shadow-sm hover:opacity-95 active:scale-[0.99] transition-all cursor-pointer"
                            >
                                Daftar
                            </button>
                        </div>
                    </form>

                    {{-- Divider --}}
                    <div class="mt-[18px] flex items-center gap-[14px]">
                        <div class="flex-1 h-[1.5px] bg-[#d9dcd9]"></div>
                        <span class="text-[13px] leading-[20px] text-[#515552] whitespace-nowrap">atau daftar dengan</span>
                        <div class="flex-1 h-[1.5px] bg-[#d9dcd9]"></div>
                    </div>

                    {{-- Google Register --}}
                    <a
                        href="{{ route('auth.google') }}"
                        class="mt-[14px] w-full h-[48px] bg-white border-[1.5px] border-[#d9dcd9] rounded-[14px] flex items-center justify-center gap-[14px] hover:bg-slate-50 transition-colors"
                    >
                        <div class="relative w-[22px] h-[22px] overflow-hidden shrink-0">
                            <img src="{{ asset('assets/figma/auth/453b1.webp') }}" alt="Google" class="absolute h-[3303.23%] left-[-935.48%] max-w-none top-[-2529.03%] w-[4954.84%]">
                        </div>
                        <span class="font-medium text-[15px] leading-[22px] text-[#111513]">Daftar dengan Google</span>
                    </a>
                </div>

                {{-- Bottom Link --}}
                <div class="relative z-10 pt-[22px] text-center text-[14px] leading-[21px]">
                    <span class="text-[#303733]">Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="font-semibold text-[#075541] hover:underline ml-1">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility(id) {
            const input = document.getElementById(id);
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
            }
        }
    </script>
</body>
</html>
