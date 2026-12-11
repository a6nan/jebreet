<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    @php
        $isReceipt = in_array($booking->payment_status, ['paid', 'dp_paid'], true);
        $docTitle = $isReceipt ? 'E-Receipt' : 'Invoice';
        $paymentStatusLabel = match($booking->payment_status) {
            'paid' => 'Lunas',
            'dp_paid' => 'DP Lunas',
            'expired' => 'Kedaluwarsa',
            'failed' => 'Gagal',
            default => 'Menunggu Pembayaran',
        };
        $bookingStatusLabel = match($booking->booking_status) {
            'confirmed' => 'Terkonfirmasi',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => 'Menunggu',
        };
        $paymentMethodLabel = match($booking->payment_method) {
            'QRIS' => 'QRIS',
            'BCA_VA' => 'Virtual Account BCA',
            'MANDIRI_VA' => 'Virtual Account Mandiri',
            'BRI_VA' => 'Virtual Account BRI',
            'BNI_VA' => 'Virtual Account BNI',
            default => $booking->payment_method ?? '-',
        };
        $paymentTypeLabel = $booking->payment_type === 'dp' ? 'DP 50%' : 'Lunas 100%';
    @endphp
    <title>{{ $docTitle }} {{ $booking->booking_code }} - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] print:bg-white min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36] py-6 px-4 print:p-0">
    <div class="max-w-[760px] mx-auto space-y-4">
        {{-- Action Bar (hidden saat print) --}}
        <div class="print:hidden flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('bookings.show', $booking) }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-[#177b6d] hover:underline">
                &larr; Kembali ke Detail Booking
            </a>
            <button
                type="button"
                onclick="window.print()"
                class="h-[42px] px-5 rounded-[12px] bg-[#073f36] hover:bg-[#052e27] text-white font-['Poppins',sans-serif] font-semibold text-[13px] transition-colors cursor-pointer"
            >
                Cetak / Simpan PDF
            </button>
        </div>

        {{-- Receipt Card --}}
        <article class="bg-white border border-[#dce4db] rounded-[22px] print:border-0 print:rounded-none shadow-[0px_8px_24px_0px_rgba(7,63,54,0.08)] print:shadow-none overflow-hidden">
            {{-- Header --}}
            <header class="bg-[#003f36] text-white px-6 sm:px-8 py-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <img src="{{ asset('assets/figma/jebreet-logo-white.svg') }}" alt="JEBREET" class="h-[40px] w-auto object-contain -ml-1">
                    <p class="mt-2 text-[12px] tracking-[0.08em] uppercase text-[#cbdbcb] font-semibold">
                        {{ $isReceipt ? 'E-Receipt Pembayaran Resmi' : 'Invoice Tagihan Reservasi' }}
                    </p>
                </div>

                <div class="sm:text-right space-y-1">
                    <span class="inline-block px-3 py-1 rounded-full bg-[#dbe6b7] text-[#073f36] font-['Poppins',sans-serif] font-bold text-[11px]">
                        {{ $paymentStatusLabel }}
                    </span>
                    <p class="font-['Poppins',sans-serif] font-bold text-[15px] text-white">
                        {{ $booking->booking_code }}
                    </p>
                    <p class="text-[11px] text-[#cbdbcb]">
                        Diterbitkan: {{ ($booking->updated_at ?? $booking->created_at)->format('d M Y, H:i') }}
                    </p>
                </div>
            </header>

            <div class="p-6 sm:p-8 space-y-6">
                {{-- Customer & Venue Details --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-[#faf9f4] border border-[#dce4db] rounded-[16px] p-4 sm:p-5 text-[13px]">
                    <div class="space-y-1">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#586a60]">Ditagihkan Kepada</p>
                        <p class="font-['Poppins',sans-serif] font-bold text-[15px] text-[#073f36]">{{ $booking->customer_name }}</p>
                        <p class="text-[#586a60]">{{ $booking->customer_email }}</p>
                        <p class="text-[#586a60]">{{ $booking->customer_phone ?: '-' }}</p>
                    </div>

                    <div class="space-y-1 sm:text-right">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-[#586a60]">Detail Reservasi</p>
                        <p class="font-['Poppins',sans-serif] font-bold text-[15px] text-[#073f36]">{{ $booking->court->venue->name }}</p>
                        <p class="text-[#586a60]">{{ $booking->court->name }} ({{ $booking->court->venue->city }})</p>
                        <p class="text-[#073f36] font-medium">
                            {{ $booking->booking_date->format('d M Y') }} &bull; {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} ({{ $booking->duration_hours }} jam)
                        </p>
                    </div>
                </div>

                {{-- Itemized Breakdown --}}
                <div>
                    <h2 class="font-['Poppins',sans-serif] font-bold text-[16px] text-[#073f36] pb-2.5 border-b border-[#dce4db]">
                        Rincian Biaya
                    </h2>

                    <table class="w-full text-[13px] sm:text-[14px] mt-3">
                        <tbody class="divide-y divide-[#dce4db]/60">
                            <tr>
                                <td class="py-2.5 text-[#586a60]">Sewa Lapangan ({{ $booking->court->name }}, {{ $booking->duration_hours }} jam)</td>
                                <td class="py-2.5 text-right font-semibold text-[#073f36]">Rp {{ number_format($booking->subtotal_price, 0, ',', '.') }}</td>
                            </tr>

                            @foreach($booking->addons ?? [] as $addon)
                                <tr>
                                    <td class="py-2.5 text-[#586a60]">Add-on: {{ $addon['name'] ?? $addon['code'] }}</td>
                                    <td class="py-2.5 text-right font-semibold text-[#073f36]">Rp {{ number_format($addon['price'] ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach

                            @if(($booking->discount_amount ?? 0) > 0)
                                <tr>
                                    <td class="py-2.5 text-[#177b6d]">Diskon Voucher {{ $booking->voucher_code ? '('.$booking->voucher_code.')' : '' }}</td>
                                    <td class="py-2.5 text-right font-semibold text-[#177b6d]">-Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</td>
                                </tr>
                            @endif

                            @if(($booking->points_discount ?? 0) > 0)
                                <tr>
                                    <td class="py-2.5 text-[#177b6d]">Potongan Jebreet Points ({{ number_format($booking->points_used ?? 0, 0, ',', '.') }} poin)</td>
                                    <td class="py-2.5 text-right font-semibold text-[#177b6d]">-Rp {{ number_format($booking->points_discount, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                    <div class="mt-3 pt-3 border-t-2 border-[#073f36]/20 space-y-2 text-[14px]">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-[#073f36]">Total Tagihan ({{ $paymentTypeLabel }})</span>
                            <span class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36]">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between text-[#177b6d]">
                            <span class="font-medium">{{ $isReceipt ? 'Sudah Dibayar' : 'Nominal Pembayaran Awal' }}</span>
                            <span class="font-bold">Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}</span>
                        </div>

                        @if($booking->remaining_amount > 0)
                            <div class="flex items-center justify-between rounded-[10px] bg-[#fef6e6] border border-[#f2dca8] px-3 py-2 text-[#9b6500]">
                                <span class="font-semibold">Sisa Tagihan (DP 50%)</span>
                                <span class="font-bold">Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Payment Meta --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 rounded-[14px] bg-[#f7f6f0] border border-[#dce4db] p-4 text-[12px]">
                    <div>
                        <p class="text-[#586a60]">Metode Pembayaran</p>
                        <p class="mt-0.5 font-semibold text-[#073f36]">{{ $paymentMethodLabel }}</p>
                    </div>
                    <div>
                        <p class="text-[#586a60]">Status Booking</p>
                        <p class="mt-0.5 font-semibold text-[#073f36]">{{ $bookingStatusLabel }}</p>
                    </div>
                    <div>
                        <p class="text-[#586a60]">Jebreet Points</p>
                        <p class="mt-0.5 font-semibold text-[#073f36]">
                            +{{ number_format($booking->points_earned ?? 0, 0, ',', '.') }} poin {{ $booking->payment_status === 'paid' ? '(diterima)' : '(saat lunas)' }}
                        </p>
                    </div>
                </div>

                @if($booking->notes)
                    <div class="text-[12px] text-[#586a60] border-t border-[#dce4db] pt-3">
                        <strong class="text-[#073f36]">Catatan:</strong> {{ $booking->notes }}
                    </div>
                @endif
            </div>

            {{-- Footer --}}
            <footer class="bg-[#faf9f4] border-t border-[#dce4db] px-6 sm:px-8 py-4 text-[11px] text-[#586a60] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <span>Jebreet &bull; Kampus UNESA 1, Gedung A10, Jl. Ketintang Wiyata, Surabaya</span>
                <span>jebreetcourt@gmail.com &bull; +62 813-5703-5751</span>
            </footer>
        </article>
    </div>
</body>
</html>
