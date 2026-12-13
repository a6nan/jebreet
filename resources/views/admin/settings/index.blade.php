<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=2">
    <title>Pengaturan Profil Admin - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#073f36]">

    <div class="min-h-screen flex flex-col lg:flex-row">
        @include('admin.partials.sidebar', ['active' => 'settings', 'mobileTitle' => 'Pengaturan'])

        {{-- MAIN CONTENT --}}
        <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 xl:p-10">
            <div class="max-w-[820px] mx-auto space-y-6">

                {{-- Back & Header --}}
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-[#073f36] hover:opacity-80 transition-opacity">
                        <img src="{{ asset('assets/figma/explore/23532.svg') }}" alt="" class="w-4 h-4">
                        <span>Dashboard Admin</span>
                    </a>

                    <h1 class="mt-3 font-['Poppins',sans-serif] font-bold text-[24px] sm:text-[28px] leading-[1.3] text-[#073f36]">
                        Pengaturan Profil &amp; Password Admin
                    </h1>
                    <p class="mt-1 text-[13px] sm:text-[14px] text-[#586a60]">
                        Perbarui profil admin dan password akun.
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
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Settings Form --}}
                <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Profil Admin --}}
                    <section class="bg-white border border-[#dce4db] rounded-[20px] p-5 sm:p-6 space-y-4">
                        <div class="pb-3 border-b border-[#dce4db]">
                            <h2 class="font-['Poppins',sans-serif] font-bold text-[17px] text-[#073f36]">
                                Profil Admin
                            </h2>
                            <p class="text-[12px] text-[#586a60] mt-0.5">
                                Email akun: <strong class="text-[#073f36]">{{ $admin->email }}</strong>
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-1.5">Nama Lengkap</label>
                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name', $admin->name) }}"
                                    required
                                    class="w-full h-[46px] px-3.5 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-1.5">No. HP</label>
                                <input
                                    type="text"
                                    name="phone"
                                    value="{{ old('phone', $admin->phone) }}"
                                    placeholder="08xxxxxxxxxx"
                                    class="w-full h-[46px] px-3.5 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                                >
                            </div>
                        </div>
                    </section>

                    {{-- Ganti Password --}}
                    <section class="bg-white border border-[#dce4db] rounded-[20px] p-5 sm:p-6 space-y-4">
                        <div class="pb-3 border-b border-[#dce4db]">
                            <h2 class="font-['Poppins',sans-serif] font-bold text-[17px] text-[#073f36]">
                                Ganti Password (Opsional)
                            </h2>
                            <p class="text-[12px] text-[#586a60] mt-0.5">
                                Kosongkan bagian ini jika tidak ingin mengubah password saat ini.
                            </p>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block font-semibold text-[13px] text-[#073f36] mb-1.5">Password Saat Ini</label>
                                <input
                                    type="password"
                                    name="current_password"
                                    autocomplete="current-password"
                                    class="w-full h-[46px] px-3.5 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                                >
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-semibold text-[13px] text-[#073f36] mb-1.5">Password Baru</label>
                                    <input
                                        type="password"
                                        name="new_password"
                                        autocomplete="new-password"
                                        class="w-full h-[46px] px-3.5 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                                    >
                                </div>

                                <div>
                                    <label class="block font-semibold text-[13px] text-[#073f36] mb-1.5">Konfirmasi Password Baru</label>
                                    <input
                                        type="password"
                                        name="new_password_confirmation"
                                        autocomplete="new-password"
                                        class="w-full h-[46px] px-3.5 bg-white border border-[#dce4db] focus:border-[#073f36] rounded-[12px] text-[14px] text-[#073f36] focus:outline-none"
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button
                                type="submit"
                                class="h-[46px] px-6 rounded-[12px] bg-[#073f36] hover:bg-[#052e27] transition-colors text-white font-semibold text-[14px] cursor-pointer"
                            >
                                Simpan Pengaturan
                            </button>
                        </div>
                    </section>
                </form>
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
