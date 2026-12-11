<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Notifikasi Admin - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36]">

    @php
        $unreadCount = $notifications->where('is_read', false)->count();
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">

        {{-- MOBILE TOP BAR --}}
        <header class="lg:hidden sticky top-0 z-40 bg-[#003f36] text-white h-[56px] px-4 flex items-center justify-between drop-shadow-[0px_2px_3px_rgba(0,0,0,0.2)]">
            <div class="flex items-center gap-2.5">
                <button type="button" onclick="toggleAdminSidebar()" aria-label="Buka menu" class="p-1.5 rounded-lg hover:bg-white/10 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                </button>
                <span class="font-['Poppins',sans-serif] font-bold text-[15px] tracking-tight">Notifikasi Admin</span>
            </div>

            <a href="{{ route('home') }}" class="text-[11px] font-medium border border-white/50 rounded-full px-2.5 py-1 hover:bg-white/10">
                Web
            </a>
        </header>

        {{-- MOBILE OVERLAY --}}
        <div id="admin-sidebar-overlay" onclick="toggleAdminSidebar()" class="fixed inset-0 z-40 bg-black/40 hidden lg:hidden"></div>

        {{-- SIDEBAR (#003f36) --}}
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-[260px] bg-[#003f36] text-[#f5f7f2] flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static lg:shrink-0 transition-transform duration-200">
            <div class="p-5 overflow-y-auto">
                {{-- Brand --}}
                <div class="flex items-center justify-between pb-5 border-b border-white/15">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                        <img src="{{ asset('assets/figma/jebreet-logo-white.svg') }}" alt="JEBREET" class="h-[42px] w-auto object-contain -ml-[4px] mt-1">
                        <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-full bg-white/15 text-[#dbe6b7]">Admin</span>
                    </a>
                    <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden text-white/70 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
                </div>

                {{-- Navigation --}}
                <nav class="mt-5 space-y-5 text-[13px]">
                    <div>
                        <p class="px-3 text-[10px] font-semibold uppercase tracking-wider text-[#cbdbcb]/70 mb-1.5">Utama</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-[10px] text-[#d8e7df] hover:bg-white/10 hover:text-white transition-colors">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10Zm10 8h8V11h-8v10ZM3 21h8v-6H3v6Zm10-18v6h8V3h-8Z"/>
                                </svg>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('admin.notifications.index') }}" class="flex items-center justify-between px-3 py-2 rounded-[10px] bg-white/15 text-white font-semibold">
                                <span class="flex items-center gap-2.5">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/>
                                    </svg>
                                    <span>Notifikasi</span>
                                </span>
                                @if($unreadCount > 0)
                                    <span class="px-2 py-0.5 rounded-full bg-[#dbe6b7] text-[#073f36] text-[11px] font-bold">
                                        {{ $unreadCount }} baru
                                    </span>
                                @endif
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="px-3 text-[10px] font-semibold uppercase tracking-wider text-[#cbdbcb]/70 mb-1.5">Operasional</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.bookings.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-[10px] text-[#d8e7df] hover:bg-white/10 hover:text-white transition-colors">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z"/>
                                </svg>
                                <span>Kelola Booking</span>
                            </a>
                            <a href="{{ route('admin.schedules.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-[10px] text-[#d8e7df] hover:bg-white/10 hover:text-white transition-colors">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                                </svg>
                                <span>Jadwal &amp; Blokir Slot</span>
                            </a>
                            <a href="{{ route('admin.venues.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-[10px] text-[#d8e7df] hover:bg-white/10 hover:text-white transition-colors">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                                </svg>
                                <span>Kelola Venue &amp; Lapangan</span>
                            </a>
                            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-[10px] text-[#d8e7df] hover:bg-white/10 hover:text-white transition-colors">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z"/>
                                </svg>
                                <span>Kategori Olahraga</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="px-3 text-[10px] font-semibold uppercase tracking-wider text-[#cbdbcb]/70 mb-1.5">Pengguna &amp; Sistem</p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-[10px] text-[#d8e7df] hover:bg-white/10 hover:text-white transition-colors">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>
                                </svg>
                                <span>Data Pelanggan</span>
                            </a>
                            <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-[10px] text-[#d8e7df] hover:bg-white/10 hover:text-white transition-colors">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/>
                                </svg>
                                <span>Moderasi Ulasan</span>
                            </a>
                            <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-[10px] text-[#d8e7df] hover:bg-white/10 hover:text-white transition-colors">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                </svg>
                                <span>Pengaturan</span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            {{-- Sidebar Footer --}}
            <div class="p-4 border-t border-white/15 space-y-2 text-[13px]">
                <a href="{{ route('home') }}" class="flex items-center justify-between px-3 py-2 rounded-[10px] bg-white/10 hover:bg-white/15 text-white transition-colors">
                    <span>Halaman Depan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                    </svg>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-between px-3 py-2 rounded-[10px] text-[#cbdbcb] hover:bg-white/10 hover:text-white transition-colors cursor-pointer">
                        <span>Keluar</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/>
                        </svg>
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 xl:p-10">
            <div class="max-w-[1120px] mx-auto space-y-6">

                {{-- Back & Header --}}
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-[#073f36] hover:opacity-80 transition-opacity">
                        <img src="{{ asset('assets/figma/explore/23532.svg') }}" alt="" class="w-4 h-4">
                        <span>Dashboard Admin</span>
                    </a>

                    <div class="mt-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h1 class="font-['Poppins',sans-serif] font-bold text-[24px] sm:text-[28px] leading-[1.3] text-[#073f36]">
                                Notifikasi Admin
                            </h1>
                            <p class="mt-1 text-[13px] sm:text-[14px] text-[#586a60]">
                                {{ $unreadCount > 0 ? $unreadCount . ' notifikasi belum dibaca.' : 'Semua notifikasi sudah dibaca.' }}
                            </p>
                        </div>

                        <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center gap-2 h-[42px] px-4 rounded-[11px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white font-semibold text-[13px] cursor-pointer"
                            >
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                </svg>
                                <span>Tandai Semua Sudah Dibaca</span>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Flash Status --}}
                @if(session('status'))
                    <div class="rounded-[14px] bg-[#e8ede2] border border-[#c1dcc9] px-4 py-3 text-[13px] text-[#073f36] font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Notifications List --}}
                <section class="space-y-3">
                    @forelse($notifications as $notification)
                        <article class="rounded-[18px] border p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 transition-colors {{ $notification->is_read ? 'bg-[#faf9f4] border-[#dce4db]' : 'bg-white border-[#073f36]/30 shadow-[0px_4px_12px_0px_rgba(18,62,53,0.06)]' }}">
                            <div class="space-y-1.5 min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    @if(! $notification->is_read)
                                        <span class="w-2 h-2 rounded-full bg-[#073f36] shrink-0" aria-hidden="true"></span>
                                    @endif

                                    <h2 class="font-['Poppins',sans-serif] font-bold text-[15px] sm:text-[16px] text-[#073f36]">
                                        {{ $notification->title }}
                                    </h2>

                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $notification->is_read ? 'bg-[#e8ede2] text-[#586a60]' : 'bg-[#073f36] text-white' }}">
                                        {{ $notification->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                                    </span>
                                </div>

                                <p class="text-[13px] sm:text-[14px] leading-[1.5] {{ $notification->is_read ? 'text-[#586a60]' : 'text-[#073c38]' }}">
                                    {{ $notification->message }}
                                </p>

                                <p class="text-[11px] text-[#586a60]">
                                    {{ $notification->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                @if($notification->link)
                                    <a
                                        href="{{ $notification->link }}"
                                        class="h-[36px] px-3.5 rounded-[10px] bg-[#e6ede3] hover:bg-[#d7e3d3] text-[#073f36] font-semibold text-[12px] inline-flex items-center justify-center transition-colors"
                                    >
                                        Buka
                                    </a>
                                @endif

                                @if(! $notification->is_read)
                                    <form method="POST" action="{{ route('admin.notifications.read', $notification) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="h-[36px] px-3.5 rounded-[10px] bg-[#073f36] hover:bg-[#052e27] text-white font-semibold text-[12px] inline-flex items-center justify-center transition-colors cursor-pointer"
                                        >
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="bg-white border border-[#dce4db] rounded-[20px] p-10 text-center">
                            <p class="font-['Poppins',sans-serif] font-bold text-[16px] text-[#073f36]">
                                Belum ada notifikasi.
                            </p>
                            <p class="mt-1 text-[13px] text-[#586a60]">
                                Notifikasi reservasi dan pembayaran baru akan muncul di sini.
                            </p>
                        </div>
                    @endforelse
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
