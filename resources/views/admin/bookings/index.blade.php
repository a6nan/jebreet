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

                {{-- Flash Status / Validation Errors --}}
                @if(session('status'))
                    <div class="rounded-[14px] bg-[#e8ede2] border border-[#c1dcc9] px-4 py-3 text-[13px] text-[#073f36] font-medium">
                        {{ session('status') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="rounded-[14px] bg-[#fdf2f2] border border-[#e3b5b5] px-4 py-3 text-[13px] text-[#9b2c2c] font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Summary Strip --}}
                <section class="grid grid-cols-2 sm:grid-cols-5 gap-3.5">
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Total Booking</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#073f36]">{{ $allBookings->count() }}</p>
                    </div>
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Terkonfirmasi</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#073f36]">{{ $allBookings->where('booking_status', 'confirmed')->count() }}</p>
                    </div>
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Menunggu</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#8b6500]">{{ $allBookings->where('booking_status', 'pending')->count() }}</p>
                    </div>
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Sudah Dibayar</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#073f36]">{{ $allBookings->whereIn('payment_status', ['paid', 'dp_paid'])->count() }}</p>
                    </div>
                    <a href="{{ route('admin.bookings.index', ['filter' => 'refund']) }}" class="col-span-2 sm:col-span-1 bg-white border border-[#dce4db] hover:border-[#073f36] rounded-[16px] p-4 transition-colors">
                        <p class="text-[12px] text-[#586a60]">Pengajuan Refund</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#8b6500]">{{ $pendingRefundCount }}</p>
                    </a>
                </section>

                {{-- Filter Bar --}}
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.bookings.index') }}" class="px-3.5 py-1.5 rounded-full text-[12px] font-semibold border transition-colors {{ $activeFilter === 'all' ? 'bg-[#073f36] text-white border-[#073f36]' : 'bg-white text-[#073f36] border-[#dce4db] hover:border-[#073f36]' }}">
                        Semua ({{ $allBookings->count() }})
                    </a>
                    <a href="{{ route('admin.bookings.index', ['filter' => 'refund_pending']) }}" class="px-3.5 py-1.5 rounded-full text-[12px] font-semibold border transition-colors {{ $activeFilter === 'refund_pending' ? 'bg-[#073f36] text-white border-[#073f36]' : 'bg-white text-[#073f36] border-[#dce4db] hover:border-[#073f36]' }}">
                        Perlu Diproses ({{ $pendingRefundCount }})
                    </a>
                    <a href="{{ route('admin.bookings.index', ['filter' => 'refund']) }}" class="px-3.5 py-1.5 rounded-full text-[12px] font-semibold border transition-colors {{ $activeFilter === 'refund' ? 'bg-[#073f36] text-white border-[#073f36]' : 'bg-white text-[#073f36] border-[#dce4db] hover:border-[#073f36]' }}">
                        Semua Refund ({{ $refundRequests->count() }})
                    </a>
                </div>

                {{-- Antrean & Riwayat Refund --}}
                @if($refundRequests->isNotEmpty())
                    <section class="bg-white border border-[#dce4db] rounded-[20px] p-5 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#dce4db]">
                            <div>
                                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] text-[#073f36]">
                                    Antrean &amp; Riwayat Refund
                                </h2>
                                <p class="text-[12px] text-[#586a60]">
                                    Transfer manual ke rekening pemesan lalu upload bukti transfernya.
                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#fef6e6] text-[#9b6500] text-[12px] font-semibold">
                                {{ $pendingRefundCount }} menunggu &bull; {{ $completedRefundCount }} selesai
                            </span>
                        </div>

                        <div class="space-y-4">
                            @foreach($refundRequests as $rb)
                                @php
                                    $rBadge = match($rb->refund_status) {
                                        'completed' => 'bg-[#e8ede2] text-[#073f36]',
                                        'rejected' => 'bg-[#fdf2f2] text-[#9b2c2c]',
                                        default => 'bg-[#fef6e6] text-[#9b6500]',
                                    };
                                    $rLabel = match($rb->refund_status) {
                                        'completed' => 'Refund Selesai',
                                        'rejected' => 'Refund Ditolak',
                                        default => 'Menunggu Transfer',
                                    };
                                @endphp

                                <div class="rounded-[16px] border border-[#dce4db] p-4 space-y-3">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="font-['Poppins',sans-serif] font-bold text-[14px] text-[#073f36]">{{ $rb->booking_code }}</span>
                                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $rBadge }}">{{ $rLabel }}</span>
                                            </div>
                                            <p class="mt-1 text-[13px] text-[#073f36]">
                                                <strong>{{ $rb->customer_name }}</strong> &bull; {{ $rb->customer_phone ?: '-' }} &bull; {{ $rb->customer_email }}
                                            </p>
                                            <p class="text-[12px] text-[#586a60]">
                                                {{ $rb->court->venue->name }} ({{ $rb->court->name }}) &bull; {{ $rb->booking_date->format('d M Y') }} {{ substr($rb->start_time, 0, 5) }}-{{ substr($rb->end_time, 0, 5) }}
                                            </p>
                                        </div>
                                        <div class="text-left sm:text-right">
                                            <p class="text-[11px] text-[#586a60]">Sudah Dibayar</p>
                                            <p class="font-['Poppins',sans-serif] font-bold text-[16px] text-[#073f36]">Rp {{ number_format($rb->paid_amount, 0, ',', '.') }}</p>
                                        </div>
                                    </div>

                                    <div class="rounded-[12px] bg-[#faf9f4] border border-[#dce4db] p-3.5 text-[12.5px] space-y-1">
                                        <p><strong>Rekening Tujuan:</strong> {{ $rb->refund_bank_name }} - {{ $rb->refund_account_number }} (a.n. {{ $rb->refund_account_holder }})</p>
                                        <p><strong>Alasan Pemesan:</strong> {{ $rb->refund_reason }}</p>
                                        @if($rb->refund_requested_at)
                                            <p class="text-[#586a60]">Diajukan: {{ $rb->refund_requested_at->format('d M Y H:i') }}</p>
                                        @endif
                                    </div>

                                    @if($rb->refund_status === 'requested')
                                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 pt-1">
                                            <form method="POST" action="{{ route('admin.bookings.refund.approve', $rb) }}" enctype="multipart/form-data" class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-end">
                                                @csrf
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#073f36] mb-1">Nominal Refund (Rp)</label>
                                                    <input type="number" name="refund_amount" value="{{ (int) round($rb->refund_amount ?? $rb->paid_amount) }}" min="1" max="{{ max(1, (int) round($rb->paid_amount)) }}" required class="w-full h-[38px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px] text-[#073f36] focus:outline-none focus:border-[#073f36]">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#073f36] mb-1">Bukti Transfer (JPG/PNG/WEBP)</label>
                                                    <input type="file" name="refund_proof" accept="image/jpeg,image/png,image/webp" required class="w-full text-[11px] text-[#586a60] file:mr-2 file:py-1.5 file:px-2.5 file:rounded-[8px] file:border file:border-[#dce4db] file:bg-[#faf9f4] file:text-[#073f36] file:font-semibold">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#073f36] mb-1">Catatan (Opsional)</label>
                                                    <input type="text" name="refund_admin_note" placeholder="Ref transfer / catatan" class="w-full h-[38px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px] text-[#073f36] focus:outline-none focus:border-[#073f36]">
                                                </div>
                                                <div class="sm:col-span-3">
                                                    <button type="submit" class="h-[38px] px-4 rounded-[8px] bg-[#073f36] hover:bg-[#052e27] text-white font-semibold text-[12px] transition-colors cursor-pointer">
                                                        Upload Bukti &amp; Selesaikan Refund
                                                    </button>
                                                </div>
                                            </form>

                                            <form method="POST" action="{{ route('admin.bookings.refund.reject', $rb) }}" class="lg:col-span-4 flex flex-col justify-end gap-2">
                                                @csrf
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-[#9b2c2c] mb-1">Alasan Penolakan</label>
                                                    <input type="text" name="refund_admin_note" placeholder="Alasan penolakan refund" required class="w-full h-[38px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px] text-[#073f36] focus:outline-none focus:border-[#9b2c2c]">
                                                </div>
                                                <button type="submit" class="h-[38px] px-4 rounded-[8px] border border-[#e3b5b5] text-[#9b2c2c] hover:bg-[#fdf2f2] font-semibold text-[12px] transition-colors cursor-pointer">
                                                    Tolak Refund
                                                </button>
                                            </form>
                                        </div>
                                    @elseif($rb->refund_status === 'completed')
                                        <div class="flex flex-wrap items-center justify-between gap-3 text-[12px] pt-1">
                                            <div class="text-[#586a60]">
                                                Dikembalikan <strong class="text-[#073f36]">Rp {{ number_format($rb->refund_amount ?? 0, 0, ',', '.') }}</strong>
                                                @if($rb->refund_processed_at)
                                                    pada {{ $rb->refund_processed_at->format('d M Y H:i') }}
                                                @endif
                                                @if($rb->refund_admin_note)
                                                    &bull; Catatan: {{ $rb->refund_admin_note }}
                                                @endif
                                            </div>
                                            @if($rb->refund_proof)
                                                <a href="{{ route('bookings.refund-proof', $rb) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-3 py-1.5 rounded-[8px] bg-[#e8ede2] hover:bg-[#dbe5d2] text-[#073f36] font-semibold text-[12px] transition-colors">
                                                    Lihat Bukti Transfer
                                                </a>
                                            @endif
                                        </div>
                                    @elseif($rb->refund_status === 'rejected')
                                        <p class="text-[12px] text-[#9b2c2c]">
                                            Ditolak{{ $rb->refund_processed_at ? ' pada '.$rb->refund_processed_at->format('d M Y H:i') : '' }}: {{ $rb->refund_admin_note }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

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
                                                @if($b->refund_status)
                                                    @php
                                                        $rTableBadge = match($b->refund_status) {
                                                            'completed' => 'bg-[#e8ede2] text-[#073f36]',
                                                            'rejected' => 'bg-red-50 text-red-700',
                                                            default => 'bg-amber-50 text-[#8b6500]',
                                                        };
                                                        $rTableLabel = match($b->refund_status) {
                                                            'completed' => 'Refund Selesai',
                                                            'rejected' => 'Refund Ditolak',
                                                            default => 'Refund Diproses',
                                                        };
                                                    @endphp
                                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $rTableBadge }}">
                                                        {{ $rTableLabel }}
                                                    </span>
                                                @endif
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
