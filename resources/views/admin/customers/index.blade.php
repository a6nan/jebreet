<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Pelanggan - Admin</title></head>
<body>
    <a href="{{ route('admin.dashboard') }}">&larr; Dashboard Admin</a>
    <h1>Data Pelanggan</h1>
    @if(session('status')) <p style="color:green;">{{ session('status') }}</p> @endif
    <table border="1" cellpadding="6">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>No. HP</th>
            <th>Total Booking</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        @foreach($customers as $c)
        <tr>
            <td>{{ $c->name }}</td>
            <td>{{ $c->email }}</td>
            <td>{{ $c->phone ?? '-' }}</td>
            <td>{{ $c->bookings_count }}</td>
            <td>{{ $c->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td>
                <form method="POST" action="{{ route('admin.customers.toggle', $c) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit">{{ $c->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
