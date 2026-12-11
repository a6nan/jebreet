<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <title>Verifikasi OTP - Jebreet</title>
</head>
<body>
    <h1>Verifikasi Email</h1>
    <p>Masukkan 6 digit kode OTP yang dikirim ke <strong>{{ $email }}</strong>.</p>

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('otp.verify') }}">
        @csrf
        <div>
            <label>Kode OTP (6 digit):</label><br>
            <input type="text" name="otp_code" maxlength="6" required autofocus>
        </div>
        <br>
        <button type="submit">Verifikasi</button>
    </form>

    <br>

    <form method="POST" action="{{ route('otp.resend') }}">
        @csrf
        <button type="submit">Kirim Ulang OTP</button>
    </form>

    <p><a href="{{ route('login') }}">Kembali ke halaman Login</a></p>
</body>
</html>