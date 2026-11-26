<?php

namespace Database\Seeders;

use App\Models\Court;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class JebreetSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Default
        User::updateOrCreate(
            ['email' => 'jebreetcourt@gmail.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('JebretJayaJaya!23'),
                'role' => 'admin',
                'phone' => '085294441919',
                'email_verified_at' => now(),
            ]
        );

        // 2. Contoh Venue & 3 Unit Lapangan di dalamnya
        $venue = Venue::updateOrCreate(
            ['slug' => 'jebreet-arena-surabaya'],
            [
                'name' => 'Jebreet Arena Surabaya',
                'city' => 'Surabaya',
                'address' => 'Jl. Ketintang Baru No. 12, Gayungan, Surabaya',
                'open_time' => '08:00:00',
                'close_time' => '23:00:00',
                'facilities' => ['Parkir Luas', 'Wi-Fi', 'Kantin', 'Ruang Ganti', 'Musholla'],
                'description' => 'Pusat olahraga indoor dengan 3 lapangan standar turnamen.',
                'is_active' => true,
            ]
        );

        Court::updateOrCreate(
            ['venue_id' => $venue->id, 'name' => 'Lapangan 1 - Futsal Sintetis'],
            [
                'sport_type' => 'futsal',
                'surface_type' => 'Rumput Sintetis',
                'price_per_hour' => 120000,
                'capacity' => 10,
                'is_active' => true,
            ]
        );

        Court::updateOrCreate(
            ['venue_id' => $venue->id, 'name' => 'Lapangan 2 - Badminton Karpet'],
            [
                'sport_type' => 'badminton',
                'surface_type' => 'Vinyl Karpet',
                'price_per_hour' => 45000,
                'capacity' => 4,
                'is_active' => true,
            ]
        );

        Court::updateOrCreate(
            ['venue_id' => $venue->id, 'name' => 'Lapangan 3 - Badminton Karpet'],
            [
                'sport_type' => 'badminton',
                'surface_type' => 'Vinyl Karpet',
                'price_per_hour' => 45000,
                'capacity' => 4,
                'is_active' => true,
            ]
        );
    }
}