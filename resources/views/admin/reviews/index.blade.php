<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Moderasi Ulasan - Admin</title></head>
<body>
    <a href="{{ route('admin.dashboard') }}">&larr; Dashboard Admin</a>
    <h1>Moderasi Ulasan Pelanggan</h1>
    @foreach($reviews as $r)
        <div style="border:1px solid #ccc; padding:8px; margin-bottom:8px;">
            <strong>{{ $r->venue->name }}</strong> oleh {{ $r->user->name }} ({{ $r->rating }}/5): "{{ $r->comment }}"
            [Status: {{ $r->is_visible ? 'Tampil' : 'Disembunyikan' }}]
            <form method="POST" action="{{ route('admin.reviews.toggle', $r) }}" style="display:inline;">
                @csrf @method('PATCH')
                <button type="submit">{{ $r->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button>
            </form>
        </div>
    @endforeach
</body>
</html>