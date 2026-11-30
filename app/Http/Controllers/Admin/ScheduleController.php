<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CourtBlock;
use App\Models\Venue;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $selectedDate = $request->input('date', now()->toDateString());
        $venues = Venue::with(['courts' => fn ($q) => $q->orderBy('name')])->orderBy('name')->get();
        $selectedVenueId = $request->input('venue_id', $venues->first()?->id);
        $selectedVenue = $venues->firstWhere('id', (int) $selectedVenueId) ?? $venues->first();

        $matrix = [];
        $blocks = collect();

        if ($selectedVenue) {
            $openHour = (int) substr($selectedVenue->open_time, 0, 2);
            $closeHour = (int) substr($selectedVenue->close_time, 0, 2);
            $courtIds = $selectedVenue->courts->pluck('id');

            $bookingsByCourt = Booking::whereIn('court_id', $courtIds)
                ->whereDate('booking_date', $selectedDate)
                ->whereIn('booking_status', ['pending', 'confirmed'])
                ->get()
                ->groupBy('court_id');

            $blocks = CourtBlock::with('court')
                ->whereIn('court_id', $courtIds)
                ->whereDate('block_date', $selectedDate)
                ->orderBy('start_time')
                ->get();

            $blocksByCourt = $blocks->groupBy('court_id');

            foreach ($selectedVenue->courts as $court) {
                $courtBookings = $bookingsByCourt->get($court->id, collect());
                $courtBlocks = $blocksByCourt->get($court->id, collect());
                $slots = [];

                for ($h = $openHour; $h < $closeHour; $h++) {
                    $hourStart = sprintf('%02d:00:00', $h);
                    $hourEnd = sprintf('%02d:00:00', $h + 1);

                    $booking = $courtBookings->first(
                        fn ($b) => $b->start_time < $hourEnd && $b->end_time > $hourStart
                    );
                    $block = $courtBlocks->first(
                        fn ($blk) => $blk->start_time < $hourEnd && $blk->end_time > $hourStart
                    );

                    $status = 'available';
                    if ($booking) {
                        $status = 'booked';
                    } elseif ($block) {
                        $status = 'blocked';
                    }

                    $slots[] = [
                        'hour' => $h,
                        'label' => sprintf('%02d:00 - %02d:00', $h, $h + 1),
                        'status' => $status,
                        'booking' => $booking,
                        'block' => $block,
                    ];
                }

                $matrix[] = [
                    'court' => $court,
                    'slots' => $slots,
                ];
            }
        }

        return view('admin.schedules.index', compact(
            'venues', 'selectedVenue', 'selectedDate', 'matrix', 'blocks'
        ));
    }

    public function storeBlock(Request $request)
    {
        $data = $request->validate([
            'court_id' => ['required', 'exists:courts,id'],
            'block_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $startTime = $data['start_time'].':00';
        $endTime = $data['end_time'].':00';

        $hasBooking = Booking::where('court_id', $data['court_id'])
            ->whereDate('booking_date', $data['block_date'])
            ->whereIn('booking_status', ['pending', 'confirmed'])
            ->where(function ($q) use ($startTime, $endTime) {
                $q->where('start_time', '<', $endTime)
                    ->where('end_time', '>', $startTime);
            })
            ->exists();

        if ($hasBooking) {
            return back()->withErrors(['schedule' => 'Slot sudah memiliki booking aktif dan tidak dapat diblokir.'])->withInput();
        }

        CourtBlock::create([
            'court_id' => $data['court_id'],
            'block_date' => $data['block_date'],
            'start_time' => $startTime,
            'end_time' => $endTime,
            'reason' => $data['reason'] ?? null,
        ]);

        return back()->with('status', 'Slot jadwal berhasil diblokir.');
    }

    public function destroyBlock(CourtBlock $courtBlock)
    {
        $courtBlock->delete();

        return back()->with('status', 'Blokir slot jadwal berhasil dibuka.');
    }
}
