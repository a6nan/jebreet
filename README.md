# Panduan Integrasi Front-End JEBREET!

Dokumen ini berisi daftar halaman, route, nama field form, variabel Blade, dan alur kerja backend JEBREET! untuk tim front-end. Seluruh halaman Blade yang ada saat ini masih memakai HTML polos tanpa styling agar tim FE bisa langsung memasang Tailwind atau CSS sendiri tanpa perlu membongkar ulang controller.

Aturan utama saat styling: pertahankan atribut `name` pada `<input>`, `<select>`, `<textarea>`, `action` pada `<form>`, serta directive `@csrf` dan `@method(...)`.

---

## 1. Setup Proyek Lokal

Jalankan perintah berikut di root proyek:

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=JebreetSeeder
php artisan storage:link
php artisan serve
```

Variabel `.env` yang dipakai fitur integrasi:

```env
# Midtrans Snap (Sandbox / Production)
MIDTRANS_MERCHANT_ID=
MIDTRANS_CLIENT_KEY=
MIDTRANS_SERVER_KEY=
MIDTRANS_SIGNATURE_KEY=
MIDTRANS_IS_PRODUCTION=false

# Google Gemini AI
GEMINI_API_KEY=
GEMINI_MODEL=gemini-3.5-flash

# Google OAuth (opsional)
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=/auth/google/callback
```

Akun bawaan hasil seeder `JebreetSeeder`:
- Admin: `jebreetcourt@gmail.com` / `JebretJayaJaya!23`
- User biasa: `budi@jebreet.space` / `password123` dan `siti@jebreet.space` / `password123`

---

## 2. Konvensi Blade & Aset

- Pesan sukses dari backend dikirim lewat `session('status')`.
- Error validasi dikirim lewat `$errors` standar Laravel. Beberapa form memakai named error bag atau key spesifik (`hours`, `voucher_code`, `payment`, `reschedule`, `cancel`, `review`, `schedule`, `match`, `email`, `otp_code`). Menggunakan `$errors->any()` dan `$errors->first()` sudah cukup menangkap semuanya.
- Untuk upload file (foto venue, gallery, foto lapangan), `<form>` wajib punya `enctype="multipart/form-data"`.
- Jangan rakit path gambar secara manual dari kolom `image` atau `gallery`. Pakai accessor yang sudah disediakan model:
  - `$venue->image_url` (mengembalikan URL lengkap atau fallback placeholder Unsplash).
  - `$venue->gallery_urls` (array URL lengkap foto gallery venue).
  - `$court->image_url` (URL lengkap foto lapangan atau fallback Unsplash).

---

## 3. Halaman Publik & Chatbot AI

### Beranda (`GET /`, route `home`)
View: `resources/views/welcome.blade.php`

Variabel yang dikirim controller:
- `$popularVenues`: maksimal 6 venue aktif beserta relasi `courts` dan `visibleReviews`. Properti penting: `name`, `slug`, `city`, `address`, `image_url`, `average_rating`, `starting_price`.
- `$categories`: daftar nilai unik `sport_type` dari tabel `courts`.

### Eksplorasi Venue (`GET /explore`, route `venues.explore`)
View: `resources/views/venues/explore.blade.php`

Query parameter filter (method `GET`):
- `q`: kata kunci nama venue, kota, atau alamat.
- `sport_type`: slug olahraga (misalnya `futsal`, `badminton`, `padel`, `tenis`, `basket`, `mini_soccer`).
- `max_price`: batas atas `price_per_hour`.
- `min_rating`: batas bawah `average_rating` (1 sampai 5).

Variabel ke view: `$venues`, `$categories`.

### Detail Venue (`GET /venues/{venue:slug}`, route `venues.show`)
View: `resources/views/venues/show.blade.php`

Variabel ke view: `$venue` (sudah eager-load `courts` yang aktif dan `visibleReviews.user`).
Field yang tersedia pada `$venue`: `name`, `city`, `address`, `maps_url`, `open_time`, `close_time`, `description`, `facilities` (array), `reschedule_policy`, `cancellation_policy`, `image_url`, `gallery_urls` (array), `average_rating`.

### Chatbot Gemini AI (`POST /chat/gemini`, route `chat.gemini`)
Endpoint AJAX (bukan redirect). Kirim JSON:

```json
{
  "message": "Besok ada lapangan futsal kosong jam berapa?"
}
```

Jangan lupa sertakan header `X-CSRF-TOKEN`. Response sukses (HTTP 200):

```json
{
  "reply": "Besok tersedia jam 09:00 ... <a href=\"http://.../venues/jebreet-arena-ketintang/book\">Booking Sekarang</a>"
}
```

Jika `GEMINI_API_KEY` kosong, endpoint mengembalikan HTTP 503 dengan `{ "reply": "..." }`. Jika request ke Gemini gagal, mengembalikan HTTP 502.

Backend sudah menyuntikkan ketersediaan slot kosong hari ini dan besok (mengecek tabel `bookings` dan `court_blocks`), tarif Happy Hour / Peak Hour, serta link langsung ke halaman booking masing-masing venue/lapangan. Di widget chat `welcome.blade.php`, balasan AI bisa berisi tag `<a href="...">...</a>` atau URL biasa. Saat merender ke DOM, parse link `<a href="...">` dan URL secara aman (hanya izinkan URL `http://`, `https://`, atau `/`) dan jangan langsung menyisipkan string mentah lewat `innerHTML` agar aman dari XSS.

---

## 4. Autentikasi, OTP, & Reset Password

Semua route guest di bawah berada di middleware `guest`:

| Halaman / Aksi | Method & URL | Route Name | Input `name` yang Diharapkan |
|---|---|---|---|
| Form Login | `GET /login` | `login` | - |
| Proses Login | `POST /login` | - | `email`, `password`, `remember` (opsional) |
| Form Register | `GET /register` | `register` | - |
| Proses Register | `POST /register` | - | `name`, `email`, `phone` (opsional), `password`, `password_confirmation` |
| Form OTP Email | `GET /verify-otp` | `otp.verify.form` | View menerima `$email` dari session |
| Verifikasi OTP | `POST /verify-otp` | `otp.verify` | `otp_code` (6 digit) |
| Kirim Ulang OTP | `POST /resend-otp` | `otp.resend` | Tidak ada input tambahan |
| Form Lupa Password | `GET /forgot-password` | `password.request` | - |
| Kirim OTP Reset | `POST /forgot-password` | `password.email` | `email` |
| Form Reset Password | `GET /reset-password` | `password.reset.form` | View menerima `$email` dari session |
| Simpan Password Baru | `POST /reset-password` | `password.update` | `otp_code` (6 digit), `password`, `password_confirmation` |
| Kirim Ulang OTP Reset | `POST /reset-password/resend` | `password.resend` | Tidak ada input tambahan |
| Login Google | `GET /auth/google` | `auth.google` | Redirect OAuth |
| Logout | `POST /logout` | `logout` | Middleware `auth` |

Catatan login:
- Akun yang dinonaktifkan admin (`is_active === false`) ditolak saat login, baik lewat form biasa maupun Google OAuth.
- User yang `email_verified_at`-nya masih kosong otomatis dikirimi OTP baru dan diarahkan ke `/verify-otp`.

---

## 5. Alur Booking, Dynamic Pricing, Poin, & Midtrans

Semua route di bagian ini berada di middleware `auth`.

### A. Form Pilih Jadwal & Checkout (`GET /venues/{venue:slug}/book`, route `bookings.create`)
View: `resources/views/bookings/create.blade.php`

Filter tanggal & lapangan memakai form `GET` dengan query `date` (`YYYY-MM-DD`) dan `court_id`.

Variabel yang dikirim ke view:
- `$venue`: data venue beserta `courts` aktif.
- `$selectedDate`: tanggal terpilih (default hari ini).
- `$selectedCourt`: model `Court` yang sedang aktif dipilih (bisa `null` jika venue belum punya lapangan).
- `$slots`: array slot per jam dari `open_time` sampai `close_time`, masing-masing berisi:
  - `hour` (integer, contoh `9`)
  - `label` (string, contoh `'09:00 - 10:00'`)
  - `price` (float, sudah dihitung dengan tarif weekday/weekend dan Happy Hour/Peak Hour)
  - `price_label` (`'Happy Hour'`, `'Peak Hour'`, atau `null`)
  - `available` (boolean; `false` jika sudah lewat, sudah dibooking, atau diblokir di `court_blocks`)
  - `blocked` (boolean; `true` jika slot diblokir admin)
- `$activeOtherOrder`: jika user masih punya booking `pending` + `unpaid` di venue lain, objek `Booking` ini dikirim agar FE bisa memunculkan kotak konfirmasi ganti venue.
- `$addonsCatalog`: array daftar add-ons (`raket` Rp25.000, `bola` Rp15.000, `minuman` Rp10.000).

Aturan Dynamic Pricing di backend (`Court::priceForDateAndHour`):
- Dasar tarif mengambil `weekend_price_per_hour` (jika Sabtu/Minggu dan nilainya diisi) atau `price_per_hour`.
- Jam `08:00` sampai `13:59` (`$hour >= 8 && $hour < 14`): diskon sesuai `happy_hour_discount_percent`.
- Jam `18:00` sampai `21:59` (`$hour >= 18 && $hour < 22`): tambahan tarif sesuai `peak_hour_surcharge_percent`.

### B. Submit Booking (`POST /venues/{venue:slug}/book`, route `bookings.store`)
Field `name` yang harus dikirim dari form checkout:
- `court_id` (wajib)
- `booking_date` (wajib, `>= today`)
- `hours[]` (array integer jam yang berurutan, minimal 1 slot)
- `customer_mode` (`account` atau `custom`)
- `customer_name`, `customer_phone`, `customer_email` (wajib jika `customer_mode === 'custom'`)
- `addons[]` (opsional, array berisi kode: `raket`, `bola`, `minuman`)
- `voucher_code` (opsional; promo yang aktif di backend: `JEBREET10` diskon 10% min subtotal Rp50.000, `MABAR20K` potongan Rp20.000 min subtotal Rp100.000)
- `use_points` (opsional; kirim `1` dari checkbox untuk menukar poin user, atau integer > 1 untuk jumlah poin spesifik)
- `payment_type` (`full` untuk 100%, `dp` untuk DP 50%)
- `payment_method` (wajib, nilai yang dipetakan ke Midtrans: `QRIS`, `BCA_VA`, `MANDIRI_VA`, `BRI_VA`, `BNI_VA`)
- `notes` (opsional)
- `confirm_switch_venue` (`1`, wajib dicentang jika `$activeOtherOrder` ada)

Rumus Jebreet Points & Badge yang berjalan di backend:
- Penukaran poin: `1 poin = potongan Rp100`. Potongan poin dibatasi maksimal `50%` dari subtotal setelah voucher. Saldo `users.points` langsung dipotong saat order dibuat.
- Perolehan poin: `floor(total_price / 10000)` (1 poin per kelipatan Rp10.000). Poin baru masuk ke `users.points` setelah status pembayaran menjadi `paid` (lunas), dan dipastikan hanya bertambah satu kali meski callback Midtrans datang berulang.
- Badge pada `auth()->user()->badge`:
  - `MVP Legend`: total booking `confirmed`/`completed` >= 10 atau `points` >= 500
  - `Regular Player`: total booking `confirmed`/`completed` >= 3 atau `points` >= 100
  - `Rookie`: di bawah kriteria di atas

### C. Daftar & Detail Booking (`GET /my-bookings`, `GET /bookings/{booking:booking_code}`)
- Daftar booking (`bookings.index`, view `resources/views/bookings/index.blade.php`): mengirim `$bookings`. Di view juga bisa mengakses `auth()->user()->badge`, `auth()->user()->points`, serta properti booking `points_used`, `points_discount`, `points_earned`.
- Detail / E-Ticket (`bookings.show`, view `resources/views/bookings/show.blade.php`): mengirim `$booking` beserta relasi `court.venue` dan `review`. Properti penting: `booking_code`, `addons`, `addons_total`, `total_price`, `paid_amount`, `remaining_amount`, `payment_type`, `payment_status` (`unpaid`, `dp_paid`, `paid`, `expired`, `failed`), `booking_status` (`pending`, `confirmed`, `completed`, `cancelled`), `snap_token`, `payment_url`, `midtrans_order_id`, `payment_expires_at`, `reschedule_count`.

Aksi yang tersedia di halaman detail booking:
1. **Bayar Midtrans Snap (Frontend JS):**
   Saat `$booking->snap_token` ada dan `config('services.midtrans.client_key')` terisi, muat script `snap.js` (sandbox atau production sesuai `services.midtrans.is_production`) dengan atribut `data-client-key`, lalu panggil `window.snap.pay(snapToken, { onSuccess, onPending, onError })`. Pada `onSuccess` dan `onPending`, submit form `#verify-payment-form` ke `POST /bookings/{booking:booking_code}/pay` (`bookings.pay`).
2. **Buat Token / Cek Status Midtrans (`POST /bookings/{booking:booking_code}/pay`, route `bookings.pay`):**
   Membuat `snap_token` jika belum ada, atau mengecek status transaksi ke API Midtrans menggunakan `midtrans_order_id` (atau `booking_code`).
3. **Pelunasan Sisa DP 50% (`POST /bookings/{booking:booking_code}/pay-remaining`, route `bookings.pay-remaining`):**
   Tampilkan tombol ini saat `$booking->payment_status === 'dp_paid'` dan `$booking->remaining_amount > 0`. Request akan menghasilkan `snap_token` baru dengan `midtrans_order_id` berakhiran `-PELUNASAN` senilai `$booking->remaining_amount`. Setelah redirect kembali, `$booking->midtrans_order_id` berakhiran `-PELUNASAN`, sehingga tombol `window.snap.pay` dan cek status akan otomatis memproses termin pelunasan.
4. **Reschedule (`POST /bookings/{booking:booking_code}/reschedule`, route `bookings.reschedule`):**
   Input: `new_date` (`date`), `new_start_hour` (integer 0-23). Dibatasi maks 1x (`reschedule_count < 1`), mengikuti `allow_reschedule` dan `reschedule_deadline_hours` venue.
5. **Batalkan Booking (`POST /bookings/{booking:booking_code}/cancel`, route `bookings.cancel`):**
   Mengikuti kebijakan `allow_cancellation` venue jika sudah dibayar.
6. **Kirim Rating & Ulasan (`POST /bookings/{booking:booking_code}/review`, route `reviews.store`):**
   Muncul saat `$booking->booking_status === 'completed'`. Input: `rating` (1-5), `comment` (opsional).

Catatan webhook:
- `POST /midtrans/callback` (route `midtrans.callback`, dikecualikan dari CSRF) memverifikasi SHA-512 signature, memperbarui status booking (termasuk pelunasan `-PELUNASAN`), menambahkan `points_earned` saat status menjadi `paid`, membuat `AdminNotification`, dan mengirim `BookingConfirmedMail` (`resources/views/emails/booking-confirmed.blade.php`) ke `customer_email`.

---

## 6. Main Bersama / Matchmaking

View: `resources/views/matches/index.blade.php`

- `GET /matches` (`matches.index`): menerima query filter `sport_type` dan `skill_level` (`all`, `beginner`, `intermediate`, `competitive`). Variabel ke view: `$matches`, `$venues`, `$myConfirmedBookings` (daftar booking `confirmed` milik user untuk hari ini ke depan).
- `POST /matches` (`matches.store`, wajib login):
  - Input: `title`, `match_type` (`open_play` atau `sparring`), `sport_type`, `skill_level`, `max_players` (2-30), `cost_per_person`, `description` (opsional).
  - Jadwal bisa diambil dari `booking_id` (opsional; jika diisi, `venue_id`, `match_date`, `start_time`, `end_time` otomatis mengikuti data booking tersebut) atau diisi manual lewat `venue_id`, `match_date`, `start_time`, `end_time`.
- `POST /matches/{sportMatch}/join` (`matches.join`, wajib login): bergabung ke room berstatus `open`. Jika peserta mencapai `max_players`, status otomatis berubah menjadi `full`.
- `POST /matches/{sportMatch}/leave` (`matches.leave`, wajib login): keluar dari room (selain creator).

---

## 7. Panel Admin (`/admin/*`)

Seluruh route admin memakai prefix `/admin`, name prefix `admin.`, dan middleware `['auth', 'admin']` (user dengan `role !== 'admin'` mendapat 403).

1. **Dashboard (`GET /admin/dashboard`, `admin.dashboard`)**
   - View: `resources/views/admin/dashboard.blade.php`
   - Variabel: `$totalVenues`, `$totalCourts`, `$totalBookings`, `$totalMatches`, `$totalUsers`, `$totalRevenue` (total `paid_amount` untuk status `paid` dan `dp_paid`), `$unreadNotifications` (jumlah notifikasi belum dibaca).

2. **Kelola Bookings (`GET /admin/bookings`, `admin.bookings.index`)**
   - View: `resources/views/admin/bookings/index.blade.php`
   - Variabel: `$bookings` (relasi `user`, `court.venue`).
   - Update status: `PATCH /admin/bookings/{booking}/status` (`admin.bookings.status`), input `booking_status` (`pending`, `confirmed`, `completed`, `cancelled`) dan `payment_status` (`unpaid`, `dp_paid`, `paid`, `expired`, `failed`).

3. **Kelola Venue & Lapangan (`GET /admin/venues`, `admin.venues.index`)**
   - View: `resources/views/admin/venues/index.blade.php`
   - Variabel: `$venues` (beserta `courts`), `$categories` (kategori aktif untuk saran/select olahraga).
   - Tambah Venue (`POST /admin/venues`, `admin.venues.store`, multipart): `name`, `city`, `address`, `open_time`, `close_time`, `facilities` (string dipisah koma), `description`, `reschedule_policy`, `cancellation_policy`, `allow_reschedule`, `allow_cancellation`, `image`.
   - Edit Venue (`PUT|PATCH /admin/venues/{venue}`, `admin.venues.update`, multipart): sama seperti store, ditambah `maps_url`, `is_active`, dan `gallery[]` (multi-file upload ke `storage/venues/gallery`).
   - Hapus Venue (`DELETE /admin/venues/{venue}`, `admin.venues.destroy`).
   - Tambah Lapangan (`POST /admin/venues/{venue}/courts`, `admin.courts.store`, multipart): `name`, `sport_type`, `surface_type`, `price_per_hour`, `weekend_price_per_hour`, `happy_hour_discount_percent` (0-100), `peak_hour_surcharge_percent` (0-200), `capacity` (min 2), `image`.
   - Edit Lapangan (`PUT|PATCH /admin/courts/{court}`, `admin.courts.update`, multipart): field yang sama ditambah `is_active`.
   - Hapus Lapangan (`DELETE /admin/courts/{court}`, `admin.courts.destroy`).

4. **Kategori Olahraga (`GET /admin/categories`, `admin.categories.index`)**
   - View: `resources/views/admin/categories/index.blade.php`
   - Variabel: `$categories` (beserta `courts_count`).
   - Tambah (`POST /admin/categories`, `admin.categories.store`): `name`, `slug` (opsional, otomatis dari `name` jika kosong), `icon`, `is_active`.
   - Edit (`PUT|PATCH /admin/categories/{category}`, `admin.categories.update`): field sama.
   - Hapus (`DELETE /admin/categories/{category}`, `admin.categories.destroy`).

5. **Matriks Jadwal & Blokir Slot (`GET /admin/schedules`, `admin.schedules.index`)**
   - View: `resources/views/admin/schedules/index.blade.php`
   - Query filter `GET`: `venue_id`, `date` (`YYYY-MM-DD`).
   - Variabel: `$venues`, `$selectedVenue`, `$selectedDate`, `$matrix` (array berisi `court` dan `slots` per jam dengan `status`: `'available' | 'booked' | 'blocked'`, `booking`, `block`), `$blocks` (daftar `CourtBlock` pada tanggal tersebut).
   - Blokir Slot (`POST /admin/schedules/blocks`, `admin.schedules.blocks.store`): `court_id`, `block_date`, `start_time` (`HH:MM`), `end_time` (`HH:MM`), `reason` (opsional). Backend menolak blokir jika slot sudah memiliki booking `pending`/`confirmed`.
   - Buka Blokir (`DELETE /admin/schedules/blocks/{courtBlock}`, `admin.schedules.blocks.destroy`).

6. **Data Pelanggan (`GET /admin/customers`, `admin.customers.index`)**
   - View: `resources/views/admin/customers/index.blade.php`
   - Variabel: `$customers` (`role = 'user'`, beserta `bookings_count`, `is_active`).
   - Aktif/Nonaktifkan Akun (`PATCH /admin/customers/{user}/toggle`, `admin.customers.toggle`): membalik status `is_active` user (admin tidak bisa dinonaktifkan).

7. **Moderasi Ulasan (`GET /admin/reviews`, `admin.reviews.index`)**
   - View: `resources/views/admin/reviews/index.blade.php`
   - Variabel: `$reviews` (relasi `user`, `venue`, `booking`).
   - Toggle Tampil/Sembunyi (`PATCH /admin/reviews/{review}/toggle`, `admin.reviews.toggle`).

8. **Notifikasi Admin (`GET /admin/notifications`, `admin.notifications.index`)**
   - View: `resources/views/admin/notifications/index.blade.php`
   - Variabel: `$notifications` (`title`, `message`, `link`, `is_read`, `created_at`).
   - Tandai 1 dibaca: `PATCH /admin/notifications/{notification}/read` (`admin.notifications.read`).
   - Tandai semua dibaca: `POST /admin/notifications/read-all` (`admin.notifications.read-all`).

9. **Pengaturan Profil & Password Admin (`GET /admin/settings`, `admin.settings.index`)**
   - View: `resources/views/admin/settings/index.blade.php`
   - Variabel: `$admin` (`Auth::user()`).
   - Simpan Perubahan (`PUT|PATCH /admin/settings`, `admin.settings.update`): `name`, `phone`, serta opsional ganti password (`current_password`, `new_password`, `new_password_confirmation`).

10. **Export Laporan Pendapatan CSV (`GET /admin/reports/bookings/csv`, `admin.reports.bookings.csv`)**
    - Mengunduh file CSV berisi seluruh booking berstatus `paid` dan `dp_paid` beserta rincian subtotal, add-ons, diskon, total tagihan, nominal terbayar, dan sisa tagihan.

---

## 8. Verifikasi Cepat

Setelah mengubah view Blade atau asset:

```sh
php artisan optimize:clear
php artisan route:list
php artisan test
```
