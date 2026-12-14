<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Detail Booking {{ $booking->booking_code }} - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36] overflow-x-hidden flex flex-col">

    {{-- 1. NAVBAR (#003f36) --}}
    @include('partials.public-navbar', ['active' => 'bookings'])

    {{-- MAIN CONTENT --}}
    <main class="flex-1 max-w-[1200px] mx-auto w-full px-[16px] sm:px-[24px] md:px-[32px] xl:px-0 pt-[24px] md:pt-[34px] pb-[48px] md:pb-[64px]">

        {{-- Back & Breadcrumb --}}
        <div class="mb-[16px]">
            <a href="{{ route('bookings.index') }}" class="inline-flex items-center gap-[6px] text-[13px] font-semibold text-[#177b6d] hover:underline">
                &larr; Kembali ke Booking Saya
            </a>
        </div>

        {{-- Flash Status / Validation Errors --}}
        @if(session('status'))
            <div class="mb-[18px] rounded-[14px] border border-[#b9d2b5] bg-[#eef5ec] px-[16px] py-[12px] text-[13px] font-medium text-[#073f36]">
                {{ session('status') }}
            </div>
        @endif
        @if(session('mail_warning'))
            <div class="mb-[18px] rounded-[14px] border border-[#f2dca8] bg-[#fef6e6] px-[16px] py-[12px] text-[13px] font-medium text-[#9b6500]">
                {{ session('mail_warning') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-[18px] rounded-[14px] border border-[#e3b5b5] bg-[#fdf2f2] px-[16px] py-[12px] text-[13px] text-[#9b2c2c]">
                {{ $errors->first() }}
            </div>
        @endif

        @php
            $bookingStatusLabel = match($booking->booking_status) {
                'confirmed' => 'Terkonfirmasi',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
                default => 'Menunggu',
            };
            $paymentStatusLabel = match($booking->payment_status) {
                'paid' => 'Lunas',
                'dp_paid' => 'DP Lunas',
                'expired' => 'Kedaluwarsa',
                'failed' => 'Gagal',
                default => 'Belum Dibayar',
            };
            $paymentTypeLabel = $booking->payment_type === 'dp' ? 'DP 50%' : 'Lunas';
            $paymentMethodLabel = match($booking->payment_method) {
                'QRIS' => 'QRIS',
                'BCA_VA' => 'Virtual Account BCA',
                'MANDIRI_VA' => 'Virtual Account Mandiri',
                'BRI_VA' => 'Virtual Account BRI',
                'BNI_VA' => 'Virtual Account BNI',
                default => $booking->payment_method ?? '-',
            };
        @endphp

        {{-- 2. E-TICKET HEADER CARD --}}
        <section class="bg-[#073f36] rounded-[22px] p-[20px] sm:p-[24px] md:p-[30px] text-[#f7f6f0] shadow-[0px_8px_24px_0px_rgba(7,63,54,0.14)]">
            {{-- Top Row: Kode E-Ticket & Status --}}
            <div class="flex flex-wrap items-center justify-between gap-[10px]">
                <div class="inline-flex items-center gap-[8px]">
                    <span class="px-[10px] py-[3px] rounded-full bg-[#dbe6b7] text-[#073f36] font-['Poppins',sans-serif] font-bold text-[11px] tracking-wide">
                        E-TICKET
                    </span>
                    <span class="font-['Poppins',sans-serif] font-bold text-[13px] md:text-[14px] text-white tracking-wide whitespace-nowrap">
                        {{ $booking->booking_code }}
                    </span>
                </div>

                <div class="flex items-center gap-[6px]">
                    <span class="px-[10px] py-[3px] rounded-full bg-white/15 text-white font-semibold text-[11px]">
                        {{ $bookingStatusLabel }}
                    </span>
                    <span class="px-[10px] py-[3px] rounded-full bg-white/15 text-[#dbe6b7] font-semibold text-[11px]">
                        {{ $paymentStatusLabel }}
                    </span>
                </div>
            </div>

            {{-- Venue & Court Title --}}
            <div class="mt-[14px]">
                <h1 class="font-['Poppins',sans-serif] font-bold text-[22px] sm:text-[26px] md:text-[30px] leading-[1.2] text-white">
                    {{ $booking->court->venue->name }}
                </h1>
                <p class="mt-[4px] text-[13px] md:text-[15px] text-[#cbdbcb]">
                    {{ $booking->court->name }}
                </p>
            </div>

            {{-- Scannable 4-Point Key Info Grid --}}
            <div class="mt-[18px] grid grid-cols-2 lg:grid-cols-4 gap-[10px] md:gap-[12px]">
                <div class="rounded-[14px] bg-white/10 border border-white/10 px-[14px] py-[11px]">
                    <p class="text-[11px] text-[#cbdbcb]">Tanggal Main</p>
                    <p class="mt-[2px] font-['Poppins',sans-serif] font-semibold text-[14px] md:text-[15px] text-white">
                        {{ $booking->booking_date->format('d M Y') }}
                    </p>
                </div>

                <div class="rounded-[14px] bg-white/10 border border-white/10 px-[14px] py-[11px]">
                    <p class="text-[11px] text-[#cbdbcb]">Jam &amp; Durasi</p>
                    <p class="mt-[2px] font-['Poppins',sans-serif] font-semibold text-[14px] md:text-[15px] text-white">
                        {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}
                        <span class="text-[12px] font-normal text-[#dbe6b7]">({{ $booking->duration_hours }}j)</span>
                    </p>
                </div>

                <div class="rounded-[14px] bg-white/10 border border-white/10 px-[14px] py-[11px]">
                    <p class="text-[11px] text-[#cbdbcb]">Total ({{ $paymentTypeLabel }})</p>
                    <p class="mt-[2px] font-['Poppins',sans-serif] font-bold text-[14px] md:text-[15px] text-[#dbe6b7]">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-[14px] bg-white/10 border border-white/10 px-[14px] py-[11px]">
                    <p class="text-[11px] text-[#cbdbcb]">Pemesan</p>
                    <p class="mt-[2px] font-['Poppins',sans-serif] font-semibold text-[14px] md:text-[15px] text-white truncate">
                        {{ $booking->customer_name }}
                    </p>
                    <p class="text-[11px] text-[#cbdbcb]">{{ $booking->customer_phone }}</p>
                    @if($booking->customer_email)
                        <p class="text-[11px] text-[#cbdbcb] truncate">{{ $booking->customer_email }}</p>
                    @endif
                </div>
            </div>

            {{-- Location Footer --}}
            <div class="mt-[14px] pt-[12px] border-t border-white/15 flex flex-wrap items-center justify-between gap-[8px] text-[12px] md:text-[13px] text-[#cbdbcb]">
                <span>{{ $booking->court->venue->address }}, {{ $booking->court->venue->city }}</span>
                @if($booking->court->venue->maps_url)
                    <a href="{{ $booking->court->venue->maps_url }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#dbe6b7] hover:underline whitespace-nowrap">
                        Buka Peta &rarr;
                    </a>
                @endif
            </div>
        </section>

        @php
            $isPelunasanMode = $booking->payment_status === 'dp_paid' && $booking->booking_status !== 'cancelled' && $booking->remaining_amount > 0;
            $hasPelunasanToken = $booking->snap_token && str_ends_with((string) $booking->midtrans_order_id, '-PELUNASAN');
            $showPaymentSection = ($booking->payment_status === 'unpaid' && $booking->booking_status !== 'cancelled') || $isPelunasanMode;
            $showManageSection = in_array($booking->booking_status, ['pending', 'confirmed']);
            $canRequestRefund = in_array($booking->payment_status, ['paid', 'dp_paid'], true)
                && (float) $booking->paid_amount > 0
                && $booking->booking_status !== 'completed'
                && $booking->court->venue->allow_cancellation
                && ! in_array($booking->refund_status, ['requested', 'completed'], true);
            $showNonRefundableNotice = in_array($booking->payment_status, ['paid', 'dp_paid'], true)
                && ! $booking->court->venue->allow_cancellation
                && $showManageSection;
            $showUnpaidCancel = $showManageSection && ! in_array($booking->payment_status, ['paid', 'dp_paid'], true);
        @endphp

        {{-- 3. DETAIL & AKSI GRID --}}
        <div class="mt-[24px] grid grid-cols-1 lg:grid-cols-12 gap-[20px] md:gap-[24px]">
            {{-- Left Column: Rincian, Pembayaran, & Ulasan --}}
            <div class="lg:col-span-7 space-y-[20px]">
                {{-- Rincian Tagihan, Add-ons & Poin --}}
                <section class="bg-white border border-[#dce4db] rounded-[20px] p-[20px] md:p-[24px]">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-[12px] border-b border-[#dce4db]">
                        <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36]">
                            Rincian Booking &amp; Pembayaran
                        </h2>
                        <div class="flex flex-wrap items-center gap-2">
                            <a
                                href="{{ route('bookings.receipt', $booking) }}"
                                class="inline-flex items-center px-[12px] py-[6px] rounded-[10px] bg-[#e8ede2] hover:bg-[#dbe5d2] text-[#073f36] font-semibold text-[12px] transition-colors"
                            >
                                {{ in_array($booking->payment_status, ['paid', 'dp_paid'], true) ? 'Lihat & Cetak E-Receipt' : 'Lihat & Cetak Invoice' }}
                            </a>
                            @if($booking->customer_email)
                                <form method="POST" action="{{ route('bookings.resend-email', $booking) }}" class="inline">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="inline-flex items-center px-[12px] py-[6px] rounded-[10px] border border-[#dce4db] bg-white hover:bg-[#faf9f4] text-[#073f36] font-semibold text-[12px] transition-colors cursor-pointer"
                                    >
                                        Kirim Ulang Email
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="mt-[14px] space-y-[10px] text-[13px] md:text-[14px]">
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-[#586a60]">Venue &amp; Lapangan</span>
                            <span class="font-semibold text-[#073f36] text-right">{{ $booking->court->venue->name }} - {{ $booking->court->name }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-[#586a60]">Total Tagihan</span>
                            <span class="font-semibold text-[#073f36]">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-[#586a60]">Sudah Dibayar ({{ $paymentTypeLabel }})</span>
                            <span class="font-semibold text-[#177b6d]">Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}</span>
                        </div>

                        @if($booking->payment_status === 'dp_paid' && $booking->remaining_amount > 0)
                            <div class="flex items-center justify-between gap-4 rounded-[12px] bg-[#fef6e6] border border-[#f2dca8] px-[12px] py-[8px]">
                                <span class="font-semibold text-[#9b6500]">Sisa Tagihan (DP 50%)</span>
                                <span class="font-bold text-[#9b6500]">Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        @if(! empty($booking->addons))
                            <div class="pt-[10px] border-t border-[#dce4db]">
                                <p class="font-semibold text-[#073f36] mb-[6px]">Add-ons</p>
                                <div class="flex flex-wrap gap-[6px]">
                                    @foreach($booking->addons as $addon)
                                        <span class="px-[10px] py-[4px] rounded-[8px] bg-[#f7f6f0] border border-[#dce4db] text-[12px] text-[#073f36]">
                                            {{ $addon['name'] ?? $addon['code'] }} (Rp {{ number_format($addon['price'] ?? 0, 0, ',', '.') }})
                                        </span>
                                    @endforeach
                                </div>
                                <p class="mt-[6px] text-[12px] text-[#586a60]">
                                    Total Add-ons: <strong>Rp {{ number_format($booking->addons_total ?? 0, 0, ',', '.') }}</strong>
                                </p>
                            </div>
                        @endif

                        @if(($booking->points_used ?? 0) > 0 || ($booking->points_earned ?? 0) > 0)
                            <div class="pt-[10px] border-t border-[#dce4db] text-[13px] text-[#4b7062]">
                                <strong>Jebreet Points:</strong>
                                Ditukar {{ number_format($booking->points_used ?? 0, 0, ',', '.') }} poin (-Rp {{ number_format($booking->points_discount ?? 0, 0, ',', '.') }}) |
                                Poin Didapat{{ $booking->payment_status === 'paid' ? '' : ' (saat lunas)' }}: <strong>+{{ number_format($booking->points_earned ?? 0, 0, ',', '.') }} poin</strong>
                            </div>
                        @endif
                    </div>
                </section>

                {{-- Status Refund --}}
                @if($booking->refund_status)
                    @php
                        $refundBadge = match($booking->refund_status) {
                            'completed' => 'bg-[#e8ede2] text-[#073f36]',
                            'rejected' => 'bg-[#fdf2f2] text-[#9b2c2c]',
                            default => 'bg-[#fef6e6] text-[#9b6500]',
                        };
                        $refundLabel = match($booking->refund_status) {
                            'completed' => 'Refund Selesai',
                            'rejected' => 'Refund Ditolak',
                            default => 'Menunggu Proses Admin',
                        };
                    @endphp
                    <section class="bg-white border border-[#dce4db] rounded-[20px] p-[20px] md:p-[24px]">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-[12px] border-b border-[#dce4db]">
                            <h3 class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36]">
                                Status Refund
                            </h3>
                            <span class="px-[10px] py-[3px] rounded-full text-[11px] font-semibold {{ $refundBadge }}">
                                {{ $refundLabel }}
                            </span>
                        </div>

                        <div class="mt-[14px] space-y-[10px] text-[13px] md:text-[14px]">
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-[#586a60]">Nominal Refund</span>
                                <span class="font-bold text-[#073f36]">Rp {{ number_format($booking->refund_amount ?? $booking->paid_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-[#586a60]">Tujuan Transfer</span>
                                <span class="font-semibold text-[#073f36] text-right">
                                    {{ $booking->refund_bank_name }} - {{ $booking->refund_account_number }} ({{ $booking->refund_account_holder }})
                                </span>
                            </div>
                            @if($booking->refund_reason)
                                <div class="flex items-start justify-between gap-4">
                                    <span class="text-[#586a60] shrink-0">Alasan</span>
                                    <span class="text-[#073f36] text-right">{{ $booking->refund_reason }}</span>
                                </div>
                            @endif
                            @if($booking->refund_requested_at)
                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-[#586a60]">Diajukan Pada</span>
                                    <span class="text-[#073f36]">{{ $booking->refund_requested_at->format('d M Y H:i') }}</span>
                                </div>
                            @endif
                            @if($booking->refund_processed_at)
                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-[#586a60]">Diproses Pada</span>
                                    <span class="text-[#073f36]">{{ $booking->refund_processed_at->format('d M Y H:i') }}</span>
                                </div>
                            @endif
                            @if($booking->refund_admin_note)
                                <div class="rounded-[12px] bg-[#faf9f4] border border-[#dce4db] px-[12px] py-[10px] text-[13px] text-[#073f36]">
                                    <p class="font-semibold text-[12px] text-[#586a60]">Catatan Admin</p>
                                    <p class="mt-0.5">{{ $booking->refund_admin_note }}</p>
                                </div>
                            @endif

                            @if($booking->refund_status === 'completed' && $booking->refund_proof)
                                <div class="pt-[12px] border-t border-[#dce4db]">
                                    <div class="flex items-center justify-between gap-2 mb-[10px]">
                                        <p class="font-semibold text-[#073f36] text-[13px]">Bukti Transfer Refund</p>
                                        <a href="{{ route('bookings.refund-proof', $booking) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-[12px] py-[6px] rounded-[10px] bg-[#e8ede2] hover:bg-[#dbe5d2] text-[#073f36] font-semibold text-[12px] transition-colors">
                                            Buka Bukti Transfer
                                        </a>
                                    </div>
                                    <a href="{{ route('bookings.refund-proof', $booking) }}" target="_blank" rel="noopener noreferrer" class="block">
                                        <img src="{{ route('bookings.refund-proof', $booking) }}" alt="Bukti transfer refund {{ $booking->booking_code }}" class="max-h-[260px] rounded-[12px] border border-[#dce4db] object-contain">
                                    </a>
                                </div>
                            @endif
                        </div>
                    </section>
                @endif

                {{-- Pembayaran --}}
                @if($showPaymentSection)
                    <section class="bg-white border border-[#dce4db] rounded-[20px] p-[20px] md:p-[24px]">
                        <h3 class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36]">
                            Pembayaran ({{ $paymentMethodLabel }})
                        </h3>

                        @if($isPelunasanMode)
                            <p class="mt-[6px] text-[13px] md:text-[14px] text-[#586a60]">
                                Sisa tagihan DP 50% yang harus dilunasi: <strong class="text-[#073f36]">Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</strong>
                            </p>

                            <div class="mt-[14px] flex flex-wrap items-center gap-[10px]">
                                <form method="POST" action="{{ route('bookings.pay-remaining', $booking) }}">
                                    @csrf
                                    <button type="submit" class="h-[44px] px-[18px] rounded-[12px] bg-[#073f36] hover:bg-[#052e27] text-white font-semibold text-[13px] transition-colors cursor-pointer">
                                        Lunasi Sisa Pembayaran
                                    </button>
                                </form>

                                @if($hasPelunasanToken)
                                    <button type="button" id="pay-button" class="h-[44px] px-[18px] rounded-[12px] bg-[#177b6d] hover:bg-[#0f5e53] text-white font-semibold text-[13px] transition-colors cursor-pointer">
                                        Bayar Pelunasan
                                    </button>
                                    @if($booking->payment_url)
                                        <a href="{{ $booking->payment_url }}" target="_blank" rel="noopener noreferrer" class="h-[44px] px-[16px] rounded-[12px] border border-[#dce4db] hover:border-[#073f36] text-[#073f36] font-semibold text-[13px] inline-flex items-center">
                                            Buka Halaman Pembayaran
                                        </a>
                                    @endif

                                    <form id="verify-payment-form" method="POST" action="{{ route('bookings.pay', $booking) }}">
                                        @csrf
                                        <button type="submit" class="h-[44px] px-[16px] rounded-[12px] bg-[#e8ede2] hover:bg-[#dbe5d2] text-[#073f36] font-semibold text-[13px] transition-colors cursor-pointer">
                                            Perbarui Status Pembayaran
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @else
                            <p class="mt-[6px] text-[13px] md:text-[14px] text-[#586a60]">
                                Nominal yang harus dibayar: <strong class="text-[#073f36]">Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}</strong>
                            </p>
                            @if($booking->payment_expires_at)
                                <p class="mt-[2px] text-[12px] text-[#9b6500]">
                                    Batas waktu pembayaran: {{ $booking->payment_expires_at->format('d M Y H:i') }}
                                </p>
                            @endif

                            <div class="mt-[14px] flex flex-wrap items-center gap-[10px]">
                                @if($booking->snap_token)
                                    <button type="button" id="pay-button" class="h-[44px] px-[18px] rounded-[12px] bg-[#073f36] hover:bg-[#052e27] text-white font-semibold text-[13px] transition-colors cursor-pointer">
                                        Bayar Sekarang
                                    </button>
                                    @if($booking->payment_url)
                                        <a href="{{ $booking->payment_url }}" target="_blank" rel="noopener noreferrer" class="h-[44px] px-[16px] rounded-[12px] border border-[#dce4db] hover:border-[#073f36] text-[#073f36] font-semibold text-[13px] inline-flex items-center">
                                            Buka Halaman Pembayaran
                                        </a>
                                    @endif
                                @endif

                                <form id="verify-payment-form" method="POST" action="{{ route('bookings.pay', $booking) }}">
                                    @csrf
                                    <button type="submit" class="h-[44px] px-[16px] rounded-[12px] bg-[#e8ede2] hover:bg-[#dbe5d2] text-[#073f36] font-semibold text-[13px] transition-colors cursor-pointer">
                                        {{ $booking->snap_token ? 'Perbarui Status Pembayaran' : 'Muat Pembayaran' }}
                                    </button>
                                </form>
                            </div>
                        @endif

                        @if(($booking->payment_status === 'unpaid' || $hasPelunasanToken) && $booking->snap_token && config('services.midtrans.client_key'))
                            @php
                                $isMidtransProd = filter_var(config('services.midtrans.is_production'), FILTER_VALIDATE_BOOLEAN);
                                $snapJsUrl = $isMidtransProd
                                    ? 'https://app.midtrans.com/snap/snap.js'
                                    : 'https://app.sandbox.midtrans.com/snap/snap.js';
                            @endphp
                            <script src="{{ $snapJsUrl }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
                            <script>
                                document.getElementById('pay-button')?.addEventListener('click', function () {
                                    window.snap.pay(@json($booking->snap_token), {
                                        onSuccess: function () {
                                            document.getElementById('verify-payment-form')?.submit();
                                        },
                                        onPending: function () {
                                            document.getElementById('verify-payment-form')?.submit();
                                        },
                                        onError: function () {
                                            alert('Pembayaran belum berhasil diproses. Silakan coba lagi.');
                                        }
                                    });
                                });
                            </script>
                        @endif
                    </section>
                @endif

                {{-- Kirim Rating & Ulasan Venue --}}
                @if($booking->booking_status === 'completed')
                    <section class="bg-white border border-[#dce4db] rounded-[20px] p-[20px] md:p-[24px]">
                        <h3 class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36]">
                            Tulis Ulasan
                        </h3>
                        <p class="mt-0.5 text-[12px] md:text-[13px] text-[#586a60]">
                            Bagikan pengalaman mainmu di venue ini.
                        </p>

                        <form method="POST" action="{{ route('reviews.store', $booking) }}" class="mt-[14px] space-y-[14px]">
                            @csrf
                            <div>
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Rating (1-5)</label>
                                <input
                                    type="number"
                                    name="rating"
                                    min="1"
                                    max="5"
                                    value="{{ $booking->review->rating ?? 5 }}"
                                    required
                                    class="w-[120px] h-[44px] px-[14px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-[6px]">Ulasan</label>
                                <textarea
                                    name="comment"
                                    rows="3"
                                    placeholder="Tulis pengalaman bermain di sini..."
                                    class="w-full p-[12px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] placeholder:text-[#586a60] focus:outline-none"
                                >{{ $booking->review->comment ?? '' }}</textarea>
                            </div>

                            <button type="submit" class="h-[44px] px-[22px] rounded-[12px] bg-[#073f36] hover:bg-[#052e27] text-white font-['Poppins',sans-serif] font-semibold text-[13px] transition-colors cursor-pointer">
                                Simpan Ulasan
                            </button>
                        </form>
                    </section>
                @endif
            </div>

            {{-- Right Column: Reschedule, Pembatalan, & Kebijakan --}}
            <div class="lg:col-span-5 space-y-[20px]">
                @if($showManageSection || $canRequestRefund)
                    <section class="bg-white border border-[#dce4db] rounded-[20px] p-[20px] md:p-[24px]">
                        @if($showManageSection)
                            <h3 class="font-['Poppins',sans-serif] font-bold text-[17px] text-[#073f36]">
                                Reschedule Jadwal
                            </h3>
                            <p class="mt-0.5 text-[12px] text-[#586a60]">
                                Sisa kuota: <strong>{{ max(0, 1 - $booking->reschedule_count) }}x</strong>
                            </p>

                            <form method="POST" action="{{ route('bookings.reschedule', $booking) }}" class="mt-[14px] space-y-[12px]">
                                @csrf
                                <div>
                                    <label class="block font-semibold text-[12px] text-[#073f36] mb-[6px]">Tanggal Baru</label>
                                    <input
                                        type="date"
                                        name="new_date"
                                        min="{{ now()->toDateString() }}"
                                        required
                                        class="w-full h-[44px] px-[12px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[13px] text-[#073f36] focus:outline-none"
                                    >
                                </div>
                                <div>
                                    <label class="block font-semibold text-[12px] text-[#073f36] mb-[6px]">Jam Mulai Baru</label>
                                    <input
                                        type="number"
                                        name="new_start_hour"
                                        min="7"
                                        max="22"
                                        placeholder="Contoh: 19"
                                        required
                                        class="w-full h-[44px] px-[12px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[13px] text-[#073f36] placeholder:text-[#586a60] focus:outline-none"
                                    >
                                </div>
                                <button type="submit" class="w-full h-[44px] rounded-[12px] bg-[#073f36] hover:bg-[#052e27] text-white font-['Poppins',sans-serif] font-semibold text-[13px] transition-colors cursor-pointer">
                                    Ajukan Reschedule
                                </button>
                            </form>
                        @endif

                        <div class="{{ $showManageSection ? 'mt-[18px] pt-[16px] border-t border-[#dce4db]' : '' }}">
                            <h3 class="font-['Poppins',sans-serif] font-bold text-[15px] text-[#9b2c2c]">
                                {{ $showManageSection ? 'Pembatalan & Refund' : 'Pengajuan Refund' }}
                            </h3>

                            @if($canRequestRefund)
                                <p class="mt-0.5 text-[12px] text-[#586a60] mb-[12px]">
                                    Nominal yang diajukan: <strong class="text-[#073f36]">Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}</strong>. Admin akan mentransfer manual ke rekening di bawah.
                                </p>
                                <form method="POST" action="{{ route('bookings.refund.request', $booking) }}" class="space-y-[10px]">
                                    @csrf
                                    <div>
                                        <label class="block font-semibold text-[12px] text-[#073f36] mb-[4px]">Bank / E-Wallet Tujuan</label>
                                        <input
                                            type="text"
                                            name="refund_bank_name"
                                            list="refund-bank-options"
                                            value="{{ old('refund_bank_name', $booking->refund_bank_name) }}"
                                            placeholder="Contoh: BCA, Mandiri, GoPay, DANA"
                                            required
                                            class="w-full h-[42px] px-[12px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[13px] text-[#073f36] focus:outline-none"
                                        >
                                        <datalist id="refund-bank-options">
                                            <option value="BCA">
                                            <option value="Mandiri">
                                            <option value="BRI">
                                            <option value="BNI">
                                            <option value="BSI">
                                            <option value="SeaBank">
                                            <option value="Bank Jago">
                                            <option value="GoPay">
                                            <option value="OVO">
                                            <option value="DANA">
                                            <option value="ShopeePay">
                                        </datalist>
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-[12px] text-[#073f36] mb-[4px]">No. Rekening / No. HP E-Wallet</label>
                                        <input
                                            type="text"
                                            name="refund_account_number"
                                            value="{{ old('refund_account_number', $booking->refund_account_number) }}"
                                            placeholder="Masukkan nomor rekening atau akun"
                                            required
                                            class="w-full h-[42px] px-[12px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[13px] text-[#073f36] focus:outline-none"
                                        >
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-[12px] text-[#073f36] mb-[4px]">Atas Nama Rekening</label>
                                        <input
                                            type="text"
                                            name="refund_account_holder"
                                            value="{{ old('refund_account_holder', $booking->refund_account_holder ?? $booking->customer_name) }}"
                                            placeholder="Nama pemilik rekening"
                                            required
                                            class="w-full h-[42px] px-[12px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[13px] text-[#073f36] focus:outline-none"
                                        >
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-[12px] text-[#073f36] mb-[4px]">Alasan Pembatalan / Refund</label>
                                        <textarea
                                            name="refund_reason"
                                            rows="2"
                                            placeholder="Jelaskan alasan pembatalan"
                                            required
                                            class="w-full p-[10px] bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[13px] text-[#073f36] focus:outline-none"
                                        >{{ old('refund_reason', $booking->refund_reason) }}</textarea>
                                    </div>
                                    <button type="submit" class="w-full h-[42px] rounded-[12px] bg-[#9b2c2c] hover:bg-[#7f2323] text-white font-semibold text-[13px] transition-colors cursor-pointer">
                                        {{ $booking->refund_status === 'rejected' ? 'Ajukan Ulang Refund' : 'Batalkan & Ajukan Refund' }}
                                    </button>
                                </form>
                            @elseif($showNonRefundableNotice)
                                <p class="mt-0.5 text-[12px] text-[#586a60]">
                                    Sesuai kebijakan venue ini, booking yang sudah dibayar tidak dapat dibatalkan atau di-refund.
                                </p>
                            @elseif($showUnpaidCancel)
                                <p class="mt-0.5 text-[12px] text-[#586a60] mb-[10px]">
                                    Pastikan sudah membaca kebijakan pembatalan venue sebelum membatalkan.
                                </p>
                                <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                                    @csrf
                                    <button type="submit" class="w-full h-[42px] rounded-[12px] border border-[#e3b5b5] text-[#9b2c2c] hover:bg-[#fdf2f2] font-semibold text-[13px] transition-colors cursor-pointer">
                                        Batalkan Booking
                                    </button>
                                </form>
                            @endif
                        </div>
                    </section>
                @endif

                <section class="bg-[#faf9f4] border border-[#dce4db] rounded-[20px] p-[20px] md:p-[24px] space-y-[12px]">
                    <h3 class="font-['Poppins',sans-serif] font-bold text-[16px] text-[#073f36]">
                        Kebijakan Venue
                    </h3>
                    <div class="text-[12px] md:text-[13px] text-[#586a60] space-y-[8px]">
                        @if($booking->court->venue->reschedule_policy)
                            <p><strong class="text-[#073f36]">Reschedule:</strong> {{ $booking->court->venue->reschedule_policy }}</p>
                        @endif
                        @if($booking->court->venue->cancellation_policy)
                            <p><strong class="text-[#073f36]">Pembatalan:</strong> {{ $booking->court->venue->cancellation_policy }}</p>
                        @endif
                    </div>
                </section>
            </div>
        </div>
    </main>

    {{-- 4. FOOTER (#104f43) --}}
    @include('partials.public-footer')

</body>
</html>
