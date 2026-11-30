<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Notifikasi Admin - JEBREET!</title></head>
<body>
    <a href="{{ route('admin.dashboard') }}">&larr; Dashboard Admin</a>
    <h1>Notifikasi Admin</h1>
    @if(session('status')) <p style="color:green;">{{ session('status') }}</p> @endif

    <form method="POST" action="{{ route('admin.notifications.read-all') }}" style="margin-bottom:12px;">
        @csrf
        <button type="submit">Tandai Semua Sudah Dibaca</button>
    </form>

    <table border="1" cellpadding="6">
        <tr>
            <th>Waktu</th>
            <th>Judul</th>
            <th>Pesan</th>
            <th>Link</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        @forelse($notifications as $notification)
        <tr>
            <td>{{ $notification->created_at->format('d/m/Y H:i') }}</td>
            <td><strong>{{ $notification->title }}</strong></td>
            <td>{{ $notification->message }}</td>
            <td>
                @if($notification->link)
                    <a href="{{ $notification->link }}">Buka</a>
                @else
                    -
                @endif
            </td>
            <td>{{ $notification->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}</td>
            <td>
                @if(! $notification->is_read)
                    <form method="POST" action="{{ route('admin.notifications.read', $notification) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit">Tandai Dibaca</button>
                    </form>
                @else
                    -
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="6">Belum ada notifikasi.</td></tr>
        @endforelse
    </table>
</body>
</html>
