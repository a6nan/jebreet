<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kelola Bookings - Admin</title></head>
<body>
    <a href="{{ route('admin.dashboard') }}">&larr; Dashboard Admin</a>
    <h1>Daftar Semua Booking</h1>
    @if(session('status')) <p style="color:green;">{{ session('status') }}</p> @endif

    <table border="1" cellpadding="6">
        <tr>
            <th>Kode</th><th>Pemesan</th><th>Venue / Court</th><th>Jadwal</th><th>Total</th><th>Status</th><th>Aksi</th>
        </tr>
        @foreach($bookings as $b)
        <tr>
            <td>{{ $b->booking_code }}</td>
            <td>{{ $b->customer_name }}<br>{{ $b->customer_phone }}</td>
            <td>{{ $b->court->venue->name }}<br>{{ $b->court->name }}</td>
            <td>{{ $b->booking_date->format('d/m/Y') }}<br>{{ substr($b->start_time,0,5) }}-{{ substr($b->end_time,0,5) }}</td>
            <td>Rp {{ number_format($b->total_price) }} ({{ strtoupper($b->payment_type) }})</td>
            <td>{{ $b->booking_status }} / {{ $b->payment_status }}</td>
            <td>
                <form method="POST" action="{{ route('admin.bookings.status', $b) }}">
                    @csrf @method('PATCH')
                    <select name="booking_status">
                        @foreach(['pending','confirmed','completed','cancelled'] as $st)
                            <option value="{{ $st }}" @selected($b->booking_status === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                    <select name="payment_status">
                        @foreach(['unpaid','dp_paid','paid','expired','failed'] as $pst)
                            <option value="{{ $pst }}" @selected($b->payment_status === $pst)>{{ $pst }}</option>
                        @endforeach
                    </select>
                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>