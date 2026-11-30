<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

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
                'reply' => 'Asisten AI belum dikonfigurasi (GEMINI_API_KEY kosong).',
            ], 503);
        }

        $venuesContext = Venue::with('courts')
            ->where('is_active', true)
            ->get()
            ->map(function ($v) {
                $courts = $v->courts->map(fn ($c) => "{$c->name} ({$c->sport_type}, weekday Rp".number_format($c->price_per_hour).', weekend Rp'.number_format($c->weekend_price_per_hour ?? $c->price_per_hour).')')->implode('; ');

                return "- {$v->name} ({$v->city}, {$v->address}), Jam: {$v->open_time}-{$v->close_time}. Lapangan: {$courts}. Kebijakan Reschedule: {$v->reschedule_policy}. Kebijakan Batal: {$v->cancellation_policy}.";
            })
            ->implode("\n");

        $systemPrompt = "Kamu adalah asisten customer service resmi aplikasi reservasi lapangan olahraga JEBREET! di Indonesia. Jawab dengan ramah, ringkas, dan akurat dalam Bahasa Indonesia berdasarkan data venue berikut:\n{$venuesContext}\nPromo aktif: kode JEBREET10 (diskon 10%, min transaksi Rp50.000) dan MABAR20K (potongan Rp20.000, min transaksi Rp100.000). Skema pembayaran mendukung Lunas 100% atau DP 50% via Midtrans (QRIS & Virtual Account).";

        $model = config('services.gemini.model', 'gemini-3.5-flash');
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

        $response = Http::timeout(20)->post($endpoint, [
            'system_instruction' => [
                'parts' => [['text' => $systemPrompt]],
            ],
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [['text' => $request->message]],
                ],
            ],
        ]);

        if ($response->successful()) {
            $reply = $response->json('candidates.0.content.parts.0.text')
                ?? 'Maaf, saya belum bisa memproses pertanyaan tersebut.';

            return response()->json(['reply' => $reply]);
        }

        return response()->json([
            'reply' => 'Asisten Gemini sedang sibuk. Coba beberapa saat lagi.',
        ], 502);
    }
}
