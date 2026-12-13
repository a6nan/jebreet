<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmedMail;
use App\Mail\BookingInvoiceMail;
use App\Mail\BookingRefundMail;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\Court;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityFixesTest extends TestCase
{
    use RefreshDatabase;

    private function seedVenueAndCourt(bool $venueActive = true, bool $courtActive = true): array
    {
        $venue = Venue::create([
            'name' => 'Jebreet Security Arena',
            'slug' => 'jebreet-security-arena',
            'city' => 'Surabaya',
            'address' => 'Jl. Ketintang No. 99',
            'open_time' => '08:00:00',
            'close_time' => '22:00:00',
            'facilities' => ['Parkir'],
            'allow_reschedule' => true,
            'reschedule_deadline_hours' => 24,
            'allow_cancellation' => true,
            'is_active' => $venueActive,
        ]);

        $court = Court::create([
            'venue_id' => $venue->id,
            'name' => 'Court Sec 1',
            'sport_type' => 'futsal',
            'surface_type' => 'Turf',
            'price_per_hour' => 100000,
            'weekend_price_per_hour' => 150000,
            'capacity' => 10,
            'is_active' => $courtActive,
        ]);

        return [$venue, $court];
    }

    public function test_gemini_uses_header_auth_with_vertex_fallback_for_aq_keys_and_rate_limits(): void
    {
        config()->set('services.gemini.key', 'AQ.FakeVertexKey12345');
        config()->set('services.gemini.model', 'gemini-3.5-flash-lite');

        $calledUrls = [];
        $capturedHeaders = [];

        Http::fake(function ($request) use (&$calledUrls, &$capturedHeaders) {
            $calledUrls[] = $request->url();
            $capturedHeaders[] = $request->header('x-goog-api-key');

            if (str_contains($request->url(), 'generativelanguage.googleapis.com')) {
                return Http::response(['error' => ['message' => 'Not found']], 404);
            }

            return Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => 'Halo dari fallback Vertex!']]],
                ]],
            ], 200);
        });

        $this->postJson(route('chat.gemini'), ['message' => 'Halo'])
            ->assertStatus(200)
            ->assertJson(['reply' => 'Halo dari fallback Vertex!']);

        $this->assertCount(2, $calledUrls);
        $this->assertStringStartsWith('https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent', $calledUrls[0]);
        $this->assertStringStartsWith('https://aiplatform.googleapis.com/v1/publishers/google/models/gemini-3.5-flash-lite:generateContent', $calledUrls[1]);
        $this->assertStringNotContainsString('key=', $calledUrls[0]);
        $this->assertSame(['AQ.FakeVertexKey12345'], $capturedHeaders[0]);

        // Remaining 9 requests within throttle:10,1 succeed, 11th returns 429
        for ($i = 0; $i < 9; $i++) {
            $this->postJson(route('chat.gemini'), ['message' => 'Ping'])->assertStatus(200);
        }

        $this->postJson(route('chat.gemini'), ['message' => 'Too many'])->assertStatus(429);
    }

    public function test_otp_and_password_reset_invalidate_code_after_five_failures(): void
    {
        $verifyUser = User::factory()->unverified()->create([
            'otp_code' => '123456',
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->withSession(['otp_email' => $verifyUser->email])
                ->post(route('otp.verify'), ['otp_code' => '000000'])
                ->assertSessionHasErrors('otp_code');
        }

        $verifyUser->refresh();
        $this->assertNull($verifyUser->otp_code);
        $this->assertNull($verifyUser->otp_expires_at);

        $resetUser = User::factory()->create([
            'otp_code' => '654321',
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->withSession(['reset_email' => $resetUser->email])
                ->post(route('password.update'), [
                    'otp_code' => '999999',
                    'password' => 'newpassword123',
                    'password_confirmation' => 'newpassword123',
                ])
                ->assertSessionHasErrors('otp_code');
        }

        $resetUser->refresh();
        $this->assertNull($resetUser->otp_code);
        $this->assertNull($resetUser->otp_expires_at);
    }

    public function test_deactivated_user_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $this->actingAs($user)->get(route('profile.index'))->assertStatus(200);

        $user->update(['is_active' => false]);

        $this->actingAs($user->fresh())
            ->get(route('profile.index'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_booking_validation_and_reschedule_cancel_guards(): void
    {
        [$venue, $court] = $this->seedVenueAndCourt();
        $user = User::factory()->create(['role' => 'user']);

        $weekday = now()->addDays(7);
        while ($weekday->isWeekend()) {
            $weekday->addDay();
        }
        $weekend = $weekday->copy();
        while (! $weekend->isWeekend()) {
            $weekend->addDay();
        }

        // Out-of-hours booking (06:00 when venue opens at 08:00) is rejected
        $this->actingAs($user)
            ->post(route('bookings.store', $venue), [
                'court_id' => $court->id,
                'booking_date' => $weekday->toDateString(),
                'hours' => [6],
                'customer_mode' => 'account',
                'payment_type' => 'full',
                'payment_method' => 'QRIS',
            ])
            ->assertSessionHasErrors('hours');

        // Inactive court booking fails with 404
        $court->update(['is_active' => false]);
        $this->actingAs($user)
            ->post(route('bookings.store', $venue), [
                'court_id' => $court->id,
                'booking_date' => $weekday->toDateString(),
                'hours' => [10],
                'customer_mode' => 'account',
                'payment_type' => 'full',
                'payment_method' => 'QRIS',
            ])
            ->assertStatus(404);
        $court->update(['is_active' => true]);

        // Inactive venue booking fails with 404
        $venue->update(['is_active' => false]);
        $this->actingAs($user)
            ->post(route('bookings.store', $venue), [
                'court_id' => $court->id,
                'booking_date' => $weekday->toDateString(),
                'hours' => [10],
                'customer_mode' => 'account',
                'payment_type' => 'full',
                'payment_method' => 'QRIS',
            ])
            ->assertStatus(404);
        $venue->update(['is_active' => true]);

        // Weekday booking cannot reschedule to more expensive weekend rate
        $booking = Booking::create([
            'booking_code' => 'JBR-SEC-001',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '0812345',
            'customer_email' => $user->email,
            'booking_date' => $weekday->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'payment_type' => 'full',
            'paid_amount' => 100000,
            'payment_status' => 'paid',
            'booking_status' => 'confirmed',
            'payment_method' => 'QRIS',
        ]);

        $this->actingAs($user)
            ->post(route('bookings.reschedule', $booking), [
                'new_date' => $weekend->toDateString(),
                'new_start_hour' => 10,
            ])
            ->assertSessionHasErrors('reschedule');

        // Completed booking cannot be rescheduled or cancelled
        $booking->update(['booking_status' => 'completed']);
        $this->actingAs($user)
            ->post(route('bookings.reschedule', $booking), [
                'new_date' => $weekday->copy()->addDay()->toDateString(),
                'new_start_hour' => 11,
            ])
            ->assertSessionHasErrors('reschedule');

        $this->actingAs($user)
            ->post(route('bookings.cancel', $booking))
            ->assertSessionHasErrors('cancel');
    }

    public function test_midtrans_webhook_rejects_empty_key_wrong_amount_and_replay_or_late_expire(): void
    {
        Mail::fake();
        [, $court] = $this->seedVenueAndCourt();
        $user = User::factory()->create(['role' => 'user']);

        $booking = Booking::create([
            'booking_code' => 'JBR-MID-001',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '0812345',
            'customer_email' => $user->email,
            'booking_date' => now()->addDays(2)->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'payment_type' => 'full',
            'paid_amount' => 100000,
            'payment_status' => 'unpaid',
            'booking_status' => 'pending',
            'payment_method' => 'QRIS',
        ]);

        // Empty server & signature key must reject signature even with matching empty-key hash
        config()->set('services.midtrans.server_key', '');
        config()->set('services.midtrans.signature_key', '');
        $emptyKeySig = hash('sha512', $booking->booking_code.'200100000.00');
        $this->postJson('/midtrans/callback', [
            'order_id' => $booking->booking_code,
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'signature_key' => $emptyKeySig,
            'transaction_status' => 'settlement',
        ])->assertStatus(403);

        config()->set('services.midtrans.server_key', 'test-server-key');
        config()->set('services.midtrans.signature_key', 'test-server-key');

        // Mismatched gross_amount is rejected with 422
        $wrongSig = hash('sha512', $booking->booking_code.'2001.00'.'test-server-key');
        $this->postJson('/midtrans/callback', [
            'order_id' => $booking->booking_code,
            'status_code' => '200',
            'gross_amount' => '1.00',
            'signature_key' => $wrongSig,
            'transaction_status' => 'settlement',
        ])->assertStatus(422);

        // Valid settlement marks paid and sends 1 email + 1 notification
        $validSig = hash('sha512', $booking->booking_code.'200100000.00'.'test-server-key');
        $this->postJson('/midtrans/callback', [
            'order_id' => $booking->booking_code,
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'signature_key' => $validSig,
            'transaction_status' => 'settlement',
        ])->assertStatus(200);

        $this->assertSame('paid', $booking->fresh()->payment_status);
        Mail::assertSent(BookingConfirmedMail::class, 1);
        $this->assertSame(1, AdminNotification::count());

        // Replay settlement does NOT send duplicate email or notification
        $this->postJson('/midtrans/callback', [
            'order_id' => $booking->booking_code,
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'signature_key' => $validSig,
            'transaction_status' => 'settlement',
        ])->assertStatus(200);

        Mail::assertSent(BookingConfirmedMail::class, 1);
        $this->assertSame(1, AdminNotification::count());

        // Late expire event cannot overwrite an already-paid booking
        $expireSig = hash('sha512', $booking->booking_code.'202100000.00'.'test-server-key');
        $this->postJson('/midtrans/callback', [
            'order_id' => $booking->booking_code,
            'status_code' => '202',
            'gross_amount' => '100000.00',
            'signature_key' => $expireSig,
            'transaction_status' => 'expire',
        ])->assertStatus(200);

        $this->assertSame('paid', $booking->fresh()->payment_status);
        $this->assertSame('confirmed', $booking->fresh()->booking_status);
    }

    public function test_admin_csv_export_neutralizes_formula_cells(): void
    {
        [, $court] = $this->seedVenueAndCourt();
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        Booking::create([
            'booking_code' => 'JBR-CSV-INJ',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => '=CMD("calc")',
            'customer_phone' => '+0812345',
            'customer_email' => 'evil@example.com',
            'booking_date' => now()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'payment_type' => 'full',
            'paid_amount' => 100000,
            'payment_status' => 'paid',
            'booking_status' => 'confirmed',
            'payment_method' => 'QRIS',
        ]);

        $csv = $this->actingAs($admin)
            ->get(route('admin.reports.bookings.csv'))
            ->assertStatus(200)
            ->streamedContent();

        $this->assertStringContainsString("'=CMD(\"\"calc\"\")", $csv);
        $this->assertStringContainsString("'+0812345", $csv);
    }

    public function test_invoice_and_ereceipt_emails_plus_printable_receipt_page(): void
    {
        Mail::fake();
        config()->set('services.midtrans.server_key', 'test-server-key');
        config()->set('services.midtrans.is_production', false);

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-inv-1',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-inv-1',
            ], 201),
            'https://api.sandbox.midtrans.com/v2/*' => Http::response([
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
            ], 200),
        ]);

        [$venue, $court] = $this->seedVenueAndCourt();
        $user = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $weekday = now()->addDays(5);
        while ($weekday->isWeekend()) {
            $weekday->addDay();
        }

        // Checkout page displays user email and custom-customer toggle wrapper
        $this->actingAs($user)
            ->get(route('bookings.create', $venue))
            ->assertStatus(200)
            ->assertSee($user->email)
            ->assertSee('id="custom-customer-fields"', false);

        // Booking creation sends BookingInvoiceMail and flashes recipient email
        $response = $this->actingAs($user)
            ->post(route('bookings.store', $venue), [
                'court_id' => $court->id,
                'booking_date' => $weekday->toDateString(),
                'hours' => [10],
                'customer_mode' => 'account',
                'payment_type' => 'full',
                'payment_method' => 'QRIS',
            ]);

        $response->assertRedirect();
        $this->assertStringContainsString($user->email, (string) session('status'));

        $booking = Booking::firstOrFail();
        Mail::assertSent(BookingInvoiceMail::class, fn ($mail) => $mail->hasTo($user->email));
        Mail::assertNotSent(BookingConfirmedMail::class);

        // Resend email before payment sends BookingInvoiceMail again; other users get 403
        $this->actingAs($otherUser)
            ->post(route('bookings.resend-email', $booking))
            ->assertStatus(403);

        $this->actingAs($user)
            ->post(route('bookings.resend-email', $booking))
            ->assertRedirect()
            ->assertSessionHas('status', "Invoice berhasil dikirim ulang ke {$user->email}.");

        Mail::assertSent(BookingInvoiceMail::class, 2);

        $invoiceHtml = (new BookingInvoiceMail($booking))->render();
        $this->assertStringContainsString('INVOICE PEMBAYARAN', $invoiceHtml);
        $this->assertStringContainsString('Bayar Sekarang', $invoiceHtml);

        // Manual payment check sends BookingConfirmedMail on transition to paid
        $this->actingAs($user)
            ->post(route('bookings.pay', $booking))
            ->assertSessionHasNoErrors();

        Mail::assertSent(BookingConfirmedMail::class, 1);

        // Resend email after payment sends BookingConfirmedMail
        $this->actingAs($user)
            ->post(route('bookings.resend-email', $booking))
            ->assertRedirect()
            ->assertSessionHas('status', "E-Receipt berhasil dikirim ulang ke {$user->email}.");

        Mail::assertSent(BookingConfirmedMail::class, 2);

        // Admin manual status update to paid also triggers BookingConfirmedMail on new payment
        $manualBooking = Booking::create([
            'booking_code' => 'JBR-ADM-MAIL',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '0812345',
            'customer_email' => 'custom@example.com',
            'booking_date' => $weekday->copy()->addDay()->toDateString(),
            'start_time' => '11:00:00',
            'end_time' => '12:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'payment_type' => 'full',
            'paid_amount' => 100000,
            'payment_status' => 'unpaid',
            'booking_status' => 'pending',
            'payment_method' => 'BCA_VA',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.status', $manualBooking), [
                'booking_status' => 'confirmed',
                'payment_status' => 'paid',
            ])
            ->assertSessionHasNoErrors();

        Mail::assertSent(BookingConfirmedMail::class, fn ($mail) => $mail->hasTo('custom@example.com'));

        // Printable receipt route: owner & admin allowed, other user 403
        $this->actingAs($user)
            ->get(route('bookings.receipt', $booking))
            ->assertStatus(200)
            ->assertSee('E-Receipt Pembayaran Resmi')
            ->assertSee($booking->booking_code)
            ->assertSee('100.000');

        $this->actingAs($admin)
            ->get(route('bookings.receipt', $booking))
            ->assertStatus(200);

        $this->actingAs($otherUser)
            ->get(route('bookings.receipt', $booking))
            ->assertStatus(403);
    }

    public function test_gemini_joins_multipart_response_parses_requested_date_and_keeps_session_history(): void
    {
        config()->set('services.gemini.key', 'AQ.FakeKey123');
        config()->set('services.gemini.model', 'gemini-3.5-flash-lite');

        $this->seedVenueAndCourt();
        $targetDate = now()->addDays(9);
        $dateIso = $targetDate->toDateString();
        $indonesianMonths = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $datePhrase = $targetDate->day.' '.$indonesianMonths[$targetDate->month];

        $capturedRequests = [];
        Http::fake(function ($request) use (&$capturedRequests) {
            $capturedRequests[] = $request->data();

            return Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [
                            ['thought' => true, 'text' => 'internal reasoning should stay hidden'],
                            ['text' => 'Ada slot kosong di '],
                            ['text' => 'Jebreet Security Arena untuk tanggal tersebut.'],
                        ],
                    ],
                ]],
            ], 200);
        });

        $this->postJson(route('chat.gemini'), [
            'message' => "Carikan lapangan untuk {$datePhrase}",
        ])
            ->assertStatus(200)
            ->assertJson([
                'reply' => 'Ada slot kosong di Jebreet Security Arena untuk tanggal tersebut.',
            ]);

        $this->assertCount(1, $capturedRequests);
        $this->assertStringContainsString(
            "Slot Kosong Tanggal {$dateIso}:",
            (string) data_get($capturedRequests[0], 'system_instruction.parts.0.text')
        );

        // Second message in the same session includes prior user + model turns
        $this->postJson(route('chat.gemini'), [
            'message' => 'Harganya berapa?',
        ])->assertStatus(200);

        $this->assertCount(2, $capturedRequests);
        $secondContents = data_get($capturedRequests[1], 'contents');
        $this->assertCount(3, $secondContents);
        $this->assertSame('user', $secondContents[0]['role']);
        $this->assertSame('model', $secondContents[1]['role']);
        $this->assertSame('Ada slot kosong di Jebreet Security Arena untuk tanggal tersebut.', $secondContents[1]['parts'][0]['text']);
        $this->assertSame('user', $secondContents[2]['role']);
        $this->assertSame('Harganya berapa?', $secondContents[2]['parts'][0]['text']);
    }

    public function test_manual_refund_request_approval_proof_access_rejection_and_revenue_adjustment(): void
    {
        Mail::fake();
        Storage::fake('local');

        [$venue, $court] = $this->seedVenueAndCourt();
        $user = User::factory()->create(['role' => 'user', 'points' => 15]);
        $otherUser = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        // 1. Unpaid booking cannot request refund
        $unpaidBooking = Booking::create([
            'booking_code' => 'JBR-REF-UNPAID',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '0812345',
            'customer_email' => $user->email,
            'booking_date' => now()->addDays(3)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'payment_type' => 'full',
            'paid_amount' => 100000,
            'payment_status' => 'unpaid',
            'booking_status' => 'pending',
            'payment_method' => 'QRIS',
        ]);

        $this->actingAs($user)
            ->post(route('bookings.refund.request', $unpaidBooking), [
                'refund_bank_name' => 'BCA',
                'refund_account_number' => '1234567890',
                'refund_account_holder' => $user->name,
                'refund_reason' => 'Berubah rencana',
            ])
            ->assertSessionHasErrors('refund');

        // 2. Paid booking at non-refundable venue is rejected
        $venue->update(['allow_cancellation' => false]);
        $paidBooking = Booking::create([
            'booking_code' => 'JBR-REF-PAID',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '0812345',
            'customer_email' => $user->email,
            'booking_date' => now()->addDays(4)->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 100000,
            'discount_amount' => 0,
            'points_earned' => 10,
            'total_price' => 100000,
            'payment_type' => 'full',
            'paid_amount' => 100000,
            'payment_status' => 'paid',
            'booking_status' => 'confirmed',
            'payment_method' => 'BCA_VA',
        ]);

        $this->actingAs($user)
            ->post(route('bookings.refund.request', $paidBooking), [
                'refund_bank_name' => 'BCA',
                'refund_account_number' => '1234567890',
                'refund_account_holder' => $user->name,
                'refund_reason' => 'Hujan deras',
            ])
            ->assertSessionHasErrors('refund');

        // 3. Re-enable cancellation: customer submits refund -> booking cancelled + AdminNotification created
        $venue->update(['allow_cancellation' => true]);

        $this->actingAs($user)
            ->post(route('bookings.refund.request', $paidBooking), [
                'refund_bank_name' => 'BCA',
                'refund_account_number' => '1234567890',
                'refund_account_holder' => $user->name,
                'refund_reason' => 'Ada agenda mendadak',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        $paidBooking->refresh();
        $this->assertSame('cancelled', $paidBooking->booking_status);
        $this->assertSame('requested', $paidBooking->refund_status);
        $this->assertSame('100000.00', $paidBooking->refund_amount);
        $this->assertDatabaseHas('admin_notifications', [
            'title' => 'Pengajuan Refund: JBR-REF-PAID',
        ]);

        // Admin queue displays the request
        $this->actingAs($admin)
            ->get(route('admin.bookings.index', ['filter' => 'refund']))
            ->assertStatus(200)
            ->assertSee('JBR-REF-PAID')
            ->assertSee('1234567890');

        // 4. Admin uploads transfer proof and approves refund -> completed, email sent, points reversed, dashboard net revenue updated
        $proofFile = UploadedFile::fake()->image('bukti-tf.png', 200, 200);

        $this->actingAs($admin)
            ->post(route('admin.bookings.refund.approve', $paidBooking), [
                'refund_amount' => 100000,
                'refund_proof' => $proofFile,
                'refund_admin_note' => 'Transfer BCA ref 998877',
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status');

        $paidBooking->refresh();
        $this->assertSame('completed', $paidBooking->refund_status);
        $this->assertNotNull($paidBooking->refund_proof);
        $this->assertTrue(Storage::disk('local')->exists($paidBooking->refund_proof));
        $this->assertSame(5, $user->fresh()->points);

        Mail::assertSent(BookingRefundMail::class, fn ($mail) => $mail->hasTo($user->email));
        $refundHtml = (new BookingRefundMail($paidBooking))->render();
        $this->assertStringContainsString('Refund Selesai', $refundHtml);
        $this->assertStringContainsString('Transfer BCA ref 998877', $refundHtml);

        // Private proof access: owner & admin 200, unrelated user 403
        $this->actingAs($user)
            ->get(route('bookings.refund-proof', $paidBooking))
            ->assertStatus(200);
        $this->actingAs($admin)
            ->get(route('bookings.refund-proof', $paidBooking))
            ->assertStatus(200);
        $this->actingAs($otherUser)
            ->get(route('bookings.refund-proof', $paidBooking))
            ->assertStatus(403);

        // Dashboard net revenue subtracts completed refund (100k paid - 100k refunded = 0)
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertViewHas('totalRevenue', 0.0);

        // 5. Rejection flow + customer re-submission
        $dpBooking = Booking::create([
            'booking_code' => 'JBR-REF-DP',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '0812345',
            'customer_email' => $user->email,
            'booking_date' => now()->addDays(5)->toDateString(),
            'start_time' => '11:00:00',
            'end_time' => '12:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'payment_type' => 'dp',
            'paid_amount' => 50000,
            'payment_status' => 'dp_paid',
            'booking_status' => 'confirmed',
            'payment_method' => 'QRIS',
        ]);

        $this->actingAs($user)
            ->post(route('bookings.refund.request', $dpBooking), [
                'refund_bank_name' => 'GoPay',
                'refund_account_number' => '0812000',
                'refund_account_holder' => $user->name,
                'refund_reason' => 'Salah pilih tanggal',
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('admin.bookings.refund.reject', $dpBooking), [
                'refund_admin_note' => 'Nomor rekening salah ketik.',
            ])
            ->assertSessionHasNoErrors();

        $dpBooking->refresh();
        $this->assertSame('rejected', $dpBooking->refund_status);
        $this->assertSame('Nomor rekening salah ketik.', $dpBooking->refund_admin_note);
        Mail::assertSent(BookingRefundMail::class, 2);

        // Customer still sees re-apply form on show page and can re-submit
        $this->actingAs($user)
            ->get(route('bookings.show', $dpBooking))
            ->assertStatus(200)
            ->assertSee('Ajukan Ulang Refund')
            ->assertSee('Nomor rekening salah ketik.');

        $this->actingAs($user)
            ->post(route('bookings.refund.request', $dpBooking), [
                'refund_bank_name' => 'GoPay',
                'refund_account_number' => '0812999999',
                'refund_account_holder' => $user->name,
                'refund_reason' => 'Perbaikan nomor rekening',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('requested', $dpBooking->fresh()->refund_status);
    }

    public function test_navbar_notification_dropdown_shows_summary_and_my_bookings_link(): void
    {
        [$venue, $court] = $this->seedVenueAndCourt();
        $user = User::factory()->create(['role' => 'user']);

        // Guest does not get the authenticated notification dropdown
        $this->get(route('home'))
            ->assertStatus(200)
            ->assertDontSee('id="notif-dropdown"', false);

        // Seed unpaid + confirmed upcoming + refund requested bookings
        Booking::create([
            'booking_code' => 'JBR-NAV-1',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '0812345',
            'customer_email' => $user->email,
            'booking_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'payment_type' => 'full',
            'paid_amount' => 100000,
            'payment_status' => 'unpaid',
            'booking_status' => 'pending',
            'payment_method' => 'QRIS',
        ]);

        Booking::create([
            'booking_code' => 'JBR-NAV-2',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '0812345',
            'customer_email' => $user->email,
            'booking_date' => now()->addDays(3)->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'payment_type' => 'full',
            'paid_amount' => 100000,
            'payment_status' => 'paid',
            'booking_status' => 'confirmed',
            'payment_method' => 'QRIS',
        ]);

        Booking::create([
            'booking_code' => 'JBR-NAV-3',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $user->name,
            'customer_phone' => '0812345',
            'customer_email' => $user->email,
            'booking_date' => now()->addDays(4)->toDateString(),
            'start_time' => '11:00:00',
            'end_time' => '12:00:00',
            'duration_hours' => 1,
            'subtotal_price' => 100000,
            'discount_amount' => 0,
            'total_price' => 100000,
            'payment_type' => 'full',
            'paid_amount' => 100000,
            'payment_status' => 'paid',
            'booking_status' => 'cancelled',
            'refund_status' => 'requested',
            'payment_method' => 'QRIS',
        ]);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertStatus(200)
            ->assertSee('id="notif-toggle"', false)
            ->assertSee('id="notif-dropdown"', false)
            ->assertSee('3 aktif')
            ->assertSee('Menunggu Pembayaran')
            ->assertSee('Menunggu Pelunasan DP')
            ->assertSee('Jadwal Terkonfirmasi')
            ->assertSee('Proses Refund')
            ->assertSee($venue->name)
            ->assertSee(route('bookings.index'), false)
            ->assertSee('Lihat Lebih Lanjut');
    }
}
