<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Kelola Booking - Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36]">

    <div class="min-h-screen flex flex-col lg:flex-row">
        @include('admin.partials.sidebar', ['active' => 'bookings', 'mobileTitle' => 'Kelola Booking'])

        {{-- MAIN CONTENT --}}
        <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 xl:p-10">
            <div class="max-w-[1160px] mx-auto space-y-6">

                {{-- Back & Header --}}
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-[#073f36] hover:opacity-80 transition-opacity">
                        <img src="{{ asset('assets/figma/explore/23532.svg') }}" alt="" class="w-4 h-4">
                        <span>Dashboard Admin</span>
                    </a>

                    <div class="mt-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h1 class="font-['Poppins',sans-serif] font-bold text-[24px] sm:text-[28px] leading-[1.3] text-[#073f36]">
                                Kelola Booking
                            </h1>
                            <p class="mt-1 text-[13px] sm:text-[14px] text-[#586a60]">
                                Pantau seluruh reservasi lapangan dan perbarui status booking atau pembayaran.
                            </p>
                        </div>

                        <a href="{{ route('admin.reports.bookings.csv') }}" class="inline-flex items-center gap-2 h-[42px] px-4 rounded-[11px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white font-semibold text-[13px] shrink-0">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                            </svg>
                            <span>Export CSV Pendapatan</span>
                        </a>
                    </div>
                </div>

                {{-- Flash Status --}}
                @if(session('status'))
                    <div class="rounded-[14px] bg-[#e8ede2] border border-[#c1dcc9] px-4 py-3 text-[13px] text-[#073f36] font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Summary Strip --}}
                <section class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Total Booking</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#073f36]">{{ $bookings->count() }}</p>
                    </div>
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Terkonfirmasi</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#073f36]">{{ $bookings->where('booking_status', 'confirmed')->count() }}</p>
                    </div>
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Menunggu</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#8b6500]">{{ $bookings->where('booking_status', 'pending')->count() }}</p>
                    </div>
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Sudah Dibayar</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#073f36]">{{ $bookings->whereIn('payment_status', ['paid', 'dp_paid'])->count() }}</p>
                    </div>
                </section>

                {{-- Bookings Table --}}
                <section class="bg-white border border-[#dce4db] rounded-[20px] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[820px]">
                            <thead>
                                <tr class="bg-[#faf9f4] border-b border-[#dce4db] text-[12px] font-semibold text-[#586a60] uppercase tracking-wider">
                                    <th class="py-3.5 px-4">Kode</th>
                                    <th class="py-3.5 px-4">Pemesan</th>
                                    <th class="py-3.5 px-4">Venue &amp; Lapangan</th>
                                    <th class="py-3.5 px-4">Jadwal</th>
                                    <th class="py-3.5 px-4">Total</th>
                                    <th class="py-3.5 px-4">Status</th>
                                    <th class="py-3.5 px-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#dce4db] text-[13px]">
                                @forelse($bookings as $b)
                                    @php
                                        $bBadge = match($b->booking_status) {
                                            'confirmed', 'completed' => 'bg-[#e6ede3] text-[#073f36]',
                                            'cancelled' => 'bg-red-50 text-red-700',
                                            default => 'bg-amber-50 text-[#8b6500]',
                                        };
                                        $bLabel = match($b->booking_status) {
                                            'confirmed' => 'Terkonfirmasi',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                            default => 'Menunggu',
                                        };
                                        $pBadge = match($b->payment_status) {
                                            'paid' => 'bg-[#073f36] text-white',
                                            'dp_paid' => 'bg-[#e8ede2] text-[#073f36]',
                                            'failed', 'expired' => 'bg-red-50 text-red-700',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                        $pLabel = match($b->payment_status) {
                                            'paid' => 'Lunas',
                                            'dp_paid' => 'DP Lunas',
                                            'expired' => 'Kedaluwarsa',
                                            'failed' => 'Gagal',
                                            default => 'Belum Dibayar',
                                        };
                                    @endphp
                                    <tr class="hover:bg-[#faf9f4]/60 transition-colors">
                                        <td class="py-3.5 px-4 font-semibold text-[#073f36] whitespace-nowrap">
                                            {{ $b->booking_code }}
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <p class="font-semibold text-[#073f36]">{{ $b->customer_name }}</p>
                                            <p class="text-[12px] text-[#586a60]">{{ $b->customer_phone ?: '-' }}</p>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <p class="font-medium text-[#073f36]">{{ $b->court->venue->name }}</p>
                                            <p class="text-[12px] text-[#586a60]">{{ $b->court->name }}</p>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <p class="font-medium text-[#073f36]">{{ $b->booking_date->format('d/m/Y') }}</p>
                                            <p class="text-[12px] text-[#586a60]">{{ substr($b->start_time, 0, 5) }}-{{ substr($b->end_time, 0, 5) }}</p>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <p class="font-semibold text-[#073f36]">Rp {{ number_format($b->total_price, 0, ',', '.') }}</p>
                                            <span class="inline-block mt-0.5 text-[10px] font-semibold px-2 py-0.5 rounded bg-[#f7f6f0] border border-[#dce4db] text-[#586a60]">
                                                {{ $b->payment_type === 'dp' ? 'DP 50%' : 'LUNAS' }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <div class="flex flex-col items-start gap-1">
                                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $bBadge }}">
                                                    {{ $bLabel }}
                                                </span>
                                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $pBadge }}">
                                                    {{ $pLabel }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <form method="POST" action="{{ route('admin.bookings.status', $b) }}" class="flex items-center gap-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <select name="booking_status" class="h-[34px] px-2 bg-white border border-[#dce4db] rounded-[8px] text-[12px] text-[#073f36] focus:outline-none focus:border-[#073f36]">
                                                    @foreach(['pending' => 'Menunggu', 'confirmed' => 'Terkonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $st => $stLabel)
                                                        <option value="{{ $st }}" @selected($b->booking_status === $st)>{{ $stLabel }}</option>
                                                    @endforeach
                                                </select>
                                                <select name="payment_status" class="h-[34px] px-2 bg-white border border-[#dce4db] rounded-[8px] text-[12px] text-[#073f36] focus:outline-none focus:border-[#073f36]">
                                                    @foreach(['unpaid' => 'Belum Dibayar', 'dp_paid' => 'DP Lunas', 'paid' => 'Lunas', 'expired' => 'Kedaluwarsa', 'failed' => 'Gagal'] as $pst => $pstLabel)
                                                        <option value="{{ $pst }}" @selected($b->payment_status === $pst)>{{ $pstLabel }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="h-[34px] px-3 rounded-[8px] bg-[#073f36] hover:bg-[#052e27] text-white font-semibold text-[12px] transition-colors cursor-pointer">
                                                    Simpan
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-10 px-4 text-center text-[#586a60]">
                                            Belum ada data booking.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-sidebar-overlay');
            if (sidebar && overlay) {
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            }
        }
    </script>
</body>
</html>
