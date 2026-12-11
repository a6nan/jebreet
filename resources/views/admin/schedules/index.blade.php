<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Kelola Jadwal &amp; Blokir Slot - Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36]">

    <div class="min-h-screen flex flex-col lg:flex-row">
        @include('admin.partials.sidebar', ['active' => 'schedules', 'mobileTitle' => 'Jadwal & Blokir Slot'])

        {{-- MAIN CONTENT --}}
        <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 xl:p-10">
            <div class="max-w-[1160px] mx-auto space-y-6">

                {{-- Back & Header --}}
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-[#073f36] hover:opacity-80 transition-opacity">
                        <img src="{{ asset('assets/figma/explore/23532.svg') }}" alt="" class="w-4 h-4">
                        <span>Dashboard Admin</span>
                    </a>

                    <h1 class="mt-3 font-['Poppins',sans-serif] font-bold text-[24px] sm:text-[28px] leading-[1.3] text-[#073f36]">
                        Jadwal &amp; Blokir Lapangan
                    </h1>
                    <p class="mt-1 text-[13px] sm:text-[14px] text-[#586a60]">
                        Pantau slot tersedia per jam dan blokir jadwal saat ada perawatan atau acara internal.
                    </p>
                </div>

                {{-- Flash & Validation --}}
                @if(session('status'))
                    <div class="rounded-[14px] bg-[#e8ede2] border border-[#c1dcc9] px-4 py-3 text-[13px] text-[#073f36] font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-[14px] bg-red-50 border border-red-200 px-4 py-3 text-[13px] text-red-700 font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Filter Venue & Tanggal --}}
                <section class="bg-white border border-[#dce4db] rounded-[20px] p-5">
                    <form method="GET" action="{{ route('admin.schedules.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3.5 items-end">
                        <div class="sm:col-span-6">
                            <label class="block font-semibold text-[13px] text-[#073f36] mb-1.5">Venue</label>
                            <select name="venue_id" class="w-full h-[46px] px-3.5 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none">
                                @foreach($venues as $venue)
                                    <option value="{{ $venue->id }}" @selected($selectedVenue?->id === $venue->id)>
                                        {{ $venue->name }} ({{ $venue->city }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-3">
                            <label class="block font-semibold text-[13px] text-[#073f36] mb-1.5">Tanggal</label>
                            <input type="date" name="date" value="{{ $selectedDate }}" required class="w-full h-[46px] px-3.5 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none">
                        </div>

                        <div class="sm:col-span-3">
                            <button type="submit" class="w-full h-[46px] rounded-[12px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white font-semibold text-[14px] cursor-pointer">
                                Tampilkan Jadwal
                            </button>
                        </div>
                    </form>
                </section>

                @if($selectedVenue)
                    {{-- Form Blokir Slot --}}
                    <section class="bg-white border border-[#dce4db] rounded-[20px] p-5">
                        <h2 class="font-['Poppins',sans-serif] font-bold text-[17px] text-[#073f36] mb-3">
                            Blokir Slot Jadwal ({{ $selectedVenue->name }})
                        </h2>

                        <form method="POST" action="{{ route('admin.schedules.blocks.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
                            @csrf
                            <div class="lg:col-span-3">
                                <label class="block font-semibold text-[12px] text-[#073f36] mb-1.5">Lapangan</label>
                                <select name="court_id" required class="w-full h-[44px] px-3 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] text-[#073f36] focus:outline-none">
                                    @foreach($selectedVenue->courts as $court)
                                        <option value="{{ $court->id }}">{{ $court->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="lg:col-span-2">
                                <label class="block font-semibold text-[12px] text-[#073f36] mb-1.5">Tanggal</label>
                                <input type="date" name="block_date" value="{{ $selectedDate }}" required class="w-full h-[44px] px-3 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] text-[#073f36] focus:outline-none">
                            </div>

                            <div class="lg:col-span-2">
                                <label class="block font-semibold text-[12px] text-[#073f36] mb-1.5">Mulai</label>
                                <input type="time" name="start_time" value="08:00" required class="w-full h-[44px] px-3 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] text-[#073f36] focus:outline-none">
                            </div>

                            <div class="lg:col-span-2">
                                <label class="block font-semibold text-[12px] text-[#073f36] mb-1.5">Selesai</label>
                                <input type="time" name="end_time" value="10:00" required class="w-full h-[44px] px-3 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] text-[#073f36] focus:outline-none">
                            </div>

                            <div class="lg:col-span-3 flex gap-2">
                                <div class="flex-1">
                                    <label class="block font-semibold text-[12px] text-[#073f36] mb-1.5">Alasan</label>
                                    <input type="text" name="reason" placeholder="Maintenance" class="w-full h-[44px] px-3 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] text-[#073f36] focus:outline-none">
                                </div>
                                <button type="submit" class="self-end h-[44px] px-4 rounded-[10px] bg-[#073f36] hover:bg-[#052e27] text-white font-semibold text-[13px] whitespace-nowrap cursor-pointer">
                                    Blokir Slot
                                </button>
                            </div>
                        </form>
                    </section>

                    {{-- Daftar Blokir Aktif --}}
                    @if($blocks->isNotEmpty())
                        <section class="bg-[#faf9f4] border border-[#dce4db] rounded-[20px] p-5">
                            <h2 class="font-['Poppins',sans-serif] font-bold text-[16px] text-[#073f36] mb-3">
                                Daftar Blokir Aktif Tanggal {{ $selectedDate }}
                            </h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($blocks as $blk)
                                    <div class="bg-white border border-[#dce4db] rounded-[12px] px-4 py-3 flex items-center justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-[13px] text-[#073f36] truncate">{{ $blk->court->name }}</p>
                                            <p class="text-[12px] text-[#586a60]">
                                                {{ substr($blk->start_time, 0, 5) }} - {{ substr($blk->end_time, 0, 5) }} &bull; {{ $blk->reason ?: 'Tanpa alasan' }}
                                            </p>
                                        </div>
                                        <form method="POST" action="{{ route('admin.schedules.blocks.destroy', $blk) }}" class="shrink-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="h-[32px] px-3 rounded-[8px] bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-[12px] transition-colors cursor-pointer">
                                                Buka Blokir
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    {{-- Matriks Jadwal Per Lapangan --}}
                    <section class="space-y-5">
                        <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] sm:text-[20px] text-[#073f36]">
                            Jadwal Lapangan - {{ $selectedDate }}
                        </h2>

                        @forelse($matrix as $row)
                            <div class="bg-white border border-[#dce4db] rounded-[20px] overflow-hidden">
                                <div class="bg-[#faf9f4] px-5 py-3.5 border-b border-[#dce4db] flex items-center justify-between gap-3">
                                    <h3 class="font-['Poppins',sans-serif] font-bold text-[15px] sm:text-[16px] text-[#073f36]">
                                        {{ $row['court']->name }}
                                    </h3>
                                    <span class="text-[11px] font-semibold px-3 py-1 rounded-full bg-[#e6ede3] text-[#073f36]">
                                        {{ ucfirst(str_replace('_', ' ', $row['court']->sport_type)) }}
                                    </span>
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse min-w-[540px]">
                                        <thead>
                                            <tr class="border-b border-[#dce4db] text-[11px] font-semibold text-[#586a60] uppercase tracking-wider">
                                                <th class="py-3 px-5">Jam</th>
                                                <th class="py-3 px-5">Status</th>
                                                <th class="py-3 px-5">Keterangan</th>
                                                <th class="py-3 px-5 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#dce4db]/70 text-[13px]">
                                            @foreach($row['slots'] as $slot)
                                                @php
                                                    $statusPill = match($slot['status']) {
                                                        'booked' => 'bg-[#073f36] text-white',
                                                        'blocked' => 'bg-red-50 text-red-700 border border-red-200',
                                                        default => 'bg-[#e6ede3] text-[#073f36]',
                                                    };
                                                    $statusLabel = match($slot['status']) {
                                                        'booked' => 'Dipesan',
                                                        'blocked' => 'Diblokir',
                                                        default => 'Tersedia',
                                                    };
                                                @endphp
                                                <tr class="hover:bg-[#faf9f4]/60">
                                                    <td class="py-2.5 px-5 font-semibold text-[#073f36] whitespace-nowrap">
                                                        {{ $slot['label'] }}
                                                    </td>
                                                    <td class="py-2.5 px-5 whitespace-nowrap">
                                                        <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $statusPill }}">
                                                            {{ $statusLabel }}
                                                        </span>
                                                    </td>
                                                    <td class="py-2.5 px-5 text-[#586a60]">
                                                        @if($slot['status'] === 'booked' && $slot['booking'])
                                                            <span class="text-[#073f36] font-medium">
                                                                Booking {{ $slot['booking']->booking_code }} ({{ $slot['booking']->customer_name }})
                                                            </span>
                                                        @elseif($slot['status'] === 'blocked' && $slot['block'])
                                                            <span class="text-red-700">
                                                                Diblokir: {{ $slot['block']->reason ?: 'Tanpa keterangan' }}
                                                            </span>
                                                        @else
                                                            Tersedia
                                                        @endif
                                                    </td>
                                                    <td class="py-2.5 px-5 text-right whitespace-nowrap">
                                                        @if($slot['status'] === 'blocked' && $slot['block'])
                                                            <form method="POST" action="{{ route('admin.schedules.blocks.destroy', $slot['block']) }}" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="h-[30px] px-3 rounded-[8px] bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-[12px] transition-colors cursor-pointer">
                                                                    Buka Blokir
                                                                </button>
                                                            </form>
                                                        @else
                                                            <span class="text-[#586a60]">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white border border-[#dce4db] rounded-[20px] p-8 text-center text-[#586a60]">
                                Belum ada lapangan pada venue ini.
                            </div>
                        @endforelse
                    </section>
                @else
                    <div class="bg-white border border-[#dce4db] rounded-[20px] p-10 text-center text-[#586a60]">
                        Belum ada venue terdaftar.
                    </div>
                @endif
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
