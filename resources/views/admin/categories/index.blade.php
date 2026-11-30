<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Kelola Kategori Olahraga - Admin</title></head>
<body>
    <a href="{{ route('admin.dashboard') }}">&larr; Dashboard Admin</a>
    <h1>Kelola Kategori Olahraga</h1>
    @if(session('status')) <p style="color:green;">{{ session('status') }}</p> @endif
    @if($errors->any()) <p style="color:red;">{{ $errors->first() }}</p> @endif

    <h3>Tambah Kategori Baru</h3>
    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Nama Kategori (misal: Futsal)" value="{{ old('name') }}" required>
        <input type="text" name="slug" placeholder="Slug opsional (misal: futsal)" value="{{ old('slug') }}">
        <input type="text" name="icon" placeholder="Icon (emoji/class)" value="{{ old('icon') }}">
        <label><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
        <button type="submit">Tambah Kategori</button>
    </form>

    <hr>
    <h3>Daftar Kategori</h3>
    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Slug</th>
            <th>Icon</th>
            <th>Jumlah Lapangan</th>
            <th>Status</th>
            <th>Edit</th>
            <th>Hapus</th>
        </tr>
        @foreach($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>
            <td>{{ $category->name }}</td>
            <td>{{ $category->slug }}</td>
            <td>{{ $category->icon ?? '-' }}</td>
            <td>{{ $category->courts_count }}</td>
            <td>{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td>
                <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" value="{{ $category->name }}" required>
                    <input type="text" name="slug" value="{{ $category->slug }}" required>
                    <input type="text" name="icon" value="{{ $category->icon }}">
                    <label><input type="checkbox" name="is_active" value="1" @checked($category->is_active)> Aktif</label>
                    <button type="submit">Simpan</button>
                </form>
            </td>
            <td>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
