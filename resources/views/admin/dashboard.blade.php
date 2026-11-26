<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Jebreet</title>
</head>
<body>
    <h1>Dashboard Admin Jebreet</h1>
    <p>Login sebagai: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})</p>

    <ul>
        <li>Total Venue: {{ $totalVenues }}</li>
        <li>Total Lapangan (Courts): {{ $totalCourts }}</li>
        <li>Total Reservasi (Bookings): {{ $totalBookings }}</li>
        <li>Total Room Matchmaking: {{ $totalMatches }}</li>
        <li>Total Pengguna: {{ $totalUsers }}</li>
    </ul>

    <hr>
    <a href="{{ route('home') }}">Lihat Halaman Depan</a> |
    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>