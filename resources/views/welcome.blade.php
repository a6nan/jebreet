<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jebreet</title>
</head>
<body>
    <h1>Jebreet</h1>

    @auth
        <p>Halo, <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @else
        <a href="{{ route('login') }}">Login</a> |
        <a href="{{ route('register') }}">Register</a>
    @endauth
</body>
</html>