<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kelola Jadwal & Blokir Slot - Admin</title></head>
<body>
    <a href="{{ route('admin.dashboard') }}">&larr; Dashboard Admin</a>
    <h1>Matriks Jadwal Harian & Blokir Lapangan</h1>
    @if(session('status')) <p style="color:green;">{{ session('status') }}</p> @endif
    @if($errors->any()) <p style="color:red;">{{ $errors->first() }}</p> @endif

    <form method="GET" action="{{ route('admin.schedules.index') }}">
        <label>Venue:</label>
        <select name="venue_id">
            @foreach($venues as $venue)
                <option value="{{ $venue->id }}" @selected($selectedVenue?->id === $venue->id)>
                    {{ $venue->name }} ({{ $venue->city }})
                </option>
            @endforeach
        </select>

        <label>Tanggal:</label>
        <input type="date" name="date" value="{{ $selectedDate }}" required>
        <button type="submit">Tampilkan Jadwal</button>
    </form>

    <hr>

    @if($selectedVenue)
        <h3>Blokir Slot Jadwal ({{ $selectedVenue->name }})</h3>
        <form method="POST" action="{{ route('admin.schedules.blocks.store') }}">
            @csrf
            <select name="court_id" required>
                @foreach($selectedVenue->courts as $court)
                    <option value="{{ $court->id }}">{{ $court->name }}</option>
                @endforeach
            </select>
            <input type="date" name="block_date" value="{{ $selectedDate }}" required>
            <label>Mulai:</label>
            <input type="time" name="start_time" value="08:00" required>
            <label>Selesai:</label>
            <input type="time" name="end_time" value="10:00" required>
            <input type="text" name="reason" placeholder="Alasan blokir (misal: Maintenance)">
            <button type="submit">Blokir Slot</button>
        </form>

        <hr>
        <h3>Matriks Jadwal - {{ $selectedDate }}</h3>
        @forelse($matrix as $row)
            <h4>{{ $row['court']->name }} ({{ $row['court']->sport_type }})</h4>
            <table border="1" cellpadding="6" style="margin-bottom:15px;">
                <tr>
                    <th>Jam</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
                @foreach($row['slots'] as $slot)
                <tr>
                    <td>{{ $slot['label'] }}</td>
                    <td>{{ strtoupper($slot['status']) }}</td>
                    <td>
                        @if($slot['status'] === 'booked' && $slot['booking'])
                            Booking {{ $slot['booking']->booking_code }} ({{ $slot['booking']->customer_name }})
                        @elseif($slot['status'] === 'blocked' && $slot['block'])
                            Diblokir: {{ $slot['block']->reason ?: 'Tanpa keterangan' }}
                        @else
                            Tersedia
                        @endif
                    </td>
                    <td>
                        @if($slot['status'] === 'blocked' && $slot['block'])
                            <form method="POST" action="{{ route('admin.schedules.blocks.destroy', $slot['block']) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Buka Blokir</button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endforeach
            </table>
        @empty
            <p>Belum ada lapangan pada venue ini.</p>
        @endforelse

        @if($blocks->isNotEmpty())
            <h3>Daftar Blokir Aktif Tanggal {{ $selectedDate }}</h3>
            <ul>
                @foreach($blocks as $blk)
                    <li>
                        {{ $blk->court->name }} | {{ substr($blk->start_time, 0, 5) }} - {{ substr($blk->end_time, 0, 5) }}
                        ({{ $blk->reason ?: 'Tanpa alasan' }})
                        <form method="POST" action="{{ route('admin.schedules.blocks.destroy', $blk) }}" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit">Buka Blokir</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    @else
        <p>Belum ada venue terdaftar.</p>
    @endif
</body>
</html>
