<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pengaturan Profil Admin - JEBREET!</title></head>
<body>
    <a href="{{ route('admin.dashboard') }}">&larr; Dashboard Admin</a>
    <h1>Pengaturan Profil &amp; Password Admin</h1>
    @if(session('status')) <p style="color:green;">{{ session('status') }}</p> @endif
    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <h3>Profil Admin</h3>
        <p>Email: <strong>{{ $admin->email }}</strong></p>

        <label>Nama:</label><br>
        <input type="text" name="name" value="{{ old('name', $admin->name) }}" required><br><br>

        <label>No. HP:</label><br>
        <input type="text" name="phone" value="{{ old('phone', $admin->phone) }}"><br><br>

        <h3>Ganti Password (Opsional)</h3>
        <label>Password Saat Ini:</label><br>
        <input type="password" name="current_password"><br><br>

        <label>Password Baru:</label><br>
        <input type="password" name="new_password"><br><br>

        <label>Konfirmasi Password Baru:</label><br>
        <input type="password" name="new_password_confirmation"><br><br>

        <button type="submit">Simpan Pengaturan</button>
    </form>
</body>
</html>
