<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Data Pelanggan - Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36]">

    <div class="min-h-screen flex flex-col lg:flex-row">
        @include('admin.partials.sidebar', ['active' => 'customers', 'mobileTitle' => 'Data Pelanggan'])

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
                        Data Pelanggan
                    </h1>
                    <p class="mt-1 text-[13px] sm:text-[14px] text-[#586a60]">
                        Daftar akun pemain terdaftar beserta jumlah reservasi dan status keaktifannya.
                    </p>
                </div>

                {{-- Flash Status --}}
                @if(session('status'))
                    <div class="rounded-[14px] bg-[#e8ede2] border border-[#c1dcc9] px-4 py-3 text-[13px] text-[#073f36] font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Summary --}}
                <section class="grid grid-cols-3 gap-3.5">
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Total Pelanggan</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#073f36]">{{ $customers->count() }}</p>
                    </div>
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Aktif</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#073f36]">{{ $customers->where('is_active', true)->count() }}</p>
                    </div>
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Nonaktif</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-red-700">{{ $customers->where('is_active', false)->count() }}</p>
                    </div>
                </section>

                {{-- Customers Table --}}
                <section class="bg-white border border-[#dce4db] rounded-[20px] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[760px]">
                            <thead>
                                <tr class="bg-[#faf9f4] border-b border-[#dce4db] text-[11px] font-semibold text-[#586a60] uppercase tracking-wider">
                                    <th class="py-3.5 px-5">Nama</th>
                                    <th class="py-3.5 px-5">Email</th>
                                    <th class="py-3.5 px-5">No. HP</th>
                                    <th class="py-3.5 px-5">Total Booking</th>
                                    <th class="py-3.5 px-5">Status</th>
                                    <th class="py-3.5 px-5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#dce4db] text-[13px]">
                                @forelse($customers as $c)
                                    <tr class="hover:bg-[#faf9f4]/60 transition-colors">
                                        <td class="py-3.5 px-5 font-semibold text-[#073f36]">{{ $c->name }}</td>
                                        <td class="py-3.5 px-5 text-[#586a60]">{{ $c->email }}</td>
                                        <td class="py-3.5 px-5 text-[#586a60]">{{ $c->phone ?? '-' }}</td>
                                        <td class="py-3.5 px-5 font-semibold text-[#073f36]">{{ $c->bookings_count }}</td>
                                        <td class="py-3.5 px-5 whitespace-nowrap">
                                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $c->is_active ? 'bg-[#e6ede3] text-[#073f36]' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                                {{ $c->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                            <form method="POST" action="{{ route('admin.customers.toggle', $c) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="h-[34px] px-3.5 rounded-[8px] font-semibold text-[12px] transition-colors cursor-pointer {{ $c->is_active ? 'bg-red-50 hover:bg-red-100 text-red-700' : 'bg-[#073f36] hover:bg-[#052e27] text-white' }}"
                                                >
                                                    {{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-10 px-5 text-center text-[#586a60]">
                                            Belum ada data pelanggan.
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
