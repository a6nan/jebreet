<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\MatchParticipant;
use App\Models\SportMatch;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MatchController extends Controller
{
    public function index(Request $request)
    {
        $query = SportMatch::with(['creator', 'venue', 'booking.court.venue', 'participants.user'])
            ->whereIn('status', ['open', 'full'])
            ->whereDate('match_date', '>=', now()->toDateString());

        if ($request->filled('sport_type')) {
            $query->where('sport_type', $request->sport_type);
        }

        if ($request->filled('skill_level')) {
            $query->where('skill_level', $request->skill_level);
        }

        $matches = $query->orderBy('match_date')->orderBy('start_time')->get();
        $venues = Venue::where('is_active', true)->get();

        $myConfirmedBookings = Auth::check()
            ? Booking::with('court.venue')
                ->where('user_id', Auth::id())
                ->where('booking_status', 'confirmed')
                ->whereDate('booking_date', '>=', now()->toDateString())
                ->get()
            : collect();

        return view('matches.index', compact('matches', 'venues', 'myConfirmedBookings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'booking_id' => ['nullable', 'exists:bookings,id'],
            'venue_id' => ['required_without:booking_id', 'nullable', 'exists:venues,id'],
            'sport_type' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:120'],
            'match_type' => ['required', 'in:sparring,open_play'],
            'skill_level' => ['required', 'in:all,beginner,intermediate,competitive'],
            'match_date' => ['required_without:booking_id', 'nullable', 'date', 'after_or_equal:today'],
            'start_time' => ['required_without:booking_id', 'nullable'],
            'end_time' => ['required_without:booking_id', 'nullable'],
            'max_players' => ['required', 'integer', 'min:2', 'max:30'],
            'cost_per_person' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        if (! empty($data['booking_id'])) {
            $booking = Booking::with('court.venue')
                ->where('user_id', Auth::id())
                ->where('booking_status', 'confirmed')
                ->findOrFail($data['booking_id']);
            $data['venue_id'] = $booking->court->venue_id;
            $data['match_date'] = $booking->booking_date->toDateString();
            $data['start_time'] = $booking->start_time;
            $data['end_time'] = $booking->end_time;
        }

        $match = SportMatch::create([
            'creator_id' => Auth::id(),
            'booking_id' => $data['booking_id'] ?? null,
            'venue_id' => $data['venue_id'],
            'sport_type' => $data['sport_type'],
            'title' => $data['title'],
            'match_type' => $data['match_type'],
            'skill_level' => $data['skill_level'],
            'match_date' => $data['match_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'max_players' => $data['max_players'],
            'cost_per_person' => $data['cost_per_person'],
            'status' => 'open',
            'description' => $data['description'] ?? null,
        ]);

        // Creator otomatis bergabung sebagai peserta pertama
        MatchParticipant::create([
            'match_id' => $match->id,
            'user_id' => Auth::id(),
            'status' => 'approved',
            'joined_at' => now(),
        ]);

        return back()->with('status', 'Room Main Bersama berhasil dibuat!');
    }

    public function join(SportMatch $sportMatch)
    {
        $error = DB::transaction(function () use ($sportMatch) {
            $locked = SportMatch::lockForUpdate()->findOrFail($sportMatch->id);

            if ($locked->status !== 'open') {
                return 'Room pertandingan sudah penuh atau ditutup.';
            }

            $alreadyJoined = $locked->participants()->where('user_id', Auth::id())->exists();
            if ($alreadyJoined) {
                return 'Kamu sudah terdaftar di room ini.';
            }

            MatchParticipant::create([
                'match_id' => $locked->id,
                'user_id' => Auth::id(),
                'status' => 'approved',
                'joined_at' => now(),
            ]);

            $approvedCount = $locked->participants()->where('status', 'approved')->count();
            if ($approvedCount >= $locked->max_players) {
                $locked->update(['status' => 'full']);
            }

            return null;
        });

        if ($error) {
            return back()->withErrors(['match' => $error]);
        }

        return back()->with('status', 'Berhasil bergabung ke room main bersama!');
    }

    public function leave(SportMatch $sportMatch)
    {
        if ($sportMatch->creator_id === Auth::id()) {
            return back()->withErrors(['match' => 'Pembuat room tidak dapat keluar (gunakan tutup room).']);
        }

        $sportMatch->participants()->where('user_id', Auth::id())->delete();

        if ($sportMatch->status === 'full') {
            $sportMatch->update(['status' => 'open']);
        }

        return back()->with('status', 'Kamu telah keluar dari room.');
    }
}
