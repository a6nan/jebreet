<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Moderasi Ulasan - Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36]">

    <div class="min-h-screen flex flex-col lg:flex-row">
        @include('admin.partials.sidebar', ['active' => 'reviews', 'mobileTitle' => 'Moderasi Ulasan'])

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
                        Moderasi Ulasan Pelanggan
                    </h1>
                    <p class="mt-1 text-[13px] sm:text-[14px] text-[#586a60]">
                        Tampilkan atau sembunyikan ulasan pemain yang muncul pada halaman detail venue.
                    </p>
                </div>

                @if(session('status'))
                    <div class="rounded-[14px] bg-[#e8ede2] border border-[#c1dcc9] px-4 py-3 text-[13px] text-[#073f36] font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Summary --}}
                <section class="grid grid-cols-3 gap-3.5">
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Total Ulasan</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#073f36]">{{ $reviews->count() }}</p>
                    </div>
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Tampil</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#073f36]">{{ $reviews->where('is_visible', true)->count() }}</p>
                    </div>
                    <div class="bg-white border border-[#dce4db] rounded-[16px] p-4">
                        <p class="text-[12px] text-[#586a60]">Disembunyikan</p>
                        <p class="mt-1 font-['Poppins',sans-serif] font-bold text-[22px] text-[#586a60]">{{ $reviews->where('is_visible', false)->count() }}</p>
                    </div>
                </section>

                {{-- Reviews List --}}
                <section class="space-y-3">
                    @forelse($reviews as $r)
                        <article class="rounded-[18px] border p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 {{ $r->is_visible ? 'bg-white border-[#dce4db]' : 'bg-[#faf9f4] border-[#dce4db]' }}">
                            <div class="space-y-1.5 min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h2 class="font-['Poppins',sans-serif] font-bold text-[15px] sm:text-[16px] text-[#073f36]">
                                        {{ $r->venue->name }}
                                    </h2>
                                    <span class="font-semibold text-[13px] text-[#8b6500]">
                                        ★ {{ $r->rating }}/5
                                    </span>
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $r->is_visible ? 'bg-[#e6ede3] text-[#073f36]' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $r->is_visible ? 'Tampil' : 'Disembunyikan' }}
                                    </span>
                                </div>

                                <p class="text-[13px] sm:text-[14px] text-[#073c38] leading-[1.5]">
                                    @if($r->comment)
                                        “{{ $r->comment }}”
                                    @else
                                        <span class="italic text-[#586a60]">Tanpa komentar tertulis.</span>
                                    @endif
                                </p>

                                <p class="text-[12px] text-[#586a60]">
                                    Oleh <strong class="text-[#073f36] font-semibold">{{ $r->user->name }}</strong>
                                </p>
                            </div>

                            <form method="POST" action="{{ route('admin.reviews.toggle', $r) }}" class="shrink-0">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="h-[36px] px-4 rounded-[10px] font-semibold text-[12px] transition-colors cursor-pointer {{ $r->is_visible ? 'bg-amber-50 hover:bg-amber-100 text-[#8b6500] border border-amber-200' : 'bg-[#073f36] hover:bg-[#052e27] text-white' }}"
                                >
                                    {{ $r->is_visible ? 'Sembunyikan' : 'Tampilkan' }}
                                </button>
                            </form>
                        </article>
                    @empty
                        <div class="bg-white border border-[#dce4db] rounded-[20px] p-10 text-center text-[#586a60]">
                            Belum ada ulasan pelanggan.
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
