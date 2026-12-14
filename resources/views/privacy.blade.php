<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#111513] overflow-x-hidden flex flex-col">

    {{-- 1. NAVBAR (#003f36) --}}
    @include('partials.public-navbar', ['active' => 'privacy'])

    {{-- 2. BANNER --}}
    <section class="w-full overflow-hidden bg-[#003f36]">
        <img
            src="{{ asset('assets/figma/privacy/banner.webp') }}"
            alt="Kebijakan Privasi Jebreet"
            class="w-full aspect-[1440/432] min-h-[160px] object-cover object-center block"
        >
    </section>

    {{-- 3. ISI KEBIJAKAN PRIVASI --}}
    <main class="flex-1 w-full max-w-[966px] mx-auto px-[20px] md:px-[32px] py-[32px] md:py-[52px]">
        <article class="text-[15px] md:text-[16px] leading-[26px] md:leading-[28px] text-black text-justify space-y-[22px]">
            <header class="space-y-[14px]">
                <h1 class="font-['Poppins',sans-serif] font-bold text-[22px] md:text-[28px] leading-[1.3] text-[#073f36] text-left">
                    KEBIJAKAN PRIVASI JEBREET
                </h1>

                <p>
                    <strong>JEBREET</strong> menghargai privasi dan keamanan setiap pengguna. Kebijakan Privasi ini menjelaskan bagaimana <strong>JEBREET</strong> mengumpulkan, menggunakan, menyimpan, dan melindungi informasi pribadi pengguna ketika mengakses website serta menggunakan layanan yang tersedia.
                </p>

                <p>
                    Dengan menggunakan website <strong>JEBREET</strong>, pengguna dianggap telah membaca dan memahami Kebijakan Privasi ini.
                </p>
            </header>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    1. Informasi yang Kami Kumpulkan
                </h2>
                <p>
                    Dalam menyediakan layanan pencarian dan pemesanan venue olahraga, <strong>JEBREET</strong> dapat mengumpulkan informasi pribadi yang diberikan pengguna ketika melakukan pendaftaran, masuk ke akun, maupun menggunakan fitur website. Informasi tersebut dapat berupa nama lengkap, alamat email, nomor telepon, serta informasi lain yang diperlukan untuk mengelola akun.
                </p>
                <p>
                    Selain itu, <strong>JEBREET</strong> dapat mengumpulkan informasi terkait aktivitas pemesanan, seperti jenis olahraga yang dipilih, venue tujuan, tanggal dan waktu booking, riwayat transaksi, serta status pembayaran. Informasi teknis seperti jenis perangkat, browser, dan aktivitas penggunaan website juga dapat tercatat untuk mendukung keamanan serta pengembangan layanan.
                </p>
            </section>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    2. Penggunaan Informasi Pengguna
                </h2>
                <p>
                    Informasi yang dikumpulkan digunakan untuk mendukung operasional dan meningkatkan kualitas layanan <strong>JEBREET</strong>. Penggunaan informasi tersebut mencakup proses pendaftaran dan pengelolaan akun, pencarian venue, pemrosesan pemesanan, pengelolaan pembayaran, serta penyampaian informasi mengenai status booking kepada pengguna.
                </p>
                <p>
                    Informasi pengguna juga dapat digunakan untuk menangani pertanyaan atau keluhan, memberikan bantuan terkait transaksi, mencegah penyalahgunaan platform, serta mengevaluasi pengalaman pengguna agar layanan <strong>JEBREET</strong> dapat terus dikembangkan.
                </p>
            </section>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    3. Penggunaan Informasi kepada Pihak Ketiga
                </h2>
                <p>
                    <strong>JEBREET</strong> tidak menjual informasi pribadi pengguna kepada pihak lain. Namun, dalam menjalankan layanan, terdapat kondisi ketika informasi tertentu perlu dibagikan kepada pihak ketiga yang berkaitan dengan proses operasional.
                </p>
                <p>
                    Sebagai contoh, informasi pemesanan dapat diteruskan kepada penyedia venue untuk membantu proses konfirmasi dan persiapan fasilitas. Informasi transaksi juga dapat diproses oleh penyedia layanan pembayaran apabila <strong>JEBREET</strong> menggunakan layanan pembayaran pihak ketiga.
                </p>
                <p>
                    Pembagian informasi dilakukan sebatas kebutuhan penyediaan layanan, pemenuhan kewajiban hukum, atau kepentingan lain yang memiliki dasar pemrosesan sesuai peraturan yang berlaku.
                </p>
            </section>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    4. Keamanan dan Penyimpanan Data
                </h2>
                <p>
                    <strong>JEBREET</strong> berupaya menjaga keamanan informasi pribadi pengguna melalui penerapan langkah-langkah perlindungan yang sesuai, termasuk pembatasan akses terhadap data dan pengamanan sistem website.
                </p>
                <p>
                    Informasi pengguna disimpan selama masih diperlukan untuk menyediakan layanan, mengelola transaksi, menangani kendala, atau memenuhi kewajiban hukum. Apabila informasi tersebut sudah tidak diperlukan, <strong>JEBREET</strong> akan melakukan penghapusan atau pemusnahan sesuai ketentuan yang berlaku.
                </p>
                <p>
                    Meskipun berbagai upaya perlindungan diterapkan, pengguna perlu memahami bahwa penyimpanan dan pengiriman informasi melalui internet tetap memiliki risiko keamanan.
                </p>
            </section>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    5. Hak dan Kendali Pengguna atas Data Pribadi
                </h2>
                <p>
                    <strong>JEBREET</strong> menghormati hak pengguna untuk mengetahui dan mengendalikan informasi pribadi yang berkaitan dengan akun mereka. Pengguna dapat memperbarui informasi akun apabila terdapat perubahan atau kesalahan data.
                </p>
                <p>
                    Pengguna juga dapat mengajukan permintaan untuk mengakses, memperbaiki, atau menghapus informasi pribadi sesuai dengan ketentuan yang berlaku. Apabila pengguna ingin menarik persetujuan atas pemrosesan data yang didasarkan pada persetujuan, permintaan tersebut dapat disampaikan melalui kontak resmi <strong>JEBREET</strong> dengan memperhatikan konsekuensi terhadap layanan.
                </p>
                <p>
                    Untuk menjaga keamanan informasi, <strong>JEBREET</strong> dapat melakukan verifikasi identitas sebelum memproses permintaan tersebut.
                </p>
            </section>
        </article>
    </main>

    {{-- 4. FOOTER --}}
    @include('partials.public-footer')

</body>
</html>
