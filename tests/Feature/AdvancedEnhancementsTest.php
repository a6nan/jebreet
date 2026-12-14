<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtBlock;
use App\Models\User;
use App\Models\Venue;
use Database\Seeders\JebreetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdvancedEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    private function createVenueAndDynamicCourt(): array
    {
        $venue = Venue::create([
            'name' => 'Jebreet Dynamic Arena',
            'slug' => 'jebreet-dynamic-arena',
            'city' => 'Surabaya',
            'address' => 'Jl. Ketintang Selatan No. 5',
            'open_time' => '08:00:00',
            'close_time' => '23:00:00',
            'facilities' => ['Parkir'],
            'allow_reschedule' => true,
            'reschedule_deadline_hours' => 24,
            'allow_cancellation' => true,
            'is_active' => true,
        ]);

        $court = Court::create([
            'venue_id' => $venue->id,
            'name' => 'Court Dynamic 1',
            'sport_type' => 'futsal',
            'surface_type' => 'Sintetis',
            'price_per_hour' => 100000,
            'weekend_price_per_hour' => 120000,
            'happy_hour_discount_percent' => 20,
            'peak_hour_surcharge_percent' => 15,
            'capacity' => 10,
            'is_active' => true,
        ]);

        return [$venue, $court];
    }

    public function test_seeder_sets_happy_and_peak_hour_defaults_and_admin_can_configure_them(): void
    {
        $this->seed(JebreetSeeder::class);

        $court = Court::firstOrFail();
        $this->assertSame(20, $court->happy_hour_discount_percent);
        $this->assertSame(15, $court->peak_hour_surcharge_percent);

        $admin = User::where('role', 'admin')->firstOrFail();
        $venue = $court->venue;

        $this->actingAs($admin)->post(route('admin.courts.store', $venue), [
            'name' => 'Court New Dynamic',
            'sport_type' => 'padel',
            'surface_type' => 'Turf',
            'price_per_hour' => 200000,
            'weekend_price_per_hour' => 240000,
            'happy_hour_discount_percent' => 25,
            'peak_hour_surcharge_percent' => 30,
            'capacity' => 4,
        ])->assertSessionHasNoErrors();

        $newCourt = Court::where('name', 'Court New Dynamic')->firstOrFail();
        $this->assertSame(25, $newCourt->happy_hour_discount_percent);
        $this->assertSame(30, $newCourt->peak_hour_surcharge_percent);

        $this->actingAs($admin)->put(route('admin.courts.update', $newCourt), [
            'name' => 'Court New Dynamic',
            'sport_type' => 'padel',
            'surface_type' => 'Turf',
            'price_per_hour' => 200000,
            'weekend_price_per_hour' => 240000,
            'happy_hour_discount_percent' => 10,
            'peak_hour_surcharge_percent' => 20,
            'capacity' => 4,
            'is_active' => 1,
        ])->assertSessionHasNoErrors();

        $newCourt->refresh();
        $this->assertSame(10, $newCourt->happy_hour_discount_percent);
        $this->assertSame(20, $newCourt->peak_hour_surcharge_percent);
    }

    public function test_dynamic_pricing_calculates_happy_hour_normal_and_peak_hour_rates(): void
    {
        config()->set('services.midtrans.server_key', 'test-server-key');
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-dyn-1',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-dyn-1',
            ], 201),
        ]);

        [$venue, $court] = $this->createVenueAndDynamicCourt();
        $user = User::factory()->create(['role' => 'user', 'email_verified_at' => now()]);

        $weekday = now()->addDays(7);
        while ($weekday->isWeekend()) {
            $weekday->addDay();
        }
        $dateStr = $weekday->toDateString();

        // Unit checks on Court::priceForDateAndHour
        $this->assertEquals(80000, $court->priceForDateAndHour($dateStr, 9));  // Happy Hour -20%
        $this->assertEquals(100000, $court->priceForDateAndHour($dateStr, 15)); // Normal
        $this->assertEquals(115000, $court->priceForDateAndHour($dateStr, 19)); // Peak Hour +15%

        // BookingController@create shows dynamic prices and labels
        $this->actingAs($user)
            ->get(route('bookings.create', ['venue' => $venue, 'date' => $dateStr, 'court_id' => $court->id]))
            ->assertStatus(200)
            ->assertSee('Happy Hour')
            ->assertSee('Peak Hour')
            ->assertSee('80.000')
            ->assertSee('115.000');

        // Book 17:00 (100k) + 18:00 (115k Peak) = 215,000
        $this->actingAs($user)
            ->post(route('bookings.store', $venue), [
                'court_id' => $court->id,
                'booking_date' => $dateStr,
                'hours' => [17, 18],
                'customer_mode' => 'account',
                'payment_type' => 'full',
                'payment_method' => 'QRIS',
            ])
            ->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertEquals(215000, (float) $booking->subtotal_price);
        $this->assertEquals(215000, (float) $booking->total_price);
        $this->assertSame(21, $booking->points_earned);
    }

    public function test_jebreet_points_redemption_badges_and_idempotent_awarding(): void
    {
        Mail::fake();
        config()->set('services.midtrans.server_key', 'test-server-key');
        config()->set('services.midtrans.signature_key', 'test-server-key');

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-pts-1',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-pts-1',
            ], 201),
        ]);

        [$venue, $court] = $this->createVenueAndDynamicCourt();
        $court->update([
            'happy_hour_discount_percent' => 0,
            'peak_hour_surcharge_percent' => 0,
        ]);

        // User starts with 800 points (MVP Legend because points >= 500)
        $user = User::factory()->create([
            'role' => 'user',
            'points' => 800,
            'email_verified_at' => now(),
        ]);
        $this->assertSame('MVP Legend', $user->badge);

        $rookie = User::factory()->create(['role' => 'user', 'points' => 20]);
        $this->assertSame('Rookie', $rookie->badge);

        $regular = User::factory()->create(['role' => 'user', 'points' => 150]);
        $this->assertSame('Regular Player', $regular->badge);

        $weekday = now()->addDays(7);
        while ($weekday->isWeekend()) {
            $weekday->addDay();
        }
        $dateStr = $weekday->toDateString();

        // Subtotal = 100,000 (1 hour). Voucher JEBREET10 = -10,000 => after voucher = 90,000.
        // Max points discount = 50% * 90,000 = 45,000 => max 450 points.
        // User has 800 points -> 450 points used, 350 remaining.
        // Total price = 90,000 - 45,000 = 45,000 -> points_earned = floor(45000 / 10000) = 4.
        $this->actingAs($user)
            ->post(route('bookings.store', $venue), [
                'court_id' => $court->id,
                'booking_date' => $dateStr,
                'hours' => [15],
                'voucher_code' => 'JEBREET10',
                'use_points' => 1,
                'customer_mode' => 'account',
                'payment_type' => 'full',
                'payment_method' => 'QRIS',
            ])
            ->assertRedirect();

        $booking = Booking::firstOrFail();
        $user->refresh();

        $this->assertSame(450, $booking->points_used);
        $this->assertEquals(45000, (float) $booking->points_discount);
        $this->assertSame(4, $booking->points_earned);
        $this->assertEquals(45000, (float) $booking->total_price);
        $this->assertSame(350, $user->points);

        // First Midtrans callback marks paid and awards 4 points -> 354
        $gross = '45000.00';
        $sig = hash('sha512', $booking->booking_code.'200'.$gross.'test-server-key');
        $this->postJson('/midtrans/callback', [
            'order_id' => $booking->booking_code,
            'status_code' => '200',
            'gross_amount' => $gross,
            'signature_key' => $sig,
            'transaction_status' => 'settlement',
        ])->assertStatus(200);

        $this->assertSame(354, $user->fresh()->points);

        // Duplicate webhook call must NOT award points a second time (idempotent)
        $this->postJson('/midtrans/callback', [
            'order_id' => $booking->booking_code,
            'status_code' => '200',
            'gross_amount' => $gross,
            'signature_key' => $sig,
            'transaction_status' => 'settlement',
        ])->assertStatus(200);

        $this->assertSame(354, $user->fresh()->points);

        // Manual confirmPayment (bookings.pay) when already paid must NOT double-award either
        $this->actingAs($user->fresh())->post(route('bookings.pay', $booking));
        $this->assertSame(354, $user->fresh()->points);

        $this->actingAs($user->fresh())
            ->get(route('bookings.index'))
            ->assertStatus(200)
            ->assertSee('354');
    }

    public function test_gemini_chat_injects_live_slot_availability_and_booking_links(): void
    {
        config()->set('services.gemini.key', 'fake-gemini-key');
        config()->set('services.gemini.model', 'gemini-3.5-flash');

        [$venue, $court] = $this->createVenueAndDynamicCourt();
        $user = User::factory()->create(['role' => 'user']);
        $tomorrow = now()->addDay()->toDateString();

        // Book 19:00-20:00 and block 10:00-11:00 tomorrow
        Booking::create([
            'booking_code' => 'JBR-CHAT-001',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '0812345',
            'customer_email' => $user->email,
            'booking_date' => $tomorrow,
            'start_time' => '19:00:00',
            'end_time' => '20:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 115000,
            'discount_amount' => 0,
            'total_price' => 115000,
            'payment_type' => 'full',
            'paid_amount' => 115000,
            'payment_status' => 'paid',
            'booking_status' => 'confirmed',
            'payment_method' => 'QRIS',
        ]);

        CourtBlock::create([
            'court_id' => $court->id,
            'block_date' => $tomorrow,
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'reason' => 'Perawatan',
        ]);

        $capturedInstruction = '';
        Http::fake(function ($request) use (&$capturedInstruction) {
            $capturedInstruction = (string) data_get($request->data(), 'system_instruction.parts.0.text');

            return Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Besok tersedia jam 09:00 Happy Hour! <a href="http://localhost/venues/jebreet-dynamic-arena/book">Booking Sekarang</a>'],
                            ],
                        ],
                    ],
                ],
            ], 200);
        });

        $response = $this->postJson(route('chat.gemini'), [
            'message' => 'Besok ada lapangan futsal kosong jam berapa?',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['reply']);

        $this->assertStringContainsString("Slot Kosong Besok ({$tomorrow})", $capturedInstruction);
        $this->assertStringContainsString(route('bookings.create', $venue), $capturedInstruction);
        $this->assertStringContainsString('09:00', $capturedInstruction);
        $this->assertStringContainsString('Happy Hour', $capturedInstruction);
        $this->assertStringContainsString('Peak Hour', $capturedInstruction);

        // Verify booked 19:00 and blocked 10:00 are excluded from tomorrow's available slots line
        preg_match('/Slot Kosong Besok \([^)]+\): ([^\n]+)/', $capturedInstruction, $matches);
        $tomorrowLine = $matches[1] ?? '';
        $this->assertStringNotContainsString('19:00', $tomorrowLine);
        $this->assertStringNotContainsString('10:00', $tomorrowLine);
        $this->assertStringContainsString('18:00', $tomorrowLine);
    }
}
