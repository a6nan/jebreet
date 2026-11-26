<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Jebreet</title>
</head>
<body>
    <h1>Daftar Akun Jebreet</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div>
            <label>Nama:</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <br>
        <div>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <br>
        <div>
            <label>No. HP (Opsional):</label><br>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </div>
        <br>
        <div>
            <label>Password:</label><br>
            <input type="password" name="password" required>
        </div>
        <br>
        <div>
            <label>Konfirmasi Password:</label><br>
            <input type="password" name="password_confirmation" required>
        </div>
        <br>
        <button type="submit">Daftar</button>
    </form>

    <hr>

    <a href="{{ route('auth.google') }}">Daftar dengan Google</a>

    <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
</body>
</html>