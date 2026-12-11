<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Profil Akun - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36] overflow-x-hidden flex flex-col">

    {{-- 1. NAVBAR (#003f36) --}}
    @include('partials.public-navbar', ['active' => 'profile'])

    {{-- MAIN CONTENT --}}
    <main class="flex-1 max-w-[1200px] mx-auto w-full px-[16px] sm:px-[24px] md:px-[32px] xl:px-0 pt-[24px] md:pt-[34px] pb-[48px] md:pb-[64px]">

        {{-- 2. PROFILE HEADER CARD --}}
        <section class="relative overflow-hidden bg-[#073f36] rounded-[22px] p-[22px] md:p-[32px] text-[#f7f6f0] shadow-[0px_8px_24px_0px_rgba(7,63,54,0.14)]">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-[20px]">
                <div class="flex items-center gap-[16px] md:gap-[20px]">
                    <div class="w-[62px] h-[62px] md:w-[76px] md:h-[76px] rounded-full bg-[#e8ede2] text-[#073f36] flex items-center justify-center font-['Poppins',sans-serif] font-bold text-[24px] md:text-[30px] shrink-0 shadow-sm">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-[8px]">
                            <span class="inline-flex items-center px-[10px] py-[3px] rounded-full bg-[#dbe6b7] text-[#073f36] font-['Poppins',sans-serif] font-bold text-[11px]">
                                {{ $user->badge }}
                            </span>
                            @if($user->role === 'admin')
                                <span class="inline-flex items-center px-[10px] py-[3px] rounded-full bg-white/15 text-white font-semibold text-[11px]">
                                    Admin
                                </span>
                            @endif
                        </div>
                        <h1 class="mt-[6px] font-['Poppins',sans-serif] font-bold text-[22px] md:text-[28px] leading-[1.2] text-white truncate">
                            {{ $user->name }}
                        </h1>
                        <p class="mt-[2px] text-[13px] md:text-[14px] text-[#cbdbcb] truncate">
                            {{ $user->email }}
                            @if($user->phone)
                                <span class="mx-1.5 opacity-60">•</span> {{ $user->phone }}
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Quick Action Buttons: My Booking & Logout --}}
                <div class="flex flex-wrap items-center gap-[10px] shrink-0">
                    <a
                        href="{{ route('bookings.index') }}"
                        class="inline-flex items-center justify-center gap-[8px] h-[44px] px-[20px] rounded-[12px] bg-[#dbe6b7] hover:bg-[#cddba1] text-[#073f36] font-['Poppins',sans-serif] font-semibold text-[13px] md:text-[14px] transition-colors"
                    >
                        <svg class="w-[16px] h-[16px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        My Booking
                    </a>

                    @if($user->role === 'admin')
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center justify-center h-[44px] px-[18px] rounded-[12px] border border-white/40 hover:bg-white/10 text-white font-['Poppins',sans-serif] font-semibold text-[13px] md:text-[14px] transition-colors"
                        >
                            Panel Admin
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-[8px] h-[44px] px-[20px] rounded-[12px] bg-white/10 hover:bg-[#c84343] border border-white/25 hover:border-[#c84343] text-white font-['Poppins',sans-serif] font-semibold text-[13px] md:text-[14px] transition-colors cursor-pointer"
                        >
                            <svg class="w-[16px] h-[16px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </section>

        {{-- Flash Status / Validation Errors --}}
        @if(session('status'))
            <div class="mt-[20px] rounded-[14px] border border-[#b9d2b5] bg-[#eef5ec] px-[16px] py-[12px] text-[13px] font-medium text-[#073f36]">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mt-[20px] rounded-[14px] border border-[#e3b5b5] bg-[#fdf2f2] px-[16px] py-[12px] text-[13px] text-[#9b2c2c]">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 3. RINGKASAN AKTIVITAS --}}
        <section class="mt-[22px] grid grid-cols-1 sm:grid-cols-3 gap-[14px] md:gap-[20px]">
            <div class="bg-white border border-[#dce4db] rounded-[18px] p-[18px] md:p-[22px]">
                <p class="text-[12px] font-medium text-[#586a60]">Total Booking</p>
                <p class="mt-[4px] font-['Poppins',sans-serif] font-bold text-[26px] text-[#073f36]">{{ $totalBookings }}</p>
                <p class="mt-[2px] text-[12px] text-[#4b7062]">Riwayat reservasi lapanganmu</p>
            </div>
            <div class="bg-white border border-[#dce4db] rounded-[18px] p-[18px] md:p-[22px]">
                <p class="text-[12px] font-medium text-[#586a60]">Main Selesai</p>
                <p class="mt-[4px] font-['Poppins',sans-serif] font-bold text-[26px] text-[#073f36]">{{ $completedBookings }}</p>
                <p class="mt-[2px] text-[12px] text-[#4b7062]">Sesi olahraga yang sudah tuntas</p>
            </div>
            <div class="bg-[#e8ede2] border border-[#dce4db] rounded-[18px] p-[18px] md:p-[22px]">
                <p class="text-[12px] font-medium text-[#4b7062]">Jebreet Points</p>
                <p class="mt-[4px] font-['Poppins',sans-serif] font-bold text-[26px] text-[#073f36]">{{ number_format($user->points ?? 0, 0, ',', '.') }}</p>
                <p class="mt-[2px] text-[12px] text-[#4b7062]">Tukar poin saat booking lapangan</p>
            </div>
        </section>

        {{-- 4. PENGATURAN PROFIL --}}
        <section class="mt-[24px]">
            {{-- Form Edit Profil --}}
            <div class="bg-white border border-[#dce4db] rounded-[20px] p-[20px] md:p-[26px]">
                <div class="pb-[14px] border-b border-[#dce4db]">
                    <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] text-[#073f36]">
                        Informasi Akun
                    </h2>
                    <p class="text-[12px] md:text-[13px] text-[#586a60] mt-0.5">
                        Perbarui data diri atau ganti password akunmu.
                    </p>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="mt-[18px] space-y-[16px]">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-[14px]">
                        <div>
                            <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Nama Lengkap</label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                required
                                class="w-full h-[46px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                            >
                        </div>

                        <div>
                            <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">No. HP / WhatsApp</label>
                            <input
                                type="text"
                                name="phone"
                                value="{{ old('phone', $user->phone) }}"
                                placeholder="0812xxxxxxxx"
                                class="w-full h-[46px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] placeholder:text-[#586a60] focus:outline-none"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Email</label>
                        <input
                            type="email"
                            value="{{ $user->email }}"
                            readonly
                            class="w-full h-[46px] px-[14px] bg-[#f7f6f0] border border-[#dce4db] rounded-[12px] text-[14px] text-[#586a60] cursor-not-allowed focus:outline-none"
                        >
                    </div>

                    <div class="pt-[12px] border-t border-[#dce4db]">
                        <p class="font-['Poppins',sans-serif] font-semibold text-[14px] text-[#073f36]">
                            Ubah Password (Opsional)
                        </p>
                        <p class="text-[12px] text-[#586a60] mb-[12px]">
                            Kosongkan jika tidak ingin mengganti password.
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-[12px]">
                            <div>
                                <label class="block font-semibold text-[12px] text-[#073f36] mb-[6px]">Password Saat Ini</label>
                                <input
                                    type="password"
                                    name="current_password"
                                    class="w-full h-[44px] px-[12px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[13px] text-[#073f36] focus:outline-none"
                                >
                            </div>
                            <div>
                                <label class="block font-semibold text-[12px] text-[#073f36] mb-[6px]">Password Baru</label>
                                <input
                                    type="password"
                                    name="new_password"
                                    class="w-full h-[44px] px-[12px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[13px] text-[#073f36] focus:outline-none"
                                >
                            </div>
                            <div>
                                <label class="block font-semibold text-[12px] text-[#073f36] mb-[6px]">Konfirmasi Password</label>
                                <input
                                    type="password"
                                    name="new_password_confirmation"
                                    class="w-full h-[44px] px-[12px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[13px] text-[#073f36] focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="pt-[6px] flex justify-end">
                        <button
                            type="submit"
                            class="h-[46px] px-[24px] bg-[#073f36] hover:bg-[#052e27] transition-colors rounded-[12px] font-['Poppins',sans-serif] font-semibold text-[14px] text-white cursor-pointer"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    {{-- 5. FOOTER (#104f43) --}}
    @include('partials.public-footer')

</body>
</html>
