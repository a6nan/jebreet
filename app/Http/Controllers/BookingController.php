<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Venue;
use App\Services\MidtransService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    private array $vouchers = [
        'JEBREET10' => ['type' => 'percent', 'value' => 10, 'min' => 50000],
        'MABAR20K' => ['type' => 'fixed',   'value' => 20000, 'min' => 100000],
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

            $openHour = (int) substr($venue->open_time, 0, 2);
            $closeHour = (int) substr($venue->close_time, 0, 2);

            for ($h = $openHour; $h < $closeHour; $h++) {
                $isPast = ($selectedDate === now()->toDateString() && $h <= (int) now()->format('H'));
                $slots[] = [
                    'hour' => $h,
                    'label' => sprintf('%02d:00 - %02d:00', $h, $h + 1),
                    'available' => ! in_array($h, $bookedHours) && ! $isPast,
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

        return view('bookings.create', compact(
            'venue', 'selectedDate', 'selectedCourt', 'slots', 'activeOtherOrder'
        ));
    }

    public function store(Request $request, Venue $venue, MidtransService $midtrans)
    {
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
            'payment_type' => ['required', 'in:full,dp'],
            'payment_method' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
            'confirm_switch_venue' => ['nullable', 'boolean'],
        ]);

        $court = Court::where('venue_id', $venue->id)->findOrFail($data['court_id']);
        $hours = collect($data['hours'])->map(fn ($h) => (int) $h)->sort()->values();

        // Validasi slot berurutan & cek ulang bentrok jadwal
        for ($i = 1; $i < $hours->count(); $i++) {
            if ($hours[$i] !== $hours[$i - 1] + 1) {
                return back()->withErrors(['hours' => 'Pilih jam main yang berurutan.'])->withInput();
            }
        }

        $startTime = sprintf('%02d:00:00', $hours->first());
        $endTime = sprintf('%02d:00:00', $hours->last() + 1);

        $conflict = Booking::where('court_id', $court->id)
            ->whereDate('booking_date', $data['booking_date'])
            ->whereIn('booking_status', ['pending', 'confirmed'])
            ->where(function ($q) use ($startTime, $endTime) {
                $q->where('start_time', '<', $endTime)
                    ->where('end_time', '>', $startTime);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['hours' => 'Slot baru saja dipesan orang lain. Silakan pilih slot lain.'])->withInput();
        }

        // Jika ganti venue, batalkan order unpaid di venue lain
        if ($request->boolean('confirm_switch_venue')) {
            Booking::where('user_id', Auth::id())
                ->where('booking_status', 'pending')
                ->where('payment_status', 'unpaid')
                ->whereHas('court', fn ($q) => $q->where('venue_id', '!=', $venue->id))
                ->update(['booking_status' => 'cancelled', 'payment_status' => 'expired']);
        }

        $duration = $hours->count();
        $hourlyRate = $court->priceForDate($data['booking_date']);
        $subtotal = $hourlyRate * $duration;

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

        $totalPrice = max(0, $subtotal - $discount);
        $paidAmount = $data['payment_type'] === 'dp' ? round($totalPrice * 0.5) : $totalPrice;

        $user = Auth::user();
        $booking = Booking::create([
            'booking_code' => 'JBR-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
            'user_id' => $user->id,
            'court_id' => $court->id,
            'customer_name' => $data['customer_mode'] === 'custom' ? $data['customer_name'] : $user->name,
            'customer_phone' => $data['customer_mode'] === 'custom' ? $data['customer_phone'] : ($user->phone ?? '-'),
            'customer_email' => $data['customer_mode'] === 'custom' ? $data['customer_email'] : $user->email,
            'booking_date' => $data['booking_date'],
            'start_time' => $startTime,
            'end_time' => $endTime,
            'duration_hours' => $duration,
            'subtotal_price' => $subtotal,
            'voucher_code' => $appliedVoucher,
            'discount_amount' => $discount,
            'total_price' => $totalPrice,
            'payment_type' => $data['payment_type'],
            'paid_amount' => $paidAmount,
            'payment_status' => 'unpaid',
            'payment_expires_at' => now()->addMinutes(15),
            'booking_status' => 'pending',
            'payment_method' => $data['payment_method'],
            'notes' => $data['notes'] ?? null,
        ]);

        $booking->load('court.venue');
        $snap = $midtrans->createSnapTransaction($booking);
        if ($snap['success']) {
            $booking->update([
                'snap_token' => $snap['snap_token'],
                'payment_url' => $snap['redirect_url'] ?? null,
            ]);

            return redirect()->route('bookings.show', $booking)
                ->with('status', 'Order berhasil dibuat! Silakan selesaikan pembayaran melalui Midtrans.');
        }

        return redirect()->route('bookings.show', $booking)
            ->with('status', 'Order berhasil dibuat. Klik tombol bayar untuk memuat ulang pembayaran Midtrans.');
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

    public function confirmPayment(Request $request, Booking $booking, MidtransService $midtrans)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        if ($booking->booking_status === 'cancelled') {
            return back()->withErrors(['payment' => 'Booking sudah dibatalkan dan tidak dapat dibayar.']);
        }

        if (in_array($booking->payment_status, ['paid', 'dp_paid'], true)) {
            return back()->with('status', 'Pembayaran untuk booking ini sudah terverifikasi.');
        }

        $booking->load('court.venue');

        if (! $booking->snap_token) {
            $snap = $midtrans->createSnapTransaction($booking);
            if ($snap['success']) {
                $booking->update([
                    'snap_token' => $snap['snap_token'],
                    'payment_url' => $snap['redirect_url'] ?? null,
                ]);

                return back()->with('status', 'Token pembayaran Midtrans siap! Klik tombol Bayar Sekarang.');
            }

            return back()->withErrors(['payment' => $snap['message']]);
        }

        $statusResult = $midtrans->getTransactionStatus($booking->booking_code);
        if (! $statusResult['success']) {
            return back()->withErrors(['payment' => $statusResult['message']]);
        }

        $midtrans->applyTransactionStatus(
            $booking,
            $statusResult['transaction_status'],
            $statusResult['fraud_status']
        );
        $booking->refresh();

        if (in_array($booking->payment_status, ['paid', 'dp_paid'], true)) {
            return back()->with('status', 'Pembayaran berhasil diverifikasi Midtrans! E-Ticket siap digunakan.');
        }

        if (in_array($booking->payment_status, ['expired', 'failed'], true)) {
            return back()->withErrors(['payment' => 'Transaksi Midtrans kedaluwarsa atau gagal.']);
        }

        return back()->with('status', 'Pembayaran masih berstatus pending di Midtrans. Silakan selesaikan pembayaran.');
    }

    public function reschedule(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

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

        $newStart = sprintf('%02d:00:00', $newStartHour);
        $newEnd = sprintf('%02d:00:00', $newEndHour);

        $conflict = Booking::where('court_id', $booking->court_id)
            ->where('id', '!=', $booking->id)
            ->whereDate('booking_date', $data['new_date'])
            ->whereIn('booking_status', ['pending', 'confirmed'])
            ->where(function ($q) use ($newStart, $newEnd) {
                $q->where('start_time', '<', $newEnd)->where('end_time', '>', $newStart);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['reschedule' => 'Jadwal pengganti tidak tersedia.']);
        }

        $booking->update([
            'booking_date' => $data['new_date'],
            'start_time' => $newStart,
            'end_time' => $newEnd,
            'reschedule_count' => $booking->reschedule_count + 1,
        ]);

        return back()->with('status', 'Jadwal booking berhasil di-reschedule.');
    }

    public function cancel(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);

        $venue = $booking->court->venue;
        if (! $venue->allow_cancellation && in_array($booking->payment_status, ['paid', 'dp_paid'])) {
            return back()->withErrors(['cancel' => 'Sesuai kebijakan venue ini, pesanan yang sudah dibayar tidak dapat dibatalkan / non-refundable.']);
        }

        $booking->update([
            'booking_status' => 'cancelled',
        ]);

        return back()->with('status', 'Booking berhasil dibatalkan.');
    }
}
