<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Lupa Password - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen flex items-center justify-center p-4 font-['Inter',sans-serif] text-[#073f36] antialiased">
    <div class="w-full max-w-[440px] bg-white border border-[#dce4db] rounded-[24px] shadow-[0px_8px_24px_0px_rgba(7,63,54,0.08)] p-6 sm:p-8 space-y-6">
        <div class="text-center space-y-2">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center px-3.5 py-1.5 rounded-[12px] bg-[#003f36]">
                <img src="{{ asset('assets/figma/jebreet-logo-white.svg') }}" alt="JEBREET" class="h-[34px] w-auto object-contain">
            </a>
            <h1 class="pt-2 font-['Poppins',sans-serif] font-bold text-[22px] text-[#073f36]">
                Lupa Password
            </h1>
            <p class="text-[13px] text-[#586a60]">
                Masukkan email akunmu untuk menerima kode verifikasi reset password.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-[12px] bg-[#e8ede2] border border-[#c1dcc9] px-4 py-3 text-[13px] text-[#073f36] font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-[12px] bg-red-50 border border-red-200 px-4 py-3 text-[13px] text-red-700 font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label for="forgot-email" class="block font-semibold text-[13px] text-[#073f36] mb-1.5">Email</label>
                <input
                    id="forgot-email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                    autofocus
                    autocomplete="email"
                    class="w-full h-[46px] px-4 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] placeholder:text-[#586a60] focus:outline-none"
                >
            </div>

            <button
                type="submit"
                class="w-full h-[46px] rounded-[12px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white font-['Poppins',sans-serif] font-semibold text-[14px] cursor-pointer"
            >
                Kirim Kode OTP
            </button>
        </form>

        <div class="pt-2 border-t border-[#dce4db] text-center">
            <a href="{{ route('login') }}" class="text-[13px] font-semibold text-[#177b6d] hover:underline">
                &larr; Kembali ke halaman masuk
            </a>
        </div>
    </div>
</body>
</html>
