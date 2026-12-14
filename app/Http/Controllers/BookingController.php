<?php

namespace App\Http\Controllers;

use App\Mail\BookingConfirmedMail;
use App\Mail\BookingInvoiceMail;
use App\Models\AdminNotification;
use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtBlock;
use App\Models\User;
use App\Models\Venue;
use App\Services\MidtransService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class BookingController extends Controller
{
    private array $vouchers = [
        'JEBREET10' => ['type' => 'percent', 'value' => 10, 'min' => 50000],
        'MABAR20K' => ['type' => 'fixed',   'value' => 20000, 'min' => 100000],
    ];

    private array $addonsCatalog = [
        'raket' => ['label' => 'Sewa Raket', 'price' => 25000],
        'bola' => ['label' => 'Sewa Bola', 'price' => 15000],
        'minuman' => ['label' => 'Minuman', 'price' => 10000],
    ];

    public function create(Request $request, Venue $venue)
    {
        $venue->load(['courts' => fn ($q) => $q->where('is_active', true)]);

        $selectedDate = $request->input('date', now()->toDateString());
        $selectedCourtId = $request->input('court_id', $venue->courts->first()?->id);
        $selectedCourt = $venue->courts->firstWhere('id', $selectedCourtId);

        $slots = [];
        if ($selectedCourt) {
            $bookedHours = Booking::where('court_id', $selectedCourt->id)
                ->whereDate('booking_date', $selectedDate)
                ->whereIn('booking_status', ['pending', 'confirmed'])
                ->get()
                ->flatMap(function ($b) {
                    $start = (int) substr($b->start_time, 0, 2);
                    $end = (int) substr($b->end_time, 0, 2);

                    return range($start, max($start, $end - 1));
                })
                ->toArray();

            $blockedHours = CourtBlock::where('court_id', $selectedCourt->id)
                ->whereDate('block_date', $selectedDate)
                ->get()
                ->flatMap(function ($block) {
                    $start = (int) substr($block->start_time, 0, 2);
                    $end = (int) substr($block->end_time, 0, 2);

                    return range($start, max($start, $end - 1));
                })
                ->toArray();

            $unavailableHours = array_values(array_unique(array_merge($bookedHours, $blockedHours)));

            $openHour = (int) substr($venue->open_time, 0, 2);
            $closeHour = (int) substr($venue->close_time, 0, 2);

            for ($h = $openHour; $h < $closeHour; $h++) {
                $isPast = ($selectedDate === now()->toDateString() && $h <= (int) now()->format('H'));
                $slots[] = [
                    'hour' => $h,
                    'label' => sprintf('%02d:00 - %02d:00', $h, $h + 1),
                    'price' => $selectedCourt->priceForDateAndHour($selectedDate, $h),
                    'price_label' => $selectedCourt->pricingLabelForHour($h),
                    'available' => ! in_array($h, $unavailableHours) && ! $isPast,
                    'blocked' => in_array($h, $blockedHours),
                ];
            }
        }

        // Cek apakah user punya booking unpaid/pending aktif di venue lain
        $activeOtherOrder = Booking::with('court.venue')
            ->where('user_id', Auth::id())
            ->where('booking_status', 'pending')
            ->where('payment_status', 'unpaid')
            ->whereHas('court', fn ($q) => $q->where('venue_id', '!=', $venue->id))
            ->first();

        $addonsCatalog = $this->addonsCatalog;

        return view('bookings.create', compact(
            'venue', 'selectedDate', 'selectedCourt', 'slots', 'activeOtherOrder', 'addonsCatalog'
        ));
    }

    public function store(Request $request, Venue $venue, MidtransService $midtrans)
    {
        abort_unless($venue->is_active, 404);

        $data = $request->validate([
            'court_id' => ['required', 'exists:courts,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'hours' => ['required', 'array', 'min:1'],
            'hours.*' => ['integer', 'min:0', 'max:23'],
            'customer_mode' => ['required', 'in:account,custom'],
            'customer_name' => ['required_if:customer_mode,custom', 'nullable', 'string', 'max:100'],
            'customer_phone' => ['required_if:customer_mode,custom', 'nullable', 'string', 'max:25'],
            'customer_email' => ['required_if:customer_mode,custom', 'nullable', 'email', 'max:150'],
            'voucher_code' => ['nullable', 'string', 'max:30'],
            'use_points' => ['nullable', function ($attribute, $value, $fail) {
                if (! is_bool($value) && ! in_array($value, ['0', '1', 0, 1, 'true', 'false', 'on', 'off'], true)) {
                    if (! is_numeric($value) || (int) $value < 0) {
                        $fail('Nilai tukar poin tidak valid.');
                    }
                }
            }],
            'addons' => ['nullable', 'array'],
            'addons.*' => ['string', 'in:raket,bola,minuman'],
            'payment_type' => ['required', 'in:full,dp'],
            'payment_method' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'confirm_switch_venue' => ['nullable', 'boolean'],
        ]);

        $court = Court::where('venue_id', $venue->id)->where('is_active', true)->findOrFail($data['court_id']);
        $hours = collect($data['hours'])->map(fn ($h) => (int) $h)->sort()->values();

        // Validasi slot berurutan, jam operasional, dan jam lewat
        for ($i = 1; $i < $hours->count(); $i++) {
            if ($hours[$i] !== $hours[$i - 1] + 1) {
                return back()->withErrors(['hours' => 'Pilih jam main yang berurutan.'])->withInput();
            }
        }

        $openHour = (int) substr($venue->open_time, 0, 2);
        $closeHour = (int) substr($venue->close_time, 0, 2);
        if ($hours->first() < $openHour || ($hours->last() + 1) > $closeHour) {
            return back()->withErrors(['hours' => 'Jam main berada di luar jam operasional venue.'])->withInput();
        }

        if ($data['booking_date'] === now()->toDateString() && $hours->first() <= (int) now()->format('H')) {
            return back()->withErrors(['hours' => 'Tidak dapat memesan jam yang sudah lewat untuk hari ini.'])->withInput();
        }

        $startTime = sprintf('%02d:00:00', $hours->first());
        $endTime = sprintf('%02d:00:00', $hours->last() + 1);

        // Jika ganti venue, batalkan order unpaid di venue lain
        if ($request->boolean('confirm_switch_venue')) {
            Booking::where('user_id', Auth::id())
                ->where('booking_status', 'pending')
                ->where('payment_status', 'unpaid')
                ->whereHas('court', fn ($q) => $q->where('venue_id', '!=', $venue->id))
                ->update(['booking_status' => 'cancelled', 'payment_status' => 'expired']);
        }

        $duration = $hours->count();
        $subtotal = $hours->sum(fn (int $h) => $court->priceForDateAndHour($data['booking_date'], $h));

        $selectedAddons = [];
        $addonsTotal = 0;
        foreach (collect($data['addons'] ?? [])->unique() as $addonKey) {
            if (isset($this->addonsCatalog[$addonKey])) {
                $item = $this->addonsCatalog[$addonKey];
                $selectedAddons[] = [
                    'code' => $addonKey,
                    'name' => $item['label'],
                    'price' => $item['price'],
                ];
                $addonsTotal += $item['price'];
            }
        }

        // Validasi voucher jika diisi
        $discount = 0;
        $appliedVoucher = null;
        if (! empty($data['voucher_code'])) {
            $code = strtoupper(trim($data['voucher_code']));
            if (! isset($this->vouchers[$code])) {
                return back()->withErrors(['voucher_code' => 'Kode voucher tidak valid.'])->withInput();
            }
            $v = $this->vouchers[$code];
            if ($subtotal < $v['min']) {
                return back()->withErrors(['voucher_code' => 'Minimal transaksi voucher Rp '.number_format($v['min'])])->withInput();
            }
            $discount = $v['type'] === 'percent' ? ($subtotal * $v['value'] / 100) : $v['value'];
            $appliedVoucher = $code;
        }

        $rawUsePoints = $request->input('use_points');
        $subtotalAfterVoucher = max(0, $subtotal - $discount);
        $maxPointsDiscount = floor($subtotalAfterVoucher * 0.5);
        $maxUsablePoints = (int) floor($maxPointsDiscount / 100);

        $booking = DB::transaction(function () use (
            $venue, $court, $data, $hours, $startTime, $endTime, $duration,
            $subtotal, $selectedAddons, $addonsTotal, $appliedVoucher, $discount,
            $rawUsePoints, $maxUsablePoints
        ) {
            $lockedCourt = Court::lockForUpdate()
                ->where('venue_id', $venue->id)
                ->where('is_active', true)
                ->findOrFail($court->id);

            $conflict = Booking::where('court_id', $lockedCourt->id)
                ->whereDate('booking_date', $data['booking_date'])
                ->whereIn('booking_status', ['pending', 'confirmed'])
                ->where(function ($q) use ($startTime, $endTime) {
                    $q->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $startTime);
                })
                ->exists();

            $blockedHours = CourtBlock::where('court_id', $lockedCourt->id)
                ->whereDate('block_date', $data['booking_date'])
                ->get()
                ->flatMap(function ($block) {
                    $start = (int) substr($block->start_time, 0, 2);
                    $end = (int) substr($block->end_time, 0, 2);

                    return range($start, max($start, $end - 1));
                })
                ->toArray();

            if ($conflict || $hours->intersect($blockedHours)->isNotEmpty()) {
                return null;
            }

            $lockedUser = User::lockForUpdate()->findOrFail(Auth::id());
            $availablePoints = (int) ($lockedUser->points ?? 0);

            $requestedPoints = 0;
            if (is_bool($rawUsePoints) || in_array($rawUsePoints, ['1', 1, 'true', 'on'], true)) {
                $requestedPoints = $availablePoints;
            } elseif (is_numeric($rawUsePoints) && (int) $rawUsePoints > 1) {
                $requestedPoints = min((int) $rawUsePoints, $availablePoints);
            }

            $pointsUsed = min($requestedPoints, $maxUsablePoints);
            $pointsDiscount = $pointsUsed * 100;

            if ($pointsUsed > 0) {
                $lockedUser->decrement('points', $pointsUsed);
            }

            $totalPrice = max(0, $subtotal + $addonsTotal - $discount - $pointsDiscount);
            $paidAmount = $data['payment_type'] === 'dp' ? round($totalPrice * 0.5) : $totalPrice;
            $pointsEarned = (int) floor($totalPrice / 10000);

            return Booking::create([
                'booking_code' => 'JBR-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                'user_id' => $lockedUser->id,
                'court_id' => $lockedCourt->id,
                'customer_name' => $data['customer_mode'] === 'custom' ? $data['customer_name'] : $lockedUser->name,
                'customer_phone' => $data['customer_mode'] === 'custom' ? $data['customer_phone'] : ($lockedUser->phone ?? '-'),
                'customer_email' => $data['customer_mode'] === 'custom' ? $data['customer_email'] : $lockedUser->email,
                'booking_date' => $data['booking_date'],
                'start_time' => $startTime,
                'end_time' => $endTime,
                'duration_hours' => $duration,
                'subtotal_price' => $subtotal,
                'addons' => $selectedAddons,
                'addons_total' => $addonsTotal,
                'voucher_code' => $appliedVoucher,
                'discount_amount' => $discount,
                'points_used' => $pointsUsed,
                'points_discount' => $pointsDiscount,
                'points_earned' => $pointsEarned,
                'total_price' => $totalPrice,
                'payment_type' => $data['payment_type'],
                'paid_amount' => $paidAmount,
                'payment_status' => 'unpaid',
                'payment_expires_at' => now()->addMinutes(15),
                'booking_status' => 'pending',
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
            ]);
        });

        if (! $booking) {
            return back()->withErrors(['hours' => 'Slot tidak tersedia (sudah dipesan atau diblokir). Silakan pilih slot lain.'])->withInput();
        }

        AdminNotification::create([
            'title' => 'Pesanan Baru: '.$booking->booking_code,
            'message' => "{$booking->customer_name} memesan {$court->name} ({$venue->name}) untuk ".Carbon::parse($data['booking_date'])->format('d M Y').' '.substr($startTime, 0, 5).'-'.substr($endTime, 0, 5).'.',
            'link' => route('admin.bookings.index'),
            'is_read' => false,
        ]);

        $booking->load('court.venue');
        $snap = $midtrans->createSnapTransaction($booking);
        if ($snap['success']) {
            $booking->update([
                'snap_token' => $snap['snap_token'],
                'payment_url' => $snap['redirect_url'] ?? null,
                'midtrans_order_id' => $snap['order_id'] ?? $booking->booking_code,
            ]);
        }

        $invoiceSent = false;
        $invoiceFailed = false;

        try {
            if ($booking->customer_email) {
                Mail::to($booking->customer_email)->send(new BookingInvoiceMail($booking));
                $invoiceSent = true;
            }
        } catch (Throwable $e) {
            $invoiceFailed = true;
            Log::warning('Gagal mengirim BookingInvoiceMail', [
                'booking_code' => $booking->booking_code,
                'email' => $booking->customer_email,
                'error' => $e->getMessage(),
            ]);
        }

        $statusMessage = $snap['success']
            ? 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran.'
            : 'Pesanan berhasil dibuat. Klik tombol bayar untuk melanjutkan pembayaran.';

        if ($invoiceSent) {
            $statusMessage .= " Invoice telah dikirim ke {$booking->customer_email}.";
        }

        $redirect = redirect()->route('bookings.show', $booking)->with('status', $statusMessage);

        if ($invoiceFailed) {
            $redirect->with(
                'mail_warning',
                "Email invoice ke {$booking->customer_email} belum berhasil dikirim. Kamu bisa klik Kirim Ulang Email di halaman ini."
            );
        }

        return $redirect;
    }

    public function myBookings()
    {
        $bookings = Booking::with(['court.venue', 'review'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id() && Auth::user()->role !== 'admin', 403);
        $booking->load(['court.venue', 'review']);

        return view('bookings.show', compact('booking'));
    }

    public function receipt(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id() && Auth::user()->role !== 'admin', 403);
        $booking->load(['court.venue', 'user']);

        return view('bookings.receipt', compact('booking'));
    }

    public function resendEmail(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id() && Auth::user()->role !== 'admin', 403);

        if (! $booking->customer_email) {
            return back()->withErrors(['mail' => 'Alamat email pemesan tidak tersedia pada booking ini.']);
        }

        $booking->loadMissing('court.venue');
        $isPaid = in_array($booking->payment_status, ['paid', 'dp_paid'], true);
        $label = $isPaid ? 'E-Receipt' : 'Invoice';

        try {
            Mail::to($booking->customer_email)->send(
                $isPaid ? new BookingConfirmedMail($booking) : new BookingInvoiceMail($booking)
            );
        } catch (Throwable $e) {
            Log::warning("Gagal mengirim ulang {$label}", [
                'booking_code' => $booking->booking_code,
                'email' => $booking->customer_email,
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'mail' => "Gagal mengirim {$label} ke {$booking->customer_email}. Coba lagi beberapa saat lagi.",
            ]);
        }

        return back()->with('status', "{$label} berhasil dikirim ulang ke {$booking->customer_email}.");
    }

    public function confirmPayment(Request $request, Booking $booking, MidtransService $midtrans)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        if ($booking->booking_status === 'cancelled') {
            return back()->withErrors(['payment' => 'Booking sudah dibatalkan dan tidak dapat dibayar.']);
        }

        $isPelunasanPending = $booking->payment_status === 'dp_paid'
            && str_ends_with((string) $booking->midtrans_order_id, '-PELUNASAN');

        if ($booking->payment_status === 'paid' || ($booking->payment_status === 'dp_paid' && ! $isPelunasanPending)) {
            return back()->with('status', 'Pembayaran untuk booking ini sudah terverifikasi.');
        }

        $booking->load('court.venue');

        if (! $booking->snap_token) {
            $snap = $midtrans->createSnapTransaction($booking);
            if ($snap['success']) {
                $booking->update([
                    'snap_token' => $snap['snap_token'],
                    'payment_url' => $snap['redirect_url'] ?? null,
                    'midtrans_order_id' => $snap['order_id'] ?? $booking->booking_code,
                ]);

                return back()->with('status', 'Halaman pembayaran siap. Klik Bayar Sekarang.');
            }

            return back()->withErrors(['payment' => $snap['message']]);
        }

        $orderId = $booking->midtrans_order_id ?: $booking->booking_code;
        $statusResult = $midtrans->getTransactionStatus($orderId);
        if (! $statusResult['success']) {
            return back()->withErrors(['payment' => $statusResult['message']]);
        }

        $previousPaymentStatus = $booking->payment_status;

        $midtrans->applyTransactionStatus(
            $booking,
            $statusResult['transaction_status'],
            $statusResult['fraud_status'],
            $orderId
        );
        $booking->refresh();

        if (
            $previousPaymentStatus !== $booking->payment_status
            && in_array($booking->payment_status, ['paid', 'dp_paid'], true)
            && $booking->customer_email
        ) {
            try {
                Mail::to($booking->customer_email)->send(new BookingConfirmedMail($booking));
            } catch (Throwable $e) {
                Log::warning('Gagal mengirim BookingConfirmedMail: '.$e->getMessage());
            }
        }

        if ($booking->payment_status === 'paid' || ($booking->payment_status === 'dp_paid' && ! $isPelunasanPending)) {
            return back()->with('status', 'Pembayaran berhasil diverifikasi. E-Ticket kamu siap digunakan.');
        }

        if (in_array($booking->payment_status, ['expired', 'failed'], true)) {
            return back()->withErrors(['payment' => 'Pembayaran kedaluwarsa atau gagal.']);
        }

        return back()->with('status', 'Pembayaran masih menunggu penyelesaian. Silakan selesaikan pembayaranmu.');
    }

    public function payRemaining(Booking $booking, MidtransService $midtrans)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        if ($booking->booking_status === 'cancelled') {
            return back()->withErrors(['payment' => 'Booking sudah dibatalkan dan tidak dapat dilunasi.']);
        }

        if ($booking->payment_status !== 'dp_paid' || $booking->remaining_amount <= 0) {
            return back()->withErrors(['payment' => 'Booking ini tidak memiliki sisa tagihan DP yang perlu dilunasi.']);
        }

        $booking->load('court.venue');
        $snap = $midtrans->createSnapTransaction($booking, $booking->remaining_amount, '-PELUNASAN');

        if ($snap['success']) {
            $booking->update([
                'snap_token' => $snap['snap_token'],
                'payment_url' => $snap['redirect_url'] ?? null,
                'midtrans_order_id' => $snap['order_id'] ?? ($booking->booking_code.'-PELUNASAN'),
            ]);

            return back()->with('status', 'Tagihan pelunasan siap. Klik Bayar Pelunasan untuk melanjutkan.');
        }

        return back()->withErrors(['payment' => $snap['message']]);
    }

    public function reschedule(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        if (! in_array($booking->booking_status, ['pending', 'confirmed'], true)) {
            return back()->withErrors(['reschedule' => 'Booking yang sudah selesai atau dibatalkan tidak dapat di-reschedule.']);
        }

        $venue = $booking->court->venue;
        $scheduleStart = Carbon::parse($booking->booking_date->toDateString().' '.$booking->start_time);

        if (! $venue->allow_reschedule || $booking->reschedule_count >= 1) {
            return back()->withErrors(['reschedule' => 'Tidak memenuhi syarat reschedule (maksimal 1x sesuai kebijakan venue).']);
        }

        if (now()->diffInHours($scheduleStart, false) < $venue->reschedule_deadline_hours) {
            return back()->withErrors(['reschedule' => "Reschedule minimal {$venue->reschedule_deadline_hours} jam sebelum jadwal main."]);
        }

        $data = $request->validate([
            'new_date' => ['required', 'date', 'after_or_equal:today'],
            'new_start_hour' => ['required', 'integer', 'min:0', 'max:23'],
        ]);

        $newStartHour = (int) $data['new_start_hour'];
        $newEndHour = $newStartHour + $booking->duration_hours;
        $openHour = (int) substr($venue->open_time, 0, 2);
        $closeHour = (int) substr($venue->close_time, 0, 2);

        if ($newStartHour < $openHour || $newEndHour > $closeHour) {
            return back()->withErrors(['reschedule' => 'Jam pengganti di luar jam operasional venue ('.substr($venue->open_time, 0, 5).' - '.substr($venue->close_time, 0, 5).').']);
        }

        if ($data['new_date'] === now()->toDateString() && $newStartHour <= (int) now()->format('H')) {
            return back()->withErrors(['reschedule' => 'Tidak dapat memilih jam yang sudah lewat untuk hari ini.']);
        }

        $newSubtotal = 0;
        for ($h = $newStartHour; $h < $newEndHour; $h++) {
            $newSubtotal += $booking->court->priceForDateAndHour($data['new_date'], $h);
        }
        if ($newSubtotal > (float) $booking->subtotal_price) {
            return back()->withErrors(['reschedule' => 'Tidak dapat reschedule ke slot dengan tarif lebih tinggi dari pesanan awal.']);
        }

        $newStart = sprintf('%02d:00:00', $newStartHour);
        $newEnd = sprintf('%02d:00:00', $newEndHour);

        $updated = DB::transaction(function () use ($booking, $data, $newStart, $newEnd) {
            Court::lockForUpdate()->findOrFail($booking->court_id);
            $locked = Booking::lockForUpdate()->findOrFail($booking->id);

            if (! in_array($locked->booking_status, ['pending', 'confirmed'], true) || $locked->reschedule_count >= 1) {
                return false;
            }

            $conflict = Booking::where('court_id', $locked->court_id)
                ->where('id', '!=', $locked->id)
                ->whereDate('booking_date', $data['new_date'])
                ->whereIn('booking_status', ['pending', 'confirmed'])
                ->where(function ($q) use ($newStart, $newEnd) {
                    $q->where('start_time', '<', $newEnd)->where('end_time', '>', $newStart);
                })
                ->exists();

            $blockedConflict = CourtBlock::where('court_id', $locked->court_id)
                ->whereDate('block_date', $data['new_date'])
                ->where(function ($q) use ($newStart, $newEnd) {
                    $q->where('start_time', '<', $newEnd)->where('end_time', '>', $newStart);
                })
                ->exists();

            if ($conflict || $blockedConflict) {
                return false;
            }

            $locked->update([
                'booking_date' => $data['new_date'],
                'start_time' => $newStart,
                'end_time' => $newEnd,
                'reschedule_count' => $locked->reschedule_count + 1,
            ]);

            return true;
        });

        if (! $updated) {
            return back()->withErrors(['reschedule' => 'Jadwal pengganti tidak tersedia.']);
        }

        return back()->with('status', 'Jadwal booking berhasil di-reschedule.');
    }

    public function cancel(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        if (! in_array($booking->booking_status, ['pending', 'confirmed'], true)) {
            return back()->withErrors(['cancel' => 'Booking dengan status ini tidak dapat dibatalkan.']);
        }

        $venue = $booking->court->venue;
        if (! $venue->allow_cancellation && in_array($booking->payment_status, ['paid', 'dp_paid'])) {
            return back()->withErrors(['cancel' => 'Sesuai kebijakan venue ini, pesanan yang sudah dibayar tidak dapat dibatalkan / non-refundable.']);
        }

        $booking->update([
            'booking_status' => 'cancelled',
        ]);

        return back()->with('status', 'Booking berhasil dibatalkan.');
    }

    public function requestRefund(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        if (! in_array($booking->payment_status, ['paid', 'dp_paid'], true) || (float) $booking->paid_amount <= 0) {
            return back()->withErrors(['refund' => 'Hanya booking yang sudah dibayar yang dapat mengajukan refund.']);
        }

        if ($booking->booking_status === 'completed') {
            return back()->withErrors(['refund' => 'Booking yang sudah selesai tidak dapat diajukan refund.']);
        }

        $booking->loadMissing('court.venue');
        if (! $booking->court->venue->allow_cancellation) {
            return back()->withErrors(['refund' => 'Sesuai kebijakan venue ini, pesanan yang sudah dibayar tidak dapat di-refund.']);
        }

        if (in_array($booking->refund_status, ['requested', 'completed'], true)) {
            return back()->withErrors(['refund' => 'Pengajuan refund untuk booking ini sudah diproses.']);
        }

        $data = $request->validate([
            'refund_bank_name' => ['required', 'string', 'max:60'],
            'refund_account_number' => ['required', 'string', 'max:50'],
            'refund_account_holder' => ['required', 'string', 'max:100'],
            'refund_reason' => ['required', 'string', 'max:500'],
        ]);

        $submitted = DB::transaction(function () use ($booking, $data) {
            $locked = Booking::lockForUpdate()->findOrFail($booking->id);

            if (
                $locked->booking_status === 'completed'
                || in_array($locked->refund_status, ['requested', 'completed'], true)
            ) {
                return false;
            }

            $locked->update([
                'booking_status' => 'cancelled',
                'refund_status' => 'requested',
                'refund_amount' => $locked->paid_amount,
                'refund_bank_name' => trim($data['refund_bank_name']),
                'refund_account_number' => trim($data['refund_account_number']),
                'refund_account_holder' => trim($data['refund_account_holder']),
                'refund_reason' => trim($data['refund_reason']),
                'refund_admin_note' => null,
                'refund_requested_at' => now(),
                'refund_processed_at' => null,
            ]);

            return true;
        });

        if (! $submitted) {
            return back()->withErrors(['refund' => 'Pengajuan refund untuk booking ini sudah diproses.']);
        }

        AdminNotification::create([
            'title' => 'Pengajuan Refund: '.$booking->booking_code,
            'message' => "{$booking->customer_name} mengajukan refund Rp ".number_format($booking->paid_amount, 0, ',', '.')." ke {$data['refund_bank_name']} ({$data['refund_account_number']}).",
            'link' => route('admin.bookings.index', ['filter' => 'refund']),
            'is_read' => false,
        ]);

        return back()->with('status', 'Booking dibatalkan dan pengajuan refund sudah masuk. Admin akan memproses transfer ke rekening kamu.');
    }

    public function refundProof(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id() && Auth::user()->role !== 'admin', 403);
        abort_unless($booking->refund_proof && Storage::disk('local')->exists($booking->refund_proof), 404);

        return Storage::disk('local')->response($booking->refund_proof);
    }
}
