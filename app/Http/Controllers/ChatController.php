<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CourtBlock;
use App\Models\Venue;
use Carbon\Carbon;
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
        $requestedDate = $this->extractRequestedDate($request->message);
        $datesToCheck = array_values(array_unique(array_filter([$today, $tomorrow, $requestedDate])));

        $venues = Venue::with(['courts' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true)
            ->get();

        $courtIds = $venues->flatMap(fn ($v) => $v->courts->pluck('id'))->all();

        $bookings = empty($courtIds) ? collect() : Booking::whereIn('court_id', $courtIds)
            ->where(function ($q) use ($datesToCheck) {
                foreach ($datesToCheck as $date) {
                    $q->orWhereDate('booking_date', $date);
                }
            })
            ->whereIn('booking_status', ['pending', 'confirmed'])
            ->get();

        $blocks = empty($courtIds) ? collect() : CourtBlock::whereIn('court_id', $courtIds)
            ->where(function ($q) use ($datesToCheck) {
                foreach ($datesToCheck as $date) {
                    $q->orWhereDate('block_date', $date);
                }
            })
            ->get();

        $venuesContext = $venues->map(function ($v) use ($bookings, $blocks, $today, $tomorrow, $requestedDate, $currentHour) {
            $openHour = (int) substr($v->open_time, 0, 2);
            $closeHour = (int) substr($v->close_time, 0, 2);
            $bookingUrl = route('bookings.create', $v);

            $courtsText = $v->courts->map(function ($c) use ($v, $bookings, $blocks, $today, $tomorrow, $requestedDate, $currentHour, $openHour, $closeHour) {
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
                $requestedSlotsLine = $requestedDate
                    ? "\n    - Slot Kosong Tanggal {$requestedDate}: ".$buildAvailableSlots($requestedDate)
                    : '';
                $courtBookingUrl = route('bookings.create', ['venue' => $v, 'court_id' => $c->id]);

                return "  * {$c->name} ({$c->sport_type}, weekday dasar Rp".number_format($c->price_per_hour, 0, ',', '.')
                    .', weekend dasar Rp'.number_format($c->weekend_price_per_hour ?? $c->price_per_hour, 0, ',', '.')
                    .", Happy Hour 08:00-13:59 diskon {$c->happy_hour_discount_percent}%, Peak Hour 18:00-21:59 +{$c->peak_hour_surcharge_percent}%)"
                    ."\n    - Link Booking Lapangan: {$courtBookingUrl}"
                    ."\n    - Slot Kosong Hari Ini ({$today}): {$todaySlots}"
                    ."\n    - Slot Kosong Besok ({$tomorrow}): {$tomorrowSlots}"
                    .$requestedSlotsLine;
            })->implode("\n");

            return "- {$v->name} ({$v->city}, {$v->address}), Jam: ".substr($v->open_time, 0, 5).'-'.substr($v->close_time, 0, 5).". Link Booking Venue: {$bookingUrl}. Kebijakan Reschedule: {$v->reschedule_policy}. Kebijakan Batal: {$v->cancellation_policy}.\nLapangan & Ketersediaan Real-time:\n{$courtsText}";
        })->implode("\n\n");

        $systemPrompt = "Kamu adalah Admin Jebreet, admin layanan pelanggan di aplikasi booking lapangan olahraga Jebreet.\n"
            ."Tanggal hari ini: {$today}, besok: {$tomorrow}.\n\n"
            ."Data venue & jadwal real-time:\n{$venuesContext}\n\n"
            ."Cara menjawab:\n"
            ."1. Pakai bahasa Indonesia yang santai, ramah, dan langsung ke inti seperti admin WhatsApp yang sigap. Panggil pengguna dengan 'kamu', jangan pakai 'Kakak', jangan menyebut dirimu 'asisten AI', dan jangan bertele-tele.\n"
            ."2. Jangan mengulang kata 'Halo!' di setiap balasan kalau percakapan sudah berjalan.\n"
            ."3. Jika ditanya siapa kamu, jawab singkat: kamu Admin Jebreet yang siap bantu cek jadwal kosong, harga lapangan, rekomendasi venue, atau info pembayaran & booking.\n"
            ."4. Jika pengguna menanyakan jadwal di tanggal tertentu, cek daftar 'Slot Kosong' untuk tanggal itu di data di atas. Jika tanggal yang ditanya belum ada di data slot, sebutkan venue yang cocok lalu beri link booking supaya mereka bisa langsung lihat kalender tanggal tersebut.\n"
            ."5. Sebutkan nama venue, lapangan, jam kosong, dan tarifnya (termasuk keterangan Happy Hour atau Peak Hour bila berlaku) secara rapi menggunakan baris baru dan tanda '-', tanpa format markdown '**' atau '*'.\n"
            ."6. Jangan mengarang venue, jam kosong, atau harga di luar data di atas.\n"
            ."7. Sertakan tautan booking langsung dengan format HTML <a href=\"URL_BOOKING\">Booking Sekarang</a>.\n"
            .'8. Info pembayaran (sebutkan jika ditanya): bisa bayar Lunas 100% atau DP 50% lewat QRIS dan Virtual Account (BCA / Mandiri), serta tukar Jebreet Points.';

        $history = collect($request->session()->get('chat_history', []))
            ->filter(fn ($item) => is_array($item) && in_array($item['role'] ?? '', ['user', 'model'], true) && is_string($item['text'] ?? null))
            ->take(-6)
            ->values();

        $contents = $history->map(fn ($item) => [
            'role' => $item['role'],
            'parts' => [['text' => $item['text']]],
        ])->all();

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $request->message]],
        ];

        $model = config('services.gemini.model', 'gemini-3.5-flash-lite');
        $payload = [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.6,
                'maxOutputTokens' => 700,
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
                    $parts = $response->json('candidates.0.content.parts', []);
                    $replyText = collect($parts)
                        ->filter(fn ($part) => is_array($part) && empty($part['thought']) && isset($part['text']))
                        ->pluck('text')
                        ->implode('');

                    $reply = trim($replyText) !== ''
                        ? trim($replyText)
                        : 'Maaf, coba ulangi pertanyaanmu sebentar ya.';

                    $updatedHistory = $history->push(
                        ['role' => 'user', 'text' => $request->message],
                        ['role' => 'model', 'text' => $reply]
                    )->take(-6)->values()->all();
                    $request->session()->put('chat_history', $updatedHistory);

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

    private function extractRequestedDate(string $message): ?string
    {
        $text = mb_strtolower(trim($message));
        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay();
        $maxDate = $today->copy()->addDays(60);
        $candidate = null;

        if (preg_match('/\blusa\b/', $text)) {
            $candidate = $today->copy()->addDays(2);
        } elseif (preg_match('/\b(\d{4})-(\d{2})-(\d{2})\b/', $text, $m)) {
            if (checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
                $candidate = Carbon::createFromDate((int) $m[1], (int) $m[2], (int) $m[3])->startOfDay();
            }
        } elseif (preg_match('/\b(\d{1,2})\s+(januari|jan|februari|feb|maret|mar|april|apr|mei|may|juni|jun|juli|jul|agustus|agu|agt|aug|august|september|sep|oktober|okt|oct|october|november|nov|desember|des|dec|december)(?:\s+(\d{4}))?\b/', $text, $m)) {
            $months = [
                'januari' => 1, 'jan' => 1,
                'februari' => 2, 'feb' => 2,
                'maret' => 3, 'mar' => 3,
                'april' => 4, 'apr' => 4,
                'mei' => 5, 'may' => 5,
                'juni' => 6, 'jun' => 6,
                'juli' => 7, 'jul' => 7,
                'agustus' => 8, 'agu' => 8, 'agt' => 8, 'aug' => 8, 'august' => 8,
                'september' => 9, 'sep' => 9,
                'oktober' => 10, 'okt' => 10, 'oct' => 10, 'october' => 10,
                'november' => 11, 'nov' => 11,
                'desember' => 12, 'des' => 12, 'dec' => 12, 'december' => 12,
            ];
            $day = (int) $m[1];
            $month = $months[$m[2]];
            $year = isset($m[3]) && $m[3] !== '' ? (int) $m[3] : $today->year;
            if (checkdate($month, $day, $year)) {
                $candidate = Carbon::createFromDate($year, $month, $day)->startOfDay();
                if (! isset($m[3]) && $candidate->lt($today)) {
                    $candidate->addYear();
                }
            }
        } elseif (preg_match('/\b(\d{1,2})[\/\-](\d{1,2})(?:[\/\-](\d{2,4}))?\b/', $text, $m)) {
            $day = (int) $m[1];
            $month = (int) $m[2];
            $year = isset($m[3]) && $m[3] !== ''
                ? ((strlen($m[3]) === 2) ? 2000 + (int) $m[3] : (int) $m[3])
                : $today->year;
            if (checkdate($month, $day, $year)) {
                $candidate = Carbon::createFromDate($year, $month, $day)->startOfDay();
                if (! isset($m[3]) && $candidate->lt($today)) {
                    $candidate->addYear();
                }
            }
        } elseif (preg_match('/\b(senin|selasa|rabu|kamis|jumat|jum\'at|sabtu|minggu)\b/', $text, $m)) {
            $weekdays = [
                'senin' => Carbon::MONDAY,
                'selasa' => Carbon::TUESDAY,
                'rabu' => Carbon::WEDNESDAY,
                'kamis' => Carbon::THURSDAY,
                'jumat' => Carbon::FRIDAY,
                "jum'at" => Carbon::FRIDAY,
                'sabtu' => Carbon::SATURDAY,
                'minggu' => Carbon::SUNDAY,
            ];
            $targetDow = $weekdays[$m[1]];
            $daysAhead = ($targetDow - $today->dayOfWeek + 7) % 7;
            if ($daysAhead === 0) {
                $daysAhead = 7;
            }
            $candidate = $today->copy()->addDays($daysAhead);
        }

        if (! $candidate || $candidate->lt($today) || $candidate->gt($maxDate)) {
            return null;
        }

        if ($candidate->isSameDay($today) || $candidate->isSameDay($tomorrow)) {
            return null;
        }

        return $candidate->toDateString();
    }
}
