<?php

namespace Tests\Feature;

use App\Mail\OtpMail;
use App\Models\Booking;
use App\Models\Court;
use App\Models\Review;
use App\Models\SportMatch;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class JebreetAppTest extends TestCase
{
    use RefreshDatabase;

    private function seedVenueAndCourt(): array
    {
        $venue = Venue::create([
            'name' => 'Jebreet Arena Test',
            'slug' => 'jebreet-arena-test',
            'city' => 'Surabaya',
            'address' => 'Jl. Ketintang No. 1',
            'open_time' => '08:00:00',
            'close_time' => '22:00:00',
            'facilities' => ['Parkir', 'Wi-Fi'],
            'reschedule_policy' => 'Maksimal H-1.',
            'cancellation_policy' => 'Bisa batal.',
            'allow_reschedule' => true,
            'reschedule_deadline_hours' => 24,
            'allow_cancellation' => true,
            'is_active' => true,
        ]);

        $court = Court::create([
            'venue_id' => $venue->id,
            'name' => 'Lapangan Futsal 1',
            'sport_type' => 'futsal',
            'surface_type' => 'Rumput Sintetis',
            'price_per_hour' => 100000,
            'weekend_price_per_hour' => 120000,
            'capacity' => 10,
            'is_active' => true,
        ]);

        return [$venue, $court];
    }

    public function test_public_pages_render_successfully(): void
    {
        [$venue] = $this->seedVenueAndCourt();

        $this->get('/')->assertStatus(200);
        $this->get('/explore')->assertStatus(200)->assertSee('Jebreet Arena Test');
        $this->get("/venues/{$venue->slug}")->assertStatus(200)->assertSee('Lapangan Futsal 1');
        $this->get('/matches')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/forgot-password')->assertStatus(200);
    }

    public function test_otp_verification_persists_email_verified_at_and_allows_relogin(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'phone' => '08123456789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('otp.verify.form'));

        Mail::assertSent(OtpMail::class);

        $user = User::where('email', 'testuser@example.com')->firstOrFail();
        $this->assertNull($user->email_verified_at);

        $this->post('/verify-otp', [
            'otp_code' => $user->otp_code,
        ])->assertRedirect(route('home'));

        $user->refresh();
        $this->assertNotNull($user->email_verified_at);
        $this->assertNull($user->otp_code);

        $this->post('/logout')->assertRedirect('/');

        $this->post('/login', [
            'email' => 'testuser@example.com',
            'password' => 'password123',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_booking_creates_midtrans_snap_token_and_callback_updates_status(): void
    {
        config()->set('services.midtrans.server_key', 'test-server-key');
        config()->set('services.midtrans.signature_key', 'test-server-key');
        config()->set('services.midtrans.client_key', 'test-client-key');
        config()->set('services.midtrans.is_production', false);

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-12345',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-12345',
            ], 201),
        ]);

        [$venue, $court] = $this->seedVenueAndCourt();
        $user = User::factory()->create(['role' => 'user']);
        $playDate = now()->addDays(3)->toDateString();

        $this->actingAs($user)
            ->post("/venues/{$venue->slug}/book", [
                'court_id' => $court->id,
                'booking_date' => $playDate,
                'hours' => [18, 19],
                'customer_mode' => 'account',
                'voucher_code' => 'JEBREET10',
                'payment_type' => 'full',
                'payment_method' => 'QRIS',
            ])
            ->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame('snap-token-12345', $booking->snap_token);
        $this->assertSame('unpaid', $booking->payment_status);
        $this->assertSame('pending', $booking->booking_status);

        // Invalid signature is rejected with 403
        $this->postJson('/midtrans/callback', [
            'order_id' => $booking->booking_code,
            'status_code' => '200',
            'gross_amount' => (string) ((int) round($booking->paid_amount)).'.00',
            'signature_key' => 'invalid-signature',
            'transaction_status' => 'settlement',
        ])->assertStatus(403);

        // Valid SHA-512 signature confirms booking
        $grossAmount = (string) ((int) round($booking->paid_amount)).'.00';
        $validSig = hash('sha512', $booking->booking_code.'200'.$grossAmount.'test-server-key');

        $this->postJson('/midtrans/callback', [
            'order_id' => $booking->booking_code,
            'status_code' => '200',
            'gross_amount' => $grossAmount,
            'signature_key' => $validSig,
            'transaction_status' => 'settlement',
        ])->assertStatus(200);

        $booking->refresh();
        $this->assertSame('paid', $booking->payment_status);
        $this->assertSame('confirmed', $booking->booking_status);

        $this->actingAs($user)
            ->get(route('bookings.show', $booking))
            ->assertStatus(200)
            ->assertSee($booking->booking_code);
    }

    public function test_reschedule_rejects_hours_outside_venue_open_hours(): void
    {
        [$venue, $court] = $this->seedVenueAndCourt();
        $user = User::factory()->create(['role' => 'user']);

        $booking = Booking::create([
            'booking_code' => 'JBR-TEST-001',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '0812345',
            'customer_email' => $user->email,
            'booking_date' => now()->addDays(3)->toDateString(),
            'start_time' => '18:00:00',
            'end_time' => '20:00:00',
            'duration_hours' => 2,
            'subtotal_price' => 200000,
            'discount_amount' => 0,
            'total_price' => 200000,
            'payment_type' => 'full',
            'paid_amount' => 200000,
            'payment_status' => 'paid',
            'booking_status' => 'confirmed',
            'payment_method' => 'QRIS',
        ]);

        // Outside close_time (21 + 2 = 23 > 22)
        $this->actingAs($user)
            ->post(route('bookings.reschedule', $booking), [
                'new_date' => now()->addDays(4)->toDateString(),
                'new_start_hour' => 21,
            ])
            ->assertSessionHasErrors('reschedule');

        // Valid hours (10..12 within 08..22) on a weekday so rate <= initial weekday rate
        $weekday = now()->addDays(4);
        while ($weekday->isWeekend()) {
            $weekday->addDay();
        }

        $this->actingAs($user)
            ->post(route('bookings.reschedule', $booking), [
                'new_date' => $weekday->toDateString(),
                'new_start_hour' => 10,
            ])
            ->assertSessionHasNoErrors();

        $booking->refresh();
        $this->assertSame('10:00:00', $booking->start_time);
        $this->assertSame('12:00:00', $booking->end_time);
        $this->assertSame(1, $booking->reschedule_count);
    }

    public function test_matchmaking_create_join_leave_and_venue_relation(): void
    {
        [$venue] = $this->seedVenueAndCourt();
        $host = User::factory()->create(['role' => 'user']);
        $guest = User::factory()->create(['role' => 'user']);

        $this->actingAs($host)->post('/matches', [
            'venue_id' => $venue->id,
            'sport_type' => 'futsal',
            'title' => 'Mabar Futsal Malam',
            'match_type' => 'open_play',
            'skill_level' => 'all',
            'match_date' => now()->addDays(2)->toDateString(),
            'start_time' => '19:00',
            'end_time' => '21:00',
            'max_players' => 2,
            'cost_per_person' => 25000,
        ])->assertSessionHasNoErrors();

        $match = SportMatch::firstOrFail();
        $this->assertSame($venue->id, $match->venue_id);

        $this->get('/matches')
            ->assertStatus(200)
            ->assertSee('Mabar Futsal Malam')
            ->assertSee('Jebreet Arena Test');

        $this->actingAs($guest)->post(route('matches.join', $match))->assertSessionHasNoErrors();
        $this->assertSame('full', $match->fresh()->status);

        $this->actingAs($guest)->post(route('matches.leave', $match))->assertSessionHasNoErrors();
        $this->assertSame('open', $match->fresh()->status);
    }

    public function test_admin_pages_are_protected_and_work_for_admin(): void
    {
        [$venue, $court] = $this->seedVenueAndCourt();
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('admin12345'),
        ]);

        $booking = Booking::create([
            'booking_code' => 'JBR-ADM-001',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '0812345',
            'customer_email' => $user->email,
            'booking_date' => now()->subDay()->toDateString(),
            'start_time' => '18:00:00',
            'end_time' => '19:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'payment_type' => 'full',
            'paid_amount' => 100000,
            'payment_status' => 'paid',
            'booking_status' => 'completed',
            'payment_method' => 'QRIS',
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'venue_id' => $venue->id,
            'rating' => 5,
            'comment' => 'Mantap!',
            'is_visible' => true,
        ]);

        // Normal user blocked
        $this->actingAs($user)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($user)->get('/admin/customers')->assertStatus(403);
        $this->actingAs($user)->get('/admin/reviews')->assertStatus(403);

        // Admin allowed on all admin routes
        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/venues')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/bookings')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/reviews')->assertStatus(200)->assertSee('Mantap!');
        $this->actingAs($admin)->get('/admin/customers')->assertStatus(200)->assertSee($user->email);
    }
}
