<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CourtBlock;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ChatController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $apiKey = config('services.gemini.key');
        if (! $apiKey) {
            return response()->json([
                'reply' => 'Layanan chat belum tersedia saat ini.',
            ], 503);
        }

        $today = now()->toDateString();
        $tomorrow = now()->addDay()->toDateString();
        $currentHour = (int) now()->format('H');

        $venues = Venue::with(['courts' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true)
            ->get();

        $courtIds = $venues->flatMap(fn ($v) => $v->courts->pluck('id'))->all();

        $bookings = Booking::whereIn('court_id', $courtIds)
            ->where(function ($q) use ($today, $tomorrow) {
                $q->whereDate('booking_date', $today)
                    ->orWhereDate('booking_date', $tomorrow);
            })
            ->whereIn('booking_status', ['pending', 'confirmed'])
            ->get();

        $blocks = CourtBlock::whereIn('court_id', $courtIds)
            ->where(function ($q) use ($today, $tomorrow) {
                $q->whereDate('block_date', $today)
                    ->orWhereDate('block_date', $tomorrow);
            })
            ->get();

        $venuesContext = $venues->map(function ($v) use ($bookings, $blocks, $today, $tomorrow, $currentHour) {
            $openHour = (int) substr($v->open_time, 0, 2);
            $closeHour = (int) substr($v->close_time, 0, 2);
            $bookingUrl = route('bookings.create', $v);

            $courtsText = $v->courts->map(function ($c) use ($v, $bookings, $blocks, $today, $tomorrow, $currentHour, $openHour, $closeHour) {
                $buildAvailableSlots = function (string $date) use ($c, $bookings, $blocks, $today, $currentHour, $openHour, $closeHour): string {
                    $unavailable = [];

                    foreach ($bookings->where('court_id', $c->id)->filter(fn ($b) => $b->booking_date?->toDateString() === $date) as $b) {
                        $s = (int) substr($b->start_time, 0, 2);
                        $e = (int) substr($b->end_time, 0, 2);
                        for ($h = $s; $h < $e; $h++) {
                            $unavailable[] = $h;
                        }
                    }

                    foreach ($blocks->where('court_id', $c->id)->filter(fn ($blk) => $blk->block_date?->toDateString() === $date) as $blk) {
                        $s = (int) substr($blk->start_time, 0, 2);
                        $e = (int) substr($blk->end_time, 0, 2);
                        for ($h = $s; $h < $e; $h++) {
                            $unavailable[] = $h;
                        }
                    }

                    $availableList = [];
                    for ($h = $openHour; $h < $closeHour; $h++) {
                        if ($date === $today && $h <= $currentHour) {
                            continue;
                        }
                        if (in_array($h, $unavailable, true)) {
                            continue;
                        }

                        $price = $c->priceForDateAndHour($date, $h);
                        $label = $c->pricingLabelForHour($h);
                        $tag = $label ? " {$label}" : '';
                        $availableList[] = sprintf('%02d:00 (Rp%s%s)', $h, number_format($price, 0, ',', '.'), $tag);
                    }

                    return empty($availableList) ? 'Penuh / Tutup' : implode(', ', $availableList);
                };

                $todaySlots = $buildAvailableSlots($today);
                $tomorrowSlots = $buildAvailableSlots($tomorrow);
                $courtBookingUrl = route('bookings.create', ['venue' => $v, 'court_id' => $c->id]);

                return "  * {$c->name} ({$c->sport_type}, weekday dasar Rp".number_format($c->price_per_hour)
                    .', weekend dasar Rp'.number_format($c->weekend_price_per_hour ?? $c->price_per_hour)
                    .", Happy Hour 08:00-13:59 diskon {$c->happy_hour_discount_percent}%, Peak Hour 18:00-21:59 +{$c->peak_hour_surcharge_percent}%)"
                    ."\n    - Link Booking Lapangan: {$courtBookingUrl}"
                    ."\n    - Slot Kosong Hari Ini ({$today}): {$todaySlots}"
                    ."\n    - Slot Kosong Besok ({$tomorrow}): {$tomorrowSlots}";
            })->implode("\n");

            return "- {$v->name} ({$v->city}, {$v->address}), Jam: {$v->open_time}-{$v->close_time}. Link Booking Venue: {$bookingUrl}. Kebijakan Reschedule: {$v->reschedule_policy}. Kebijakan Batal: {$v->cancellation_policy}.\nLapangan & Ketersediaan Real-time:\n{$courtsText}";
        })->implode("\n\n");

        $systemPrompt = "Kamu adalah asisten customer service resmi aplikasi reservasi lapangan olahraga JEBREET! di Indonesia.\n"
            ."Tanggal hari ini: {$today}, besok: {$tomorrow}.\n"
            ."Jawab dengan ramah, ringkas, dan akurat dalam Bahasa Indonesia berdasarkan data real-time berikut:\n\n"
            ."{$venuesContext}\n\n"
            ."Aturan Penting:\n"
            ."1. Ketika user menanyakan ketersediaan lapangan hari ini, besok, atau pada jam tertentu, WAJIB periksa daftar 'Slot Kosong Hari Ini' / 'Slot Kosong Besok' di atas.\n"
            ."2. Sebutkan lapangan mana saja yang masih tersedia beserta tarifnya (termasuk keterangan Happy Hour atau Peak Hour jika berlaku pada jam tersebut).\n"
            ."3. Sertakan tautan booking langsung ke halaman booking venue/lapangan terkait dalam format HTML <a href=\"URL_BOOKING\">Booking Sekarang</a>.\n"
            ."4. Promo aktif: kode JEBREET10 (diskon 10%, min transaksi Rp50.000) dan MABAR20K (potongan Rp20.000, min transaksi Rp100.000). Pembayaran mendukung Lunas 100% atau DP 50% via Midtrans (QRIS & Virtual Account), serta penukaran Jebreet Points.";

        $model = config('services.gemini.model', 'gemini-3.5-flash-lite');
        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [['text' => $request->message]],
                ],
            ],
        ];

        $endpoints = str_starts_with($apiKey, 'AQ.')
            ? [
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                "https://aiplatform.googleapis.com/v1/publishers/google/models/{$model}:generateContent",
            ]
            : [
                "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
            ];

        try {
            $response = null;
            foreach ($endpoints as $index => $endpoint) {
                $response = Http::withHeaders([
                    'x-goog-api-key' => $apiKey,
                ])->timeout(20)->post($endpoint, $payload);

                if ($response->successful()) {
                    $reply = $response->json('candidates.0.content.parts.0.text')
                        ?? 'Maaf, saya belum bisa memproses pertanyaan tersebut.';

                    return response()->json(['reply' => $reply]);
                }

                $hasFallback = isset($endpoints[$index + 1]);
                if (! $hasFallback || ! in_array($response->status(), [401, 403, 404], true)) {
                    break;
                }
            }

            Log::error('Gemini API request failed', [
                'status' => $response?->status(),
                'model' => $model,
                'error' => $response?->json('error.message') ?? $response?->body(),
            ]);
        } catch (Throwable $e) {
            Log::error('Gemini API request exception', [
                'model' => $model,
                'exception' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'reply' => 'Admin sedang sibuk. Coba lagi sebentar atau hubungi kami lewat WhatsApp.',
        ], 502);
    }
}
