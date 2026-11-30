<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmedMail;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtBlock;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\Venue;
use Database\Seeders\JebreetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdvancedFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function seedVenueAndCourt(): array
    {
        $venue = Venue::create([
            'name' => 'Arena Nusantara',
            'slug' => 'arena-nusantara',
            'city' => 'Surabaya',
            'address' => 'Jl. Ahmad Yani No. 10',
            'open_time' => '08:00:00',
            'close_time' => '22:00:00',
            'facilities' => ['Parkir', 'Kantin'],
            'allow_reschedule' => true,
            'reschedule_deadline_hours' => 24,
            'allow_cancellation' => true,
            'is_active' => true,
        ]);

        $court = Court::create([
            'venue_id' => $venue->id,
            'name' => 'Lapangan Padel A',
            'sport_type' => 'padel',
            'surface_type' => 'Turf',
            'price_per_hour' => 200000,
            'weekend_price_per_hour' => 250000,
            'capacity' => 4,
            'is_active' => true,
        ]);

        return [$venue, $court];
    }

    public function test_seeder_populates_default_sport_categories(): void
    {
        $this->seed(JebreetSeeder::class);

        $this->assertSame(6, SportCategory::count());
        foreach (['Futsal', 'Badminton', 'Padel', 'Tenis', 'Basket', 'Mini Soccer'] as $name) {
            $this->assertDatabaseHas('sport_categories', ['name' => $name]);
        }
    }

    public function test_addons_checkout_court_blocks_and_dp_pelunasan_with_email_and_notifications(): void
    {
        Mail::fake();
        config()->set('services.midtrans.server_key', 'test-server-key');
        config()->set('services.midtrans.signature_key', 'test-server-key');
        config()->set('services.midtrans.client_key', 'test-client-key');
        config()->set('services.midtrans.is_production', false);

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::sequence()
                ->push([
                    'token' => 'snap-dp-1',
                    'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-dp-1',
                ], 201)
                ->push([
                    'token' => 'snap-pelunasan-2',
                    'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-pelunasan-2',
                ], 201),
        ]);

        [$venue, $court] = $this->seedVenueAndCourt();
        $user = User::factory()->create(['role' => 'user', 'email_verified_at' => now()]);

        // Use a weekday date
        $playDate = now()->addDays(7);
        while ($playDate->isWeekend()) {
            $playDate->addDay();
        }
        $dateString = $playDate->toDateString();

        // Block 10:00 - 11:00
        CourtBlock::create([
            'court_id' => $court->id,
            'block_date' => $dateString,
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'reason' => 'Maintenance',
        ]);

        // Blocked hour cannot be booked
        $this->actingAs($user)
            ->post(route('bookings.store', $venue), [
                'court_id' => $court->id,
                'booking_date' => $dateString,
                'hours' => [10],
                'customer_mode' => 'account',
                'payment_type' => 'dp',
                'payment_method' => 'QRIS',
            ])
            ->assertSessionHasErrors('hours');

        // Book 18:00 - 19:00 (200.000) + addons raket (25.000) + bola (15.000) + minuman (10.000) = 250.000, DP 50% = 125.000
        $this->actingAs($user)
            ->post(route('bookings.store', $venue), [
                'court_id' => $court->id,
                'booking_date' => $dateString,
                'hours' => [18],
                'addons' => ['raket', 'bola', 'minuman'],
                'customer_mode' => 'account',
                'payment_type' => 'dp',
                'payment_method' => 'QRIS',
            ])
            ->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertEquals(50000, (float) $booking->addons_total);
        $this->assertEquals(250000, (float) $booking->total_price);
        $this->assertEquals(125000, (float) $booking->paid_amount);
        $this->assertEquals(125000, $booking->remaining_amount);
        $this->assertSame($booking->booking_code, $booking->midtrans_order_id);
        $this->assertSame(1, AdminNotification::count());

        // Midtrans callback for DP 50%
        $dpGross = '125000.00';
        $dpSig = hash('sha512', $booking->booking_code.'200'.$dpGross.'test-server-key');
        $this->postJson('/midtrans/callback', [
            'order_id' => $booking->booking_code,
            'status_code' => '200',
            'gross_amount' => $dpGross,
            'signature_key' => $dpSig,
            'transaction_status' => 'settlement',
        ])->assertStatus(200);

        $booking->refresh();
        $this->assertSame('dp_paid', $booking->payment_status);
        $this->assertSame('confirmed', $booking->booking_status);
        $this->assertEquals(125000, $booking->remaining_amount);
        Mail::assertSent(BookingConfirmedMail::class, 1);

        // User requests remaining payment (pelunasan)
        $this->actingAs($user)
            ->post(route('bookings.pay-remaining', $booking))
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertSame($booking->booking_code.'-PELUNASAN', $booking->midtrans_order_id);
        $this->assertSame('snap-pelunasan-2', $booking->snap_token);

        // Midtrans callback for PELUNASAN
        $pelunasanOrderId = $booking->booking_code.'-PELUNASAN';
        $pelunasanGross = '125000.00';
        $pelunasanSig = hash('sha512', $pelunasanOrderId.'200'.$pelunasanGross.'test-server-key');
        $this->postJson('/midtrans/callback', [
            'order_id' => $pelunasanOrderId,
            'status_code' => '200',
            'gross_amount' => $pelunasanGross,
            'signature_key' => $pelunasanSig,
            'transaction_status' => 'settlement',
        ])->assertStatus(200);

        $booking->refresh();
        $this->assertSame('paid', $booking->payment_status);
        $this->assertEquals(250000, (float) $booking->paid_amount);
        $this->assertEquals(0, $booking->remaining_amount);
        Mail::assertSent(BookingConfirmedMail::class, 2);
        $this->assertSame(3, AdminNotification::count());
    }

    public function test_admin_modules_categories_venues_courts_schedules_customers_notifications_settings_and_csv(): void
    {
        Storage::fake('public');
        [$venue, $court] = $this->seedVenueAndCourt();

        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('AdminPass123'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $customer = User::factory()->create([
            'role' => 'user',
            'password' => Hash::make('UserPass123'),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // Categories CRUD
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertStatus(200);
        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Pickleball',
            'icon' => '🏓',
            'is_active' => 1,
        ])->assertSessionHasNoErrors();

        $category = SportCategory::where('slug', 'pickleball')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Pickleball Pro',
            'slug' => 'pickleball_pro',
            'icon' => '🏓',
            'is_active' => 1,
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('sport_categories', ['id' => $category->id, 'slug' => 'pickleball_pro']);

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('sport_categories', ['id' => $category->id]);

        // Venue update with multi-photo gallery[]
        $this->actingAs($admin)->put(route('admin.venues.update', $venue), [
            'name' => 'Arena Nusantara Updated',
            'city' => 'Surabaya',
            'address' => 'Jl. Ahmad Yani No. 10B',
            'open_time' => '08:00',
            'close_time' => '23:00',
            'facilities' => 'Parkir, Kantin, Locker',
            'gallery' => [
                UploadedFile::fake()->image('gal1.jpg'),
                UploadedFile::fake()->image('gal2.png'),
            ],
            'is_active' => 1,
        ])->assertSessionHasNoErrors();

        $venue->refresh();
        $this->assertSame('Arena Nusantara Updated', $venue->name);
        $this->assertCount(2, $venue->gallery ?? []);
        $this->assertCount(2, $venue->gallery_urls);
        Storage::disk('public')->assertExists($venue->gallery[0]);

        // Court update
        $this->actingAs($admin)->put(route('admin.courts.update', $court), [
            'name' => 'Lapangan Padel VIP',
            'sport_type' => 'padel',
            'surface_type' => 'Pro Turf',
            'price_per_hour' => 220000,
            'weekend_price_per_hour' => 280000,
            'capacity' => 6,
            'is_active' => 1,
        ])->assertSessionHasNoErrors();
        $this->assertSame('Lapangan Padel VIP', $court->fresh()->name);

        // Schedules & CourtBlock
        $blockDate = now()->addDays(2)->toDateString();
        $this->actingAs($admin)->get(route('admin.schedules.index', ['venue_id' => $venue->id, 'date' => $blockDate]))->assertStatus(200);
        $this->actingAs($admin)->post(route('admin.schedules.blocks.store'), [
            'court_id' => $court->id,
            'block_date' => $blockDate,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'reason' => 'Turnamen Internal',
        ])->assertSessionHasNoErrors();

        $block = CourtBlock::firstOrFail();
        $this->actingAs($admin)->delete(route('admin.schedules.blocks.destroy', $block))->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('court_blocks', ['id' => $block->id]);

        // Customer toggleStatus & login rejection when is_active === false
        $this->actingAs($admin)->patch(route('admin.customers.toggle', $customer))->assertSessionHasNoErrors();
        $this->assertFalse($customer->fresh()->is_active);

        $this->post('/logout');
        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'UserPass123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Notifications
        $notif = AdminNotification::create([
            'title' => 'Tes Notif',
            'message' => 'Pesan tes',
            'is_read' => false,
        ]);
        $this->actingAs($admin)->get(route('admin.notifications.index'))->assertStatus(200)->assertSee('Tes Notif');
        $this->actingAs($admin)->patch(route('admin.notifications.read', $notif))->assertSessionHasNoErrors();
        $this->assertTrue($notif->fresh()->is_read);

        // Settings update
        $this->actingAs($admin)->get(route('admin.settings.index'))->assertStatus(200);
        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'name' => 'Super Admin Updated',
            'phone' => '08111112222',
            'current_password' => 'AdminPass123',
            'new_password' => 'NewAdminPass123',
            'new_password_confirmation' => 'NewAdminPass123',
        ])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('NewAdminPass123', $admin->fresh()->password));

        // Report CSV & Dashboard metrics
        Booking::create([
            'booking_code' => 'JBR-CSV-001',
            'user_id' => $customer->id,
            'court_id' => $court->id,
            'customer_name' => $customer->name,
            'customer_phone' => '08123456789',
            'customer_email' => $customer->email,
            'booking_date' => now()->toDateString(),
            'start_time' => '15:00:00',
            'end_time' => '16:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 220000,
            'discount_amount' => 0,
            'total_price' => 220000,
            'payment_type' => 'full',
            'paid_amount' => 220000,
            'payment_status' => 'paid',
            'booking_status' => 'confirmed',
            'payment_method' => 'QRIS',
        ]);

        Booking::create([
            'booking_code' => 'JBR-UNPAID-002',
            'user_id' => $customer->id,
            'court_id' => $court->id,
            'customer_name' => $customer->name,
            'customer_phone' => '08123456789',
            'customer_email' => $customer->email,
            'booking_date' => now()->toDateString(),
            'start_time' => '16:00:00',
            'end_time' => '17:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 220000,
            'discount_amount' => 0,
            'total_price' => 220000,
            'payment_type' => 'full',
            'paid_amount' => 220000,
            'payment_status' => 'unpaid',
            'booking_status' => 'pending',
            'payment_method' => 'QRIS',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('220,000');

        $csvResponse = $this->actingAs($admin)->get(route('admin.reports.bookings.csv'));
        $csvResponse->assertStatus(200);
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('JBR-CSV-001', $csvContent);
        $this->assertStringNotContainsString('JBR-UNPAID-002', $csvContent);
    }
}
