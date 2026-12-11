<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Lupa Password - Jebreet</title>
</head>
<body>
    <h1>Lupa Password</h1>
    <p>Masukkan email akun kamu untuk menerima kode OTP reset password.</p>

    @if ($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div>
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <br>
        <button type="submit">Kirim Kode OTP</button>
    </form>

    <p><a href="{{ route('login') }}">Kembali ke halaman Login</a></p>
</body>
</html>