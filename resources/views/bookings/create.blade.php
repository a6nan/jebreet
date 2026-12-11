<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Booking {{ $venue->name }} - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36] overflow-x-hidden flex flex-col">

    {{-- 1. NAVBAR (#003f36) --}}
    @include('partials.public-navbar', ['active' => 'explore'])

    {{-- MAIN CONTENT --}}
    <main class="flex-1 max-w-[1200px] mx-auto w-full px-[16px] sm:px-[24px] md:px-[32px] xl:px-0 pt-[22px] md:pt-[32px] pb-[48px] md:pb-[64px]">

        <div class="mb-[16px]">
            <a href="{{ route('venues.show', $venue) }}" class="inline-flex items-center gap-[6px] text-[13px] font-semibold text-[#177b6d] hover:underline">
                &larr; Kembali ke Detail Venue
            </a>
        </div>

        {{-- 2. HEADER --}}
        <section class="bg-[#073f36] rounded-[22px] p-[22px] md:p-[30px] text-[#f7f6f0] shadow-[0px_8px_24px_0px_rgba(7,63,54,0.14)]">
            <span class="inline-flex items-center px-[10px] py-[3px] rounded-full bg-[#dbe6b7] text-[#073f36] font-['Poppins',sans-serif] font-bold text-[11px]">
                CEK KETERSEDIAAN &amp; CHECKOUT
            </span>
            <h1 class="mt-[8px] font-['Poppins',sans-serif] font-bold text-[22px] md:text-[30px] leading-[1.2] text-white">
                Reservasi: {{ $venue->name }}
            </h1>
            <p class="mt-[4px] text-[13px] md:text-[14px] text-[#cbdbcb]">
                Pilih tanggal, lapangan, slot jam yang tersedia, add-ons, dan metode pembayaran.
            </p>
        </section>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mt-[18px] rounded-[14px] border border-[#e3b5b5] bg-[#fdf2f2] px-[16px] py-[12px] text-[13px] text-[#9b2c2c]">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 3. PILIH TANGGAL & LAPANGAN --}}
        <section class="mt-[22px] bg-white border border-[#dce4db] rounded-[20px] p-[18px] md:p-[24px]">
            <form method="GET" action="{{ route('bookings.create', $venue) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-[14px] items-end">
                <div class="sm:col-span-4">
                    <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Tanggal Main</label>
                    <input
                        type="date"
                        name="date"
                        value="{{ $selectedDate }}"
                        min="{{ now()->toDateString() }}"
                        class="w-full h-[46px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                    >
                </div>

                <div class="sm:col-span-6">
                    <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Pilih Lapangan</label>
                    <select
                        name="court_id"
                        class="w-full h-[46px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none cursor-pointer"
                    >
                        @foreach($venue->courts as $c)
                            <option value="{{ $c->id }}" @selected($selectedCourt?->id === $c->id)>
                                {{ $c->name }} (Rp {{ number_format($c->priceForDate($selectedDate)) }}/jam)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <button
                        type="submit"
                        class="w-full h-[46px] rounded-[12px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white font-['Poppins',sans-serif] font-semibold text-[13px] cursor-pointer"
                    >
                        Muat Slot
                    </button>
                </div>
            </form>
        </section>

        {{-- 4. FORM CHECKOUT --}}
        @if($selectedCourt)
            <form method="POST" action="{{ route('bookings.store', $venue) }}" class="mt-[22px] space-y-[20px]">
                @csrf
                <input type="hidden" name="court_id" value="{{ $selectedCourt->id }}">
                <input type="hidden" name="booking_date" value="{{ $selectedDate }}">

                @if($activeOtherOrder)
                    <div class="rounded-[16px] border border-[#f2dca8] bg-[#fef6e6] p-[16px] text-[13px] text-[#7a4f00]">
                        <p>
                            <strong>Perhatian:</strong> Kamu masih memiliki pesanan aktif yang belum dibayar di
                            <strong>{{ $activeOtherOrder->court->venue->name }}</strong> ({{ $activeOtherOrder->booking_code }}).
                        </p>
                        <label class="mt-[8px] inline-flex items-center gap-[8px] font-semibold cursor-pointer">
                            <input type="checkbox" name="confirm_switch_venue" value="1" required class="rounded border-[#7a4f00]">
                            <span>Ya, Ganti Venue (batalkan order sebelumnya)</span>
                        </label>
                    </div>
                @endif

                {{-- 1. Pilih Slot Waktu --}}
                <section class="bg-white border border-[#dce4db] rounded-[20px] p-[18px] md:p-[24px]">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-[14px] border-b border-[#dce4db]">
                        <div>
                            <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36]">
                                1. Pilih Slot Waktu ({{ $selectedDate }})
                            </h2>
                            <p class="text-[12px] text-[#586a60]">Klik satu atau beberapa jam yang masih tersedia.</p>
                        </div>
                        <div class="flex items-center gap-[12px] text-[11px] font-medium text-[#586a60]">
                            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#e8ede2] border border-[#dce4db]"></span> Tersedia</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#073f36]"></span> Dipilih</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-[#f1f3f0] border border-[#dce4db]"></span> Terisi</span>
                        </div>
                    </div>

                    <div class="mt-[16px] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[10px]">
                        @foreach($slots as $s)
                            <label class="relative block {{ $s['available'] ? 'cursor-pointer' : 'cursor-not-allowed opacity-60' }}">
                                <input
                                    type="checkbox"
                                    name="hours[]"
                                    value="{{ $s['hour'] }}"
                                    @disabled(!$s['available'])
                                    class="peer sr-only"
                                >
                                <div class="rounded-[14px] border border-[#dce4db] bg-[#faf9f4] p-[12px] transition-all peer-checked:bg-[#073f36] peer-checked:border-[#073f36] peer-checked:text-white {{ $s['available'] ? 'hover:border-[#073f36]' : 'bg-[#f1f3f0]' }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-['Poppins',sans-serif] font-bold text-[14px]">{{ $s['label'] }}</span>
                                        @if(! $s['available'])
                                            <span class="text-[10px] font-semibold px-[8px] py-[2px] rounded-full bg-[#e5e7eb] text-[#4b5563]">Terisi</span>
                                        @elseif(! empty($s['price_label']))
                                            <span class="text-[10px] font-semibold px-[8px] py-[2px] rounded-full bg-[#dbe6b7] text-[#073f36]">{{ $s['price_label'] }}</span>
                                        @endif
                                    </div>
                                    <p class="mt-[4px] text-[12px] opacity-85">
                                        Rp {{ number_format($s['price']) }}
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </section>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-[20px]">
                    {{-- 2. Data Pemesan & 3. Add-ons --}}
                    <div class="lg:col-span-6 space-y-[20px]">
                        <section class="bg-white border border-[#dce4db] rounded-[20px] p-[18px] md:p-[24px]">
                            <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36] pb-[12px] border-b border-[#dce4db]">
                                2. Data Pemesan
                            </h2>
                            <div class="mt-[14px] space-y-[10px] text-[13px]">
                                <label class="flex items-center gap-[8px] cursor-pointer font-medium">
                                    <input type="radio" name="customer_mode" value="account" checked class="accent-[#073f36]">
                                    <span>Sesuai data akun ({{ auth()->user()->name }})</span>
                                </label>
                                <label class="flex items-center gap-[8px] cursor-pointer font-medium">
                                    <input type="radio" name="customer_mode" value="custom" class="accent-[#073f36]">
                                    <span>Isi data berbeda (baru):</span>
                                </label>

                                <div class="pt-[6px] space-y-[10px]">
                                    <input
                                        type="text"
                                        name="customer_name"
                                        placeholder="Nama pemesan"
                                        class="w-full h-[44px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[13px] focus:outline-none"
                                    >
                                    <input
                                        type="text"
                                        name="customer_phone"
                                        placeholder="No. HP / WA"
                                        class="w-full h-[44px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[13px] focus:outline-none"
                                    >
                                    <input
                                        type="email"
                                        name="customer_email"
                                        placeholder="Email"
                                        class="w-full h-[44px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[13px] focus:outline-none"
                                    >
                                </div>
                            </div>
                        </section>

                        <section class="bg-white border border-[#dce4db] rounded-[20px] p-[18px] md:p-[24px]">
                            <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36] pb-[12px] border-b border-[#dce4db]">
                                3. Add-ons Tambahan (Opsional)
                            </h2>
                            <div class="mt-[14px] space-y-[10px]">
                                @foreach($addonsCatalog as $code => $addon)
                                    <label class="flex items-center justify-between gap-3 rounded-[12px] border border-[#dce4db] bg-[#faf9f4] px-[14px] py-[10px] cursor-pointer hover:border-[#073f36] transition-colors">
                                        <span class="inline-flex items-center gap-[10px] text-[13px] font-medium text-[#073f36]">
                                            <input type="checkbox" name="addons[]" value="{{ $code }}" @checked(in_array($code, old('addons', []))) class="accent-[#073f36]">
                                            <span>{{ $addon['label'] }}</span>
                                        </span>
                                        <span class="text-[12px] font-semibold text-[#177b6d]">+Rp {{ number_format($addon['price']) }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </section>
                    </div>

                    {{-- 4. Voucher, Jebreet Points, & Pembayaran --}}
                    <div class="lg:col-span-6">
                        <section class="bg-white border border-[#dce4db] rounded-[20px] p-[18px] md:p-[24px] space-y-[16px]">
                            <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36] pb-[12px] border-b border-[#dce4db]">
                                4. Voucher, Jebreet Points, &amp; Pembayaran
                            </h2>

                            <div class="rounded-[14px] bg-[#e8ede2] border border-[#dce4db] p-[14px] text-[13px]">
                                <p class="text-[#073f36]">
                                    <strong>Badge Anda:</strong> {{ auth()->user()->badge }}
                                    <span class="mx-1.5">|</span>
                                    <strong>Saldo Jebreet Points:</strong> {{ number_format(auth()->user()->points ?? 0) }} poin
                                </p>
                                <p class="mt-0.5 text-[11px] text-[#4b7062]">
                                    1 poin = Rp 100, maks potongan 50% dari subtotal setelah voucher.
                                </p>
                                @if((auth()->user()->points ?? 0) > 0)
                                    <label class="mt-[10px] inline-flex items-center gap-[8px] font-semibold text-[#073f36] cursor-pointer">
                                        <input type="checkbox" name="use_points" value="1" @checked(old('use_points')) class="accent-[#073f36]">
                                        <span>Tukarkan Jebreet Points saya untuk potongan harga</span>
                                    </label>
                                @else
                                    <p class="mt-[6px] text-[12px] text-[#4b7062]">
                                        Kumpulkan poin dengan menyelesaikan transaksi (1 poin per Rp 10.000).
                                    </p>
                                @endif
                            </div>

                            <div>
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">
                                    Kode Voucher (Opsional: coba <code class="px-1.5 py-0.5 rounded bg-[#f7f6f0] border border-[#dce4db]">JEBREET10</code> atau <code class="px-1.5 py-0.5 rounded bg-[#f7f6f0] border border-[#dce4db]">MABAR20K</code>)
                                </label>
                                <input
                                    type="text"
                                    name="voucher_code"
                                    value="{{ old('voucher_code') }}"
                                    placeholder="Masukkan kode voucher"
                                    class="w-full h-[46px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] focus:outline-none"
                                >
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-[12px]">
                                <div>
                                    <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Skema Pembayaran</label>
                                    <select name="payment_type" class="w-full h-[46px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] focus:outline-none cursor-pointer">
                                        <option value="full">Bayar Penuh (100%)</option>
                                        <option value="dp">Down Payment / DP (50%)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Metode Pembayaran</label>
                                    <select name="payment_method" class="w-full h-[46px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] focus:outline-none cursor-pointer">
                                        <option value="QRIS">QRIS</option>
                                        <option value="BCA_VA">Transfer Virtual Account BCA</option>
                                        <option value="MANDIRI_VA">Transfer Virtual Account Mandiri</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Catatan (Opsional)</label>
                                <input
                                    type="text"
                                    name="notes"
                                    placeholder="Catatan tambahan untuk pengelola venue"
                                    class="w-full h-[46px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] focus:outline-none"
                                >
                            </div>

                            <button
                                type="submit"
                                class="w-full h-[48px] rounded-[12px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white font-['Poppins',sans-serif] font-semibold text-[14px] cursor-pointer"
                            >
                                Lanjut ke Checkout
                            </button>
                        </section>
                    </div>
                </div>
            </form>
        @endif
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
