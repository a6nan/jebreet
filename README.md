# Jebreet

Aplikasi web pemesanan lapangan olahraga berbasis Laravel 13. Pengguna bisa mencari venue, melihat slot kosong per jam, membayar penuh atau DP 50% lewat Midtrans Snap, menerima invoice dan e-receipt lewat email, serta membuat atau bergabung ke room main bersama.

Aplikasi produksi berjalan di `https://jebreet.afnankurniawan.space`.

## Stack

- PHP 8.3+ dan Laravel 13 (`laravel/framework ^13.17`)
- Blade, Tailwind CSS 4 (`@tailwindcss/vite`), Vite 8
- Database SQLite (default lokal) atau MySQL/MariaDB
- Pembayaran: Midtrans Snap (`QRIS`, Virtual Account BCA, Mandiri, BRI, BNI)
- Autentikasi: email + OTP 6 digit, reset password via OTP, Google OAuth (`laravel/socialite`)
- Chatbot ketersediaan jadwal: Google Gemini API (`gemini-3.5-flash-lite`)
- Pengujian: PHPUnit 12

## Fitur

### Penyewa dan Publik
- Beranda, pencarian venue (`/explore` dengan filter kata kunci, olahraga, harga maksimal, dan rating minimal), serta halaman detail venue (`/venues/{slug}`).
- Pilihan slot per jam sesuai jam operasional venue, lengkap dengan tarif weekday/weekend, diskon Happy Hour (08:00-13:59), dan tambahan tarif Peak Hour (18:00-21:59).
- Add-on perlengkapan (sewa raket, bola, minuman), kode voucher, dan penukaran Jebreet Points (1 poin bernilai potongan Rp 100, maksimal 50% dari subtotal setelah voucher).
- Pembayaran lunas 100% atau DP 50% beserta alur pelunasan sisa DP di halaman detail pesanan.
- Pengiriman invoice otomatis saat pesanan dibuat, e-receipt email saat pembayaran terkonfirmasi, serta halaman cetak e-receipt di `/bookings/{booking_code}/receipt`.
- Reschedule (maksimal 1 kali sesuai kebijakan venue), pembatalan pesanan, dan ulasan setelah jadwal selesai.
- Main bersama (`/matches`) untuk membuat atau bergabung ke room `open_play` dan `sparring`, bisa ditautkan ke booking yang sudah terkonfirmasi.
- Widget chat di beranda (`POST /chat/gemini`) yang membaca slot kosong dari database (hari ini, besok, atau tanggal tertentu hingga 60 hari ke depan).

### Panel Admin (`/admin`)
- Ringkasan statistik dan total pendapatan di `/admin/dashboard`.
- Manajemen kategori olahraga, venue (termasuk galeri foto dan kebijakan reschedule/pembatalan), dan lapangan beserta tarif dinamisnya.
- Matriks jadwal harian dan blokir slot (`court_blocks`) di `/admin/schedules`.
- Pembaruan status booking dan pembayaran, moderasi visibilitas ulasan, aktivasi/nonaktivasi akun pelanggan, notifikasi admin, pengaturan akun admin, serta export laporan pendapatan CSV (`/admin/reports/bookings/csv`).

## Menjalankan di Lokal

Pastikan PHP 8.3+, Composer, dan Node.js sudah terpasang.

```sh
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env` (default `.env.example` memakai SQLite di `database/database.sqlite`), lalu jalankan migrasi, seeder, dan link storage:

```sh
php artisan migrate
php artisan db:seed --class=JebreetSeeder
php artisan storage:link
```

Jalankan server pengembangan dan Vite di dua terminal terpisah:

```sh
php artisan serve
npm run dev
```

Atau pakai skrip gabungan dari `composer.json`:

```sh
composer dev
```

Seeder `JebreetSeeder` mengisi 6 kategori olahraga, beberapa venue dan lapangan contoh di Surabaya, serta akun admin dan akun pengguna uji. Daftar email dan password akun seeder ada di `database/seeders/JebreetSeeder.php`.

## Variabel Lingkungan (`.env`)

Selain konfigurasi dasar Laravel (`APP_*` dan `DB_*`), fitur integrasi memakai variabel berikut:

```env
# Email SMTP (OTP, reset password, invoice, e-receipt)
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="${APP_NAME}"

# Midtrans Snap
MIDTRANS_MERCHANT_ID=
MIDTRANS_CLIENT_KEY=
MIDTRANS_SERVER_KEY=
MIDTRANS_SIGNATURE_KEY=
MIDTRANS_IS_PRODUCTION=false

# Google Gemini API (chatbot jadwal)
GEMINI_API_KEY=
GEMINI_MODEL=gemini-3.5-flash-lite

# Google OAuth (opsional)
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=/auth/google/callback
```

Catatan untuk Gmail SMTP: `MAIL_PASSWORD` harus diisi 16 karakter App Password dari akun Google dengan 2-Step Verification aktif, bukan password login Gmail biasa. Untuk lokal tanpa SMTP, ubah `MAIL_MAILER=log` agar isi email tertulis ke `storage/logs/laravel.log`.

## Struktur Proyek

```text
app/
  Http/Controllers/
    Admin/             Controller panel admin (venue, court, jadwal, booking, laporan)
    BookingController  Checkout, pembayaran, pelunasan DP, reschedule, e-receipt
    ChatController     Endpoint chatbot Gemini + pembacaan slot kosong
    MatchController    Room main bersama (open play & sparring)
    MidtransCallbackController  Webhook verifikasi signature SHA-512 Midtrans
  Mail/                BookingInvoiceMail, BookingConfirmedMail, OtpMail
  Models/              Venue, Court, CourtBlock, Booking, SportMatch, Review, User, dll.
  Services/            MidtransService
database/
  migrations/          Skema tabel utama, pricing dinamis, poin, dan blokir slot
  seeders/             JebreetSeeder
resources/views/
  admin/               Tampilan panel admin
  auth/                Login, register, OTP, lupa/reset password
  bookings/            Checkout, daftar pesanan, detail/e-ticket, cetak e-receipt
  emails/              Template HTML invoice, e-receipt, dan OTP
  matches/             Halaman main bersama
  partials/            Komponen bersama (termasuk public-footer)
  venues/              Eksplorasi dan detail venue
routes/web.php         Seluruh definisi route publik, auth, penyewa, webhook, dan admin
tests/Feature/         Suite pengujian fitur dan keamanan
```

## Pengujian

Jalankan seluruh test suite dengan:

```sh
php artisan test
```

Atau lewat Composer (membersihkan cache konfigurasi terlebih dahulu):

```sh
composer test
```

Suite pengujian berada di `tests/Feature/`:
- `JebreetAppTest.php`: alur publik, booking, dan admin dasar.
- `AdvancedFeaturesTest.php` dan `AdvancedEnhancementsTest.php`: dynamic pricing, poin, pelunasan DP, blokir slot, dan matchmaking.
- `SecurityFixesTest.php`: rate limiting, OTP lockout, anti double-booking, validasi webhook Midtrans, sanitasi ekspor CSV, email invoice/e-receipt, dan chatbot Gemini.

## Deploy

Deployment berjalan otomatis lewat GitHub Actions (`.github/workflows/deploy.yml`) setiap kali ada push ke branch `main`. Workflow terhubung ke server melalui Tailscale dan SSH, menarik commit terbaru dari `origin/main`, menjalankan `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`, `php artisan migrate --force`, lalu membangun ulang cache konfigurasi, route, dan view.
