<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Review;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class JebreetSeeder extends Seeder
{
    public function run(): void
    {
        if (SportCategory::count() === 0) {
            $categories = [
                ['name' => 'Futsal', 'slug' => 'futsal', 'icon' => '⚽'],
                ['name' => 'Badminton', 'slug' => 'badminton', 'icon' => '🏸'],
                ['name' => 'Padel', 'slug' => 'padel', 'icon' => '🎾'],
                ['name' => 'Tenis', 'slug' => 'tenis', 'icon' => '🎾'],
                ['name' => 'Basket', 'slug' => 'basket', 'icon' => '🏀'],
                ['name' => 'Mini Soccer', 'slug' => 'mini_soccer', 'icon' => '⚽'],
            ];

            foreach ($categories as $category) {
                SportCategory::firstOrCreate(
                    ['slug' => $category['slug']],
                    [
                        'name' => $category['name'],
                        'icon' => $category['icon'],
                        'is_active' => true,
                    ]
                );
            }
        }

        $admin = User::updateOrCreate(
            ['email' => 'jebreetcourt@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('JebretJayaJaya!23'),
                'role' => 'admin',
                'phone' => '085294441919',
                'email_verified_at' => now(),
            ]
        );

        $user1 = User::updateOrCreate(
            ['email' => 'budi@jebreet.space'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081234567891',
                'email_verified_at' => now(),
            ]
        );

        $user2 = User::updateOrCreate(
            ['email' => 'siti@jebreet.space'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'phone' => '081234567892',
                'email_verified_at' => now(),
            ]
        );

        // VENUE 1: Multi-sport (Futsal + 2 Badminton)
        $v1 = Venue::updateOrCreate(
            ['slug' => 'jebreet-arena-ketintang'],
            [
                'name' => 'Jebreet Arena Ketintang',
                'city' => 'Surabaya',
                'address' => 'Jl. Ketintang Baru No. 12, Gayungan, Surabaya',
                'maps_url' => 'https://maps.google.com/?q=-7.3114,112.7289',
                'open_time' => '08:00:00',
                'close_time' => '23:00:00',
                'facilities' => ['Parkir Luas', 'Wi-Fi', 'Kantin', 'Ruang Ganti & Shower', 'Musholla'],
                'description' => 'Sport center indoor modern di kawasan Ketintang Surabaya dengan 1 lapangan futsal dan 2 lapangan badminton standar turnamen.',
                'reschedule_policy' => 'Reschedule maksimal H-1 (24 jam sebelum jadwal main) dan hanya berlaku 1 kali.',
                'cancellation_policy' => 'Pembatalan maksimal H-2 sebelum jadwal. Pembatalan di bawah H-2 tidak dapat di-refund.',
                'allow_reschedule' => true,
                'reschedule_deadline_hours' => 24,
                'allow_cancellation' => true,
                'is_active' => true,
            ]
        );

        $c1 = Court::updateOrCreate(
            ['venue_id' => $v1->id, 'name' => 'Lapangan 1 - Futsal Sintetis FIFA'],
            [
                'sport_type' => 'futsal',
                'surface_type' => 'Rumput Sintetis',
                'price_per_hour' => 120000,
                'weekend_price_per_hour' => 150000,
                'happy_hour_discount_percent' => 20,
                'peak_hour_surcharge_percent' => 15,
                'capacity' => 10,
                'is_active' => true,
            ]
        );

        Court::updateOrCreate(
            ['venue_id' => $v1->id, 'name' => 'Lapangan 2 - Badminton Karpet Vinyl'],
            [
                'sport_type' => 'badminton',
                'surface_type' => 'Vinyl Karpet',
                'price_per_hour' => 45000,
                'weekend_price_per_hour' => 55000,
                'happy_hour_discount_percent' => 20,
                'peak_hour_surcharge_percent' => 15,
                'capacity' => 4,
                'is_active' => true,
            ]
        );

        Court::updateOrCreate(
            ['venue_id' => $v1->id, 'name' => 'Lapangan 3 - Badminton Karpet Vinyl'],
            [
                'sport_type' => 'badminton',
                'surface_type' => 'Vinyl Karpet',
                'price_per_hour' => 45000,
                'weekend_price_per_hour' => 55000,
                'happy_hour_discount_percent' => 20,
                'peak_hour_surcharge_percent' => 15,
                'capacity' => 4,
                'is_active' => true,
            ]
        );

        // VENUE 2: Sky Padel & Tennis (Non-refundable sesuai referensi flowchart)
        $v2 = Venue::updateOrCreate(
            ['slug' => 'sky-padel-citraland'],
            [
                'name' => 'Sky Padel & Tennis Citraland',
                'city' => 'Surabaya',
                'address' => 'Jl. Citraland Utama No. 88, Sambikerep, Surabaya',
                'maps_url' => 'https://maps.google.com/?q=-7.2892,112.6562',
                'open_time' => '07:00:00',
                'close_time' => '22:00:00',
                'facilities' => ['Pro Shop & Sewa Raket', 'Cafe', 'Locker Room', 'AC Lounge', 'Parkir Valet'],
                'description' => 'Lapangan padel kaca panoramic dan tenis outdoor dengan pencahayaan LED malam hari.',
                'reschedule_policy' => 'Reschedule hanya diperbolehkan minimal 48 jam sebelum jadwal.',
                'cancellation_policy' => 'Booking bersifat non-refundable: tidak dapat dibatalkan dan tidak ada pengembalian dana.',
                'allow_reschedule' => true,
                'reschedule_deadline_hours' => 48,
                'allow_cancellation' => false,
                'is_active' => true,
            ]
        );

        Court::updateOrCreate(
            ['venue_id' => $v2->id, 'name' => 'Court A - Panoramic Padel'],
            [
                'sport_type' => 'padel',
                'surface_type' => 'Turf Pro Padel',
                'price_per_hour' => 250000,
                'weekend_price_per_hour' => 300000,
                'happy_hour_discount_percent' => 20,
                'peak_hour_surcharge_percent' => 15,
                'capacity' => 4,
                'is_active' => true,
            ]
        );

        Court::updateOrCreate(
            ['venue_id' => $v2->id, 'name' => 'Court B - Hardcourt Tennis'],
            [
                'sport_type' => 'tenis',
                'surface_type' => 'Acrylic Hardcourt',
                'price_per_hour' => 140000,
                'weekend_price_per_hour' => 170000,
                'happy_hour_discount_percent' => 20,
                'peak_hour_surcharge_percent' => 15,
                'capacity' => 4,
                'is_active' => true,
            ]
        );

        // VENUE 3: Basket & Mini Soccer
        $v3 = Venue::updateOrCreate(
            ['slug' => 'garuda-hoops-mini-soccer'],
            [
                'name' => 'Garuda Hoops & Mini Soccer',
                'city' => 'Sidoarjo',
                'address' => 'Jl. Raya Waru No. 45, Waru, Sidoarjo',
                'maps_url' => 'https://maps.google.com/?q=-7.3565,112.7281',
                'open_time' => '08:00:00',
                'close_time' => '23:00:00',
                'facilities' => ['Tribun Penonton', 'Scoreboard Digital', 'Parkir Motor & Mobil', 'Kantin'],
                'description' => 'Lapangan basket lantai kayu parquet dan mini soccer 7v7 dengan rumput sintetis generasi terbaru.',
                'reschedule_policy' => 'Reschedule maksimal H-1 (24 jam sebelum jadwal) dan maksimal 1 kali.',
                'cancellation_policy' => 'Pembatalan H-1 mendapatkan refund 50% melalui admin.',
                'allow_reschedule' => true,
                'reschedule_deadline_hours' => 24,
                'allow_cancellation' => true,
                'is_active' => true,
            ]
        );

        Court::updateOrCreate(
            ['venue_id' => $v3->id, 'name' => 'Lapangan Basket Indoor Parquet'],
            [
                'sport_type' => 'basket',
                'surface_type' => 'Kayu Parquet',
                'price_per_hour' => 160000,
                'weekend_price_per_hour' => 190000,
                'happy_hour_discount_percent' => 20,
                'peak_hour_surcharge_percent' => 15,
                'capacity' => 10,
                'is_active' => true,
            ]
        );

        Court::updateOrCreate(
            ['venue_id' => $v3->id, 'name' => 'Lapangan Mini Soccer 7v7'],
            [
                'sport_type' => 'mini_soccer',
                'surface_type' => 'Rumput Sintetis',
                'price_per_hour' => 350000,
                'weekend_price_per_hour' => 420000,
                'happy_hour_discount_percent' => 20,
                'peak_hour_surcharge_percent' => 15,
                'capacity' => 14,
                'is_active' => true,
            ]
        );

        // Contoh 1 Booking Selesai + Ulasan agar rating venue langsung muncul
        $completedBooking = Booking::updateOrCreate(
            ['booking_code' => 'JBR-20261120-001'],
            [
                'user_id' => $user1->id,
                'court_id' => $c1->id,
                'customer_name' => $user1->name,
                'customer_phone' => $user1->phone,
                'customer_email' => $user1->email,
                'booking_date' => now()->subDays(5)->toDateString(),
                'start_time' => '19:00:00',
                'end_time' => '21:00:00',
                'duration_hours' => 2,
                'subtotal_price' => 240000,
                'discount_amount' => 0,
                'total_price' => 240000,
                'payment_type' => 'full',
                'paid_amount' => 240000,
                'payment_status' => 'paid',
                'booking_status' => 'completed',
                'payment_method' => 'QRIS',
            ]
        );

        Review::updateOrCreate(
            ['booking_id' => $completedBooking->id],
            [
                'user_id' => $user1->id,
                'venue_id' => $v1->id,
                'rating' => 5,
                'comment' => 'Rumput sintetisnya empuk, lampu terang, ruang ganti bersih banget!',
                'is_visible' => true,
            ]
        );
    }
}
