<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Kelola Kategori Olahraga - Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36]">

    <div class="min-h-screen flex flex-col lg:flex-row">
        @include('admin.partials.sidebar', ['active' => 'categories', 'mobileTitle' => 'Kategori Olahraga'])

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
                        Kelola Kategori Olahraga
                    </h1>
                    <p class="mt-1 text-[13px] sm:text-[14px] text-[#586a60]">
                        Atur daftar cabang olahraga yang tersedia di Jebreet.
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

                {{-- Tambah Kategori Baru --}}
                <section class="bg-white border border-[#dce4db] rounded-[20px] p-5">
                    <h2 class="font-['Poppins',sans-serif] font-bold text-[17px] text-[#073f36] mb-4">
                        Tambah Kategori Baru
                    </h2>

                    <form method="POST" action="{{ route('admin.categories.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
                        @csrf
                        <div class="lg:col-span-3">
                            <label class="block font-semibold text-[12px] text-[#073f36] mb-1">Nama Kategori</label>
                            <input type="text" name="name" placeholder="Contoh: Futsal" value="{{ old('name') }}" required class="w-full h-[42px] px-3 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] focus:outline-none">
                        </div>

                        <div class="lg:col-span-3">
                            <label class="block font-semibold text-[12px] text-[#073f36] mb-1">Slug (Opsional)</label>
                            <input type="text" name="slug" placeholder="Otomatis jika kosong" value="{{ old('slug') }}" class="w-full h-[42px] px-3 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] focus:outline-none">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block font-semibold text-[12px] text-[#073f36] mb-1">Ikon</label>
                            <input type="text" name="icon" placeholder="Ikon (opsional)" value="{{ old('icon') }}" class="w-full h-[42px] px-3 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[10px] text-[13px] focus:outline-none">
                        </div>

                        <div class="lg:col-span-2 flex items-center h-[42px]">
                            <label class="inline-flex items-center gap-2 text-[13px] font-medium text-[#073f36] cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 accent-[#073f36]">
                                <span>Aktif</span>
                            </label>
                        </div>

                        <div class="lg:col-span-2">
                            <button type="submit" class="w-full h-[42px] rounded-[10px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white font-semibold text-[13px] cursor-pointer">
                                Tambah Kategori
                            </button>
                        </div>
                    </form>
                </section>

                {{-- Daftar Kategori --}}
                <section class="bg-white border border-[#dce4db] rounded-[20px] overflow-hidden">
                    <div class="px-5 py-4 bg-[#faf9f4] border-b border-[#dce4db] flex items-center justify-between">
                        <h2 class="font-['Poppins',sans-serif] font-bold text-[16px] text-[#073f36]">
                            Daftar Kategori ({{ $categories->count() }})
                        </h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[920px]">
                            <thead>
                                <tr class="bg-[#faf9f4]/60 border-b border-[#dce4db] text-[11px] font-semibold text-[#586a60] uppercase tracking-wider">
                                    <th class="py-3 px-4">ID</th>
                                    <th class="py-3 px-4">Nama</th>
                                    <th class="py-3 px-4">Slug</th>
                                    <th class="py-3 px-4">Icon</th>
                                    <th class="py-3 px-4">Lapangan</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Edit</th>
                                    <th class="py-3 px-4 text-right">Hapus</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#dce4db] text-[13px]">
                                @forelse($categories as $category)
                                    <tr class="hover:bg-[#faf9f4]/60 transition-colors">
                                        <td class="py-3.5 px-4 font-semibold text-[#586a60]">#{{ $category->id }}</td>
                                        <td class="py-3.5 px-4 font-semibold text-[#073f36]">{{ $category->name }}</td>
                                        <td class="py-3.5 px-4 text-[#586a60]">
                                            <code class="px-2 py-0.5 rounded bg-[#f7f6f0] border border-[#dce4db] text-[12px]">{{ $category->slug }}</code>
                                        </td>
                                        <td class="py-3.5 px-4 text-[#586a60]">{{ $category->icon ?? '-' }}</td>
                                        <td class="py-3.5 px-4 font-semibold text-[#073f36]">{{ $category->courts_count }}</td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $category->is_active ? 'bg-[#e6ede3] text-[#073f36]' : 'bg-slate-200 text-slate-600' }}">
                                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex flex-wrap items-center gap-1.5">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="name" value="{{ $category->name }}" required class="w-[120px] h-[34px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px]">
                                                <input type="text" name="slug" value="{{ $category->slug }}" required class="w-[110px] h-[34px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px]">
                                                <input type="text" name="icon" value="{{ $category->icon }}" placeholder="Icon" class="w-[80px] h-[34px] px-2.5 bg-white border border-[#dce4db] rounded-[8px] text-[12px]">
                                                <label class="inline-flex items-center gap-1 text-[12px] px-1 cursor-pointer">
                                                    <input type="checkbox" name="is_active" value="1" @checked($category->is_active) class="w-3.5 h-3.5 accent-[#073f36]">
                                                    <span>Aktif</span>
                                                </label>
                                                <button type="submit" class="h-[34px] px-3 rounded-[8px] bg-[#073f36] hover:bg-[#052e27] text-white font-semibold text-[12px] transition-colors cursor-pointer">
                                                    Simpan
                                                </button>
                                            </form>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="h-[34px] px-3 rounded-[8px] bg-red-50 hover:bg-red-100 text-red-700 font-semibold text-[12px] transition-colors cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-8 px-4 text-center text-[#586a60]">
                                            Belum ada kategori olahraga.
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
