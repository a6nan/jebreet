<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Reset Password - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen flex items-center justify-center p-4 font-['Inter',sans-serif] text-[#073f36] antialiased">
    <div class="w-full max-w-[440px] bg-white border border-[#dce4db] rounded-[24px] shadow-[0px_8px_24px_0px_rgba(7,63,54,0.08)] p-6 sm:p-8 space-y-5">
        <div class="text-center space-y-2">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-[12px] bg-[#003f36]">
                <img src="{{ asset('assets/figma/jebreet-logo-white.svg') }}" alt="JEBREET" class="h-[34px] w-auto object-contain">
            </a>
            <h1 class="pt-2 font-['Poppins',sans-serif] font-bold text-[22px] text-[#073f36]">
                Buat Password Baru
            </h1>
            <p class="text-[13px] text-[#586a60]">
                Kode OTP sudah dikirim ke <strong class="text-[#073f36]">{{ $email }}</strong>.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-[12px] bg-[#e8ede2] border border-[#c1dcc9] px-4 py-3 text-[13px] text-[#073f36] font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-[12px] bg-red-50 border border-red-200 px-4 py-3 text-[13px] text-red-700 font-medium">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <div>
                <label for="reset-otp" class="block font-semibold text-[13px] text-[#073f36] mb-1.5">Kode OTP (6 digit)</label>
                <input
                    id="reset-otp"
                    type="text"
                    name="otp_code"
                    maxlength="6"
                    inputmode="numeric"
                    placeholder="123456"
                    required
                    autofocus
                    class="w-full h-[46px] px-4 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[15px] tracking-[0.2em] text-[#073f36] focus:outline-none"
                >
            </div>

            <div>
                <label for="reset-password" class="block font-semibold text-[13px] text-[#073f36] mb-1.5">Password Baru</label>
                <input
                    id="reset-password"
                    type="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                    autocomplete="new-password"
                    class="w-full h-[46px] px-4 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                >
            </div>

            <div>
                <label for="reset-password-confirm" class="block font-semibold text-[13px] text-[#073f36] mb-1.5">Konfirmasi Password Baru</label>
                <input
                    id="reset-password-confirm"
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi password baru"
                    required
                    autocomplete="new-password"
                    class="w-full h-[46px] px-4 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full h-[46px] rounded-[12px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white font-['Poppins',sans-serif] font-semibold text-[14px] cursor-pointer"
            >
                Simpan Password Baru
            </button>
        </form>

        <form method="POST" action="{{ route('password.resend') }}" class="text-center">
            @csrf
            <button type="submit" class="text-[13px] font-semibold text-[#177b6d] hover:underline cursor-pointer">
                Belum terima kode? Kirim ulang OTP
            </button>
        </form>

        <div class="pt-2 border-t border-[#dce4db] text-center">
            <a href="{{ route('login') }}" class="text-[13px] font-semibold text-[#586a60] hover:text-[#073f36]">
                &larr; Kembali ke halaman masuk
            </a>
        </div>
    </div>
</body>
</html>
