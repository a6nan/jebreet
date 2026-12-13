<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MidtransService
{
    public function isProduction(): bool
    {
        return filter_var(config('services.midtrans.is_production'), FILTER_VALIDATE_BOOLEAN);
    }

    public function createSnapTransaction(Booking $booking, ?float $overrideAmount = null, string $suffix = ''): array
    {
        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '') {
            return [
                'success' => false,
                'message' => 'MIDTRANS_SERVER_KEY belum dikonfigurasi.',
            ];
        }

        $endpoint = $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $grossAmount = (int) round($overrideAmount ?? $booking->paid_amount);
        $orderId = $booking->booking_code.$suffix;
        $paymentLabel = $suffix === '-PELUNASAN' ? 'PELUNASAN' : strtoupper($booking->payment_type);

        $methodMap = [
            'QRIS' => ['other_qris', 'gopay', 'shopeepay'],
            'BCA_VA' => ['bca_va'],
            'MANDIRI_VA' => ['echannel'],
            'BRI_VA' => ['bri_va'],
            'BNI_VA' => ['bni_va'],
        ];

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $booking->customer_name,
                'email' => $booking->customer_email,
                'phone' => $booking->customer_phone,
            ],
            'item_details' => [
                [
                    'id' => 'COURT-'.$booking->court_id,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => substr("{$booking->court->venue->name} - {$booking->court->name} ({$paymentLabel})", 0, 50),
                ],
            ],
            'expiry' => [
                'unit' => 'minutes',
                'duration' => 15,
            ],
            'callbacks' => [
                'finish' => route('bookings.show', $booking),
            ],
        ];

        if (isset($methodMap[$booking->payment_method])) {
            $payload['enabled_payments'] = $methodMap[$booking->payment_method];
        }

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(15)
            ->post($endpoint, $payload);

        if ($response->successful() && isset($response['token'])) {
            $booking->update([
                'midtrans_order_id' => $orderId,
            ]);

            return [
                'success' => true,
                'order_id' => $orderId,
                'snap_token' => $response['token'],
                'redirect_url' => $response['redirect_url'] ?? null,
            ];
        }

        return [
            'success' => false,
            'message' => $response->json('error_messages.0')
                ?? $response->json('error')
                ?? 'Gagal membuat transaksi Midtrans Snap.',
        ];
    }

    public function getTransactionStatus(string $orderId): array
    {
        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '') {
            return ['success' => false, 'message' => 'MIDTRANS_SERVER_KEY belum dikonfigurasi.'];
        }

        $baseUrl = $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(15)
            ->get("{$baseUrl}/{$orderId}/status");

        if ($response->successful()) {
            return [
                'success' => true,
                'transaction_status' => (string) $response->json('transaction_status', ''),
                'fraud_status' => (string) $response->json('fraud_status', ''),
            ];
        }

        return [
            'success' => false,
            'message' => $response->json('status_message') ?? 'Transaksi belum ditemukan di Midtrans.',
        ];
    }

    public function applyTransactionStatus(Booking $booking, string $transactionStatus, string $fraudStatus = '', ?string $orderId = null): void
    {
        $isPelunasan = $orderId !== null && str_ends_with($orderId, '-PELUNASAN');

        DB::transaction(function () use ($booking, $transactionStatus, $fraudStatus, $isPelunasan, $orderId) {
            $locked = Booking::lockForUpdate()->findOrFail($booking->id);
            $previousStatus = $locked->payment_status;

            if ($previousStatus === 'paid') {
                return;
            }

            if ($transactionStatus === 'capture') {
                if ($fraudStatus === 'accept') {
                    $this->markAsPaid($locked, $isPelunasan, $orderId);
                }
            } elseif ($transactionStatus === 'settlement') {
                $this->markAsPaid($locked, $isPelunasan, $orderId);
            } elseif ($transactionStatus === 'expire' && ! $isPelunasan) {
                $locked->update([
                    'payment_status' => 'expired',
                    'booking_status' => 'cancelled',
                ]);
            } elseif (in_array($transactionStatus, ['cancel', 'deny'], true) && ! $isPelunasan) {
                $locked->update([
                    'payment_status' => 'failed',
                    'booking_status' => 'cancelled',
                ]);
            }

            if ($previousStatus !== 'paid' && $locked->payment_status === 'paid' && $locked->points_earned > 0) {
                User::where('id', $locked->user_id)->increment('points', $locked->points_earned);
            }
        });

        $booking->refresh();
    }

    private function markAsPaid(Booking $booking, bool $isPelunasan = false, ?string $orderId = null): void
    {
        if ($isPelunasan) {
            $payload = [
                'paid_amount' => $booking->total_price,
                'payment_status' => 'paid',
                'booking_status' => 'confirmed',
            ];
            if ($orderId) {
                $payload['midtrans_order_id'] = $orderId;
            }
            $booking->update($payload);

            return;
        }

        $booking->update([
            'payment_status' => $booking->payment_type === 'dp' ? 'dp_paid' : 'paid',
            'booking_status' => 'confirmed',
        ]);
    }

    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $signingKey = (string) (config('services.midtrans.signature_key') ?: config('services.midtrans.server_key'));
        if ($signingKey === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$signingKey);

        return hash_equals($expected, $signatureKey);
    }
}
