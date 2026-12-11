<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Reset Password - Jebreet</title>
</head>
<body>
    <h1>Buat Password Baru</h1>
    <p>Kode OTP telah dikirim ke <strong>{{ $email }}</strong>.</p>

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <div>
            <label>Kode OTP (6 digit):</label><br>
            <input type="text" name="otp_code" maxlength="6" required autofocus>
        </div>
        <br>
        <div>
            <label>Password Baru:</label><br>
            <input type="password" name="password" required>
        </div>
        <br>
        <div>
            <label>Konfirmasi Password Baru:</label><br>
            <input type="password" name="password_confirmation" required>
        </div>
        <br>
        <button type="submit">Simpan Password Baru</button>
    </form>

    <br>

    <form method="POST" action="{{ route('password.resend') }}">
        @csrf
        <button type="submit">Kirim Ulang OTP</button>
    </form>

    <p><a href="{{ route('login') }}">Kembali ke halaman Login</a></p>
</body>
</html>