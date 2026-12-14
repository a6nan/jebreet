<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat &amp; Ketentuan - JEBREET!</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f6f0] min-h-screen antialiased font-['Inter',sans-serif] text-[#111513] overflow-x-hidden flex flex-col">

    {{-- 1. NAVBAR (#003f36) --}}
    @include('partials.public-navbar', ['active' => 'terms'])

    {{-- 2. BANNER --}}
    <section class="w-full overflow-hidden bg-[#003f36]">
        <img
            src="{{ asset('assets/figma/terms/banner.webp') }}"
            alt="Syarat &amp; Ketentuan Jebreet"
            class="w-full aspect-[1440/432] min-h-[160px] object-cover object-center block"
        >
    </section>

    {{-- 3. ISI SYARAT & KETENTUAN --}}
    <main class="flex-1 w-full max-w-[966px] mx-auto px-[20px] md:px-[32px] py-[32px] md:py-[52px]">
        <article class="text-[15px] md:text-[16px] leading-[26px] md:leading-[28px] text-black text-justify space-y-[22px]">
            <header class="space-y-[14px]">
                <h1 class="font-['Poppins',sans-serif] font-bold text-[22px] md:text-[28px] leading-[1.3] text-[#073f36] text-left">
                    SYARAT &amp; KETENTUAN PENGGUNAAN JEBREET
                </h1>

                <p>
                    <strong>JEBREET</strong> merupakan platform berbasis website yang menyediakan layanan pencarian dan pemesanan venue olahraga secara online. Melalui <strong>JEBREET</strong>, pengguna dapat menemukan berbagai pilihan venue olahraga, melihat informasi fasilitas, memilih jadwal yang tersedia, serta melakukan pemesanan sesuai dengan kebutuhan.
                </p>

                <p>
                    Syarat dan Ketentuan ini mengatur penggunaan website dan seluruh layanan yang tersedia di dalam platform <strong>JEBREET</strong>. Dengan mengakses, mendaftar, atau menggunakan layanan <strong>JEBREET</strong>, pengguna dianggap telah membaca, memahami, dan menyetujui seluruh ketentuan yang berlaku.
                </p>
            </header>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    1. Definisi dan Ketentuan Umum
                </h2>
                <p>Dalam Syarat dan Ketentuan ini, istilah berikut memiliki arti:</p>
                <ol class="list-decimal pl-[22px] space-y-[4px]">
                    <li><strong>JEBREET</strong> adalah platform website yang menyediakan layanan pencarian dan pemesanan venue olahraga.</li>
                    <li>Pengguna adalah setiap individu yang mengakses, mendaftar, atau menggunakan layanan <strong>JEBREET</strong>.</li>
                    <li>Venue adalah tempat atau fasilitas olahraga yang didaftarkan dan ditampilkan pada platform <strong>JEBREET</strong> oleh pihak penyedia venue.</li>
                    <li>Penyedia Venue adalah pihak yang memiliki atau mengelola fasilitas olahraga dan menyediakan layanan pemesanan melalui <strong>JEBREET</strong>.</li>
                    <li>Booking adalah proses pemesanan venue yang dilakukan pengguna melalui platform <strong>JEBREET</strong>.</li>
                    <li>Jadwal adalah tanggal, waktu, dan durasi penggunaan venue yang dipilih pengguna.</li>
                </ol>
            </section>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    2. Akun Pengguna
                </h2>
                <p>
                    Untuk menggunakan fitur tertentu pada <strong>JEBREET</strong>, pengguna dapat diwajibkan membuat akun terlebih dahulu.
                </p>
                <p>Pengguna yang melakukan pendaftaran wajib:</p>
                <ol class="list-decimal pl-[22px] space-y-[4px]">
                    <li>Memberikan informasi identitas yang benar, lengkap, dan sesuai dengan keadaan sebenarnya.</li>
                    <li>Menggunakan alamat email atau informasi kontak yang aktif.</li>
                    <li>Menjaga kerahasiaan kata sandi dan informasi login.</li>
                    <li>Tidak memberikan akses akun kepada pihak lain tanpa izin.</li>
                    <li>Memperbarui informasi akun apabila terdapat perubahan data.</li>
                </ol>
                <p>
                    Setiap aktivitas yang dilakukan melalui akun pengguna menjadi tanggung jawab pemilik akun sepanjang aktivitas tersebut dilakukan melalui akses akun yang berada dalam penguasaannya.
                </p>
                <p>
                    <strong>JEBREET</strong> berhak melakukan pembatasan atau penangguhan akun apabila ditemukan indikasi penggunaan akun yang tidak wajar, penipuan, atau pelanggaran terhadap Syarat dan Ketentuan ini.
                </p>
            </section>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    3. Fitur dan Pemesanan Venue
                </h2>
                <p>
                    <strong>JEBREET</strong> menyediakan fitur pencarian dan pemesanan berbagai jenis venue olahraga, termasuk namun tidak terbatas pada:
                </p>
                <ul class="list-disc pl-[22px] space-y-[2px]">
                    <li>Futsal</li>
                    <li>Badminton</li>
                    <li>Basket</li>
                    <li>Tenis</li>
                    <li>Padel</li>
                    <li>Cabang olahraga lainnya yang tersedia pada platform.</li>
                </ul>
                <p>Melalui fitur pemesanan, pengguna dapat:</p>
                <ol class="list-decimal pl-[22px] space-y-[4px]">
                    <li>Memilih jenis olahraga yang diinginkan.</li>
                    <li>Melihat daftar venue yang tersedia.</li>
                    <li>Melihat informasi lokasi, fasilitas, foto, dan harga venue.</li>
                    <li>Memilih tanggal serta slot waktu yang tersedia.</li>
                    <li>Memilih lapangan sesuai dengan pilihan yang disediakan venue.</li>
                    <li>Melihat rincian biaya sebelum melakukan pembayaran.</li>
                    <li>Menyelesaikan proses pemesanan melalui metode yang tersedia.</li>
                </ol>
                <p>Ketentuan Pemesanan:</p>
                <ol class="list-decimal pl-[22px] space-y-[4px]">
                    <li>Pengguna wajib memastikan bahwa venue, tanggal, waktu, dan lapangan yang dipilih sudah sesuai sebelum menyelesaikan pemesanan.</li>
                    <li>Ketersediaan jadwal mengikuti informasi yang diberikan oleh penyedia venue.</li>
                    <li>Pemesanan hanya dapat diproses apabila slot waktu yang dipilih masih tersedia.</li>
                    <li>Booking dianggap berhasil setelah pengguna memenuhi persyaratan pemesanan dan pembayaran yang berlaku.</li>
                    <li>Pengguna wajib datang dan menggunakan fasilitas sesuai dengan jadwal yang telah dipesan.</li>
                    <li>Pengguna wajib mengikuti peraturan dan ketentuan penggunaan fasilitas yang ditetapkan oleh penyedia venue.</li>
                </ol>
            </section>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    4. Harga dan Pembayaran
                </h2>
                <p>
                    Harga yang ditampilkan pada halaman venue merupakan informasi biaya penggunaan fasilitas yang diberikan oleh penyedia venue melalui platform <strong>JEBREET</strong>.
                </p>
                <p>Ketentuan pembayaran meliputi:</p>
                <ol class="list-decimal pl-[22px] space-y-[4px]">
                    <li>Pengguna wajib memeriksa rincian harga sebelum menyelesaikan transaksi.</li>
                    <li>Total pembayaran dapat mencakup biaya sewa lapangan, produk tambahan, potongan voucher, serta biaya lain apabila berlaku.</li>
                    <li>Pembayaran dilakukan menggunakan metode yang tersedia pada platform <strong>JEBREET</strong>.</li>
                    <li>Pengguna wajib memastikan bahwa pembayaran dilakukan sesuai dengan nominal dan instruksi transaksi.</li>
                    <li>Status pembayaran dapat dilihat melalui halaman riwayat atau detail pemesanan pengguna.</li>
                    <li>Pengguna wajib menyimpan bukti pembayaran apabila diperlukan untuk proses verifikasi.</li>
                </ol>
                <p>
                    Apabila terjadi kendala pembayaran, pengguna dapat menghubungi pihak bantuan <strong>JEBREET</strong> dengan menyertakan informasi transaksi yang relevan.
                </p>
                <p>
                    <strong>JEBREET</strong> tidak bertanggung jawab atas kesalahan pembayaran yang disebabkan oleh kelalaian pengguna dalam memasukkan informasi transaksi, sepanjang kesalahan tersebut bukan disebabkan oleh sistem <strong>JEBREET</strong>.
                </p>
            </section>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    5. Pembatalan, Reschedule, dan Refund
                </h2>
                <p>
                    Ketentuan pembatalan, perubahan jadwal (reschedule), dan pengembalian dana (refund) mengikuti kebijakan yang ditetapkan oleh masing-masing penyedia venue.
                </p>

                <div class="space-y-[4px]">
                    <h3 class="font-bold text-[15px] md:text-[16px]">A. Pembatalan Booking</h3>
                    <ol class="list-decimal pl-[22px] space-y-[4px]">
                        <li>Pengguna dapat mengajukan pembatalan sesuai dengan ketentuan pembatalan yang berlaku pada venue.</li>
                        <li>Permintaan pembatalan harus dilakukan melalui fitur atau prosedur yang tersedia pada platform.</li>
                        <li>Pengajuan pembatalan tidak secara otomatis menjamin pengembalian dana.</li>
                        <li>Ketentuan biaya pembatalan atau pengembalian dana mengikuti kebijakan venue yang ditampilkan sebelum transaksi diselesaikan.</li>
                    </ol>
                </div>

                <div class="space-y-[4px]">
                    <h3 class="font-bold text-[15px] md:text-[16px]">B. Perubahan Jadwal (Reschedule)</h3>
                    <ol class="list-decimal pl-[22px] space-y-[4px]">
                        <li>Pengguna dapat mengajukan perubahan jadwal apabila fitur tersebut tersedia dan diizinkan oleh kebijakan venue.</li>
                        <li>Perubahan jadwal bergantung pada ketersediaan slot waktu pengganti.</li>
                        <li>Pengguna dapat dikenakan biaya tambahan apabila terdapat perbedaan harga antara jadwal awal dan jadwal pengganti.</li>
                        <li>Permintaan perubahan jadwal dapat ditolak apabila tidak memenuhi ketentuan venue.</li>
                    </ol>
                </div>

                <div class="space-y-[4px]">
                    <h3 class="font-bold text-[15px] md:text-[16px]">C. Pengembalian Dana (Refund)</h3>
                    <ol class="list-decimal pl-[22px] space-y-[4px]">
                        <li>Pengajuan refund mengikuti kebijakan yang berlaku pada masing-masing venue.</li>
                        <li>Pengguna dapat mengajukan permintaan refund apabila memenuhi persyaratan yang telah ditentukan.</li>
                        <li>Proses dan waktu pengembalian dana mengikuti prosedur pembayaran serta ketentuan yang berlaku.</li>
                        <li>Pengguna dapat diminta memberikan bukti transaksi atau informasi tambahan untuk mendukung proses pemeriksaan refund.</li>
                    </ol>
                </div>

                <p>
                    Pengguna disarankan membaca kebijakan pembatalan dan refund pada halaman detail venue sebelum menyelesaikan pemesanan.
                </p>
            </section>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    6. Tanggung Jawab dan Kewajiban Pengguna
                </h2>
                <p>
                    Setiap pengguna wajib menggunakan layanan <strong>JEBREET</strong> secara bertanggung jawab dan tidak melakukan tindakan yang dapat merugikan pihak lain.
                </p>
                <p class="font-bold">Pengguna dilarang:</p>
                <ol class="list-decimal pl-[22px] space-y-[4px]">
                    <li>Memberikan informasi palsu atau menggunakan identitas orang lain tanpa izin.</li>
                    <li>Melakukan pemesanan palsu atau menggunakan platform untuk tujuan penipuan.</li>
                    <li>Menyalahgunakan voucher, promo, atau fitur lain yang tersedia.</li>
                    <li>Mengganggu, merusak, atau mencoba mengakses sistem <strong>JEBREET</strong> tanpa izin.</li>
                    <li>Mengunggah atau menyebarkan konten yang mengandung unsur penghinaan, ancaman, diskriminasi, atau melanggar hukum.</li>
                    <li>Melakukan tindakan yang mengganggu kenyamanan pengguna lain maupun penyedia venue.</li>
                </ol>
                <p class="font-bold">Pengguna juga bertanggung jawab untuk:</p>
                <ol class="list-decimal pl-[22px] space-y-[4px]">
                    <li>Mematuhi peraturan penggunaan fasilitas pada masing-masing venue.</li>
                    <li>Menjaga kebersihan dan kondisi fasilitas yang digunakan.</li>
                    <li>Menggunakan perlengkapan olahraga sesuai dengan fungsinya.</li>
                    <li>Menghormati penyedia venue dan pengguna lainnya.</li>
                    <li>Bertanggung jawab atas barang pribadi yang dibawa selama melakukan aktivitas olahraga.</li>
                </ol>
            </section>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    7. Hak Kekayaan Intelektual
                </h2>
                <p>
                    Seluruh elemen yang terdapat pada platform <strong>JEBREET</strong>, termasuk namun tidak terbatas pada nama, logo, desain antarmuka, ilustrasi, gambar, teks, ikon, dan kode program merupakan bagian dari kekayaan intelektual <strong>JEBREET</strong> atau pihak yang memberikan izin penggunaannya.
                </p>
                <p>Pengguna tidak diperkenankan untuk:</p>
                <ol class="list-decimal pl-[22px] space-y-[4px]">
                    <li>Menyalin atau menggandakan materi platform untuk kepentingan komersial tanpa izin.</li>
                    <li>Mengubah atau mendistribusikan elemen desain dan konten <strong>JEBREET</strong> tanpa persetujuan.</li>
                    <li>Menggunakan nama atau logo JEBREET untuk tujuan yang dapat menimbulkan kesalahpahaman atau merugikan pihak <strong>JEBREET</strong>.</li>
                    <li>Menggunakan materi yang dilindungi hak cipta tanpa izin dari pemiliknya.</li>
                </ol>
                <p>
                    Penggunaan materi yang terdapat pada platform <strong>JEBREET</strong> harus tetap memperhatikan hak kekayaan intelektual pihak terkait.
                </p>
            </section>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    8. Informasi Venue dan Tanggung Jawab Layanan
                </h2>
                <p>
                    Informasi mengenai venue, termasuk foto, fasilitas, harga, lokasi, jadwal, dan produk tambahan, disediakan berdasarkan informasi yang diberikan oleh penyedia venue.
                </p>
                <p>
                    <strong>JEBREET</strong> berupaya menampilkan informasi tersebut dengan baik agar pengguna dapat menentukan pilihan sebelum melakukan pemesanan.
                </p>
                <p>Namun demikian:</p>
                <ol class="list-decimal pl-[22px] space-y-[4px]">
                    <li>Kualitas dan kondisi fasilitas venue menjadi tanggung jawab penyedia venue.</li>
                    <li>Ketersediaan lapangan dapat berubah mengikuti kondisi operasional venue.</li>
                    <li>Penyedia venue bertanggung jawab atas pelayanan dan fasilitas yang diberikan kepada pengguna.</li>
                    <li>Perbedaan informasi antara tampilan platform dan kondisi aktual dapat dikomunikasikan kepada pihak terkait untuk dilakukan pemeriksaan.</li>
                </ol>
                <p>
                    <strong>JEBREET</strong> dapat membantu memfasilitasi penyampaian kendala antara pengguna dan penyedia venue sesuai dengan fungsi platform.
                </p>
            </section>

            <section class="space-y-[8px]">
                <h2 class="font-['Poppins',sans-serif] font-bold text-[18px] md:text-[20px] leading-[28px] text-[#073f36]">
                    9. Konten, Ulasan, dan Penilaian Pengguna
                </h2>
                <p>
                    <strong>JEBREET</strong> dapat menyediakan fitur ulasan dan penilaian yang memungkinkan pengguna memberikan pengalaman atau pendapat setelah menggunakan layanan venue.
                </p>
                <p>Dalam menggunakan fitur tersebut, pengguna wajib:</p>
                <ol class="list-decimal pl-[22px] space-y-[4px]">
                    <li>Memberikan ulasan berdasarkan pengalaman yang sebenarnya.</li>
                    <li>Menggunakan bahasa yang sopan dan tidak mengandung unsur penghinaan.</li>
                    <li>Tidak menyebarkan informasi palsu atau menyesatkan.</li>
                    <li>Tidak mengunggah konten yang melanggar hak pihak lain.</li>
                    <li>Tidak menggunakan fitur ulasan untuk kepentingan penipuan atau manipulasi penilaian.</li>
                </ol>
                <p>
                    <strong>JEBREET</strong> dapat melakukan pemeriksaan, pembatasan, atau penghapusan konten yang dianggap melanggar ketentuan platform.
                </p>
                <p>
                    Ulasan yang diberikan pengguna merupakan pendapat pribadi pengguna dan tidak selalu mencerminkan pandangan <strong>JEBREET</strong>.
                </p>
            </section>
        </article>
    </main>

    {{-- 4. FOOTER --}}
    @include('partials.public-footer')

</body>
</html>
