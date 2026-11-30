<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Dashboard Admin - JEBREET!</title></head>
<body>
    <h1>Dashboard Admin JEBREET!</h1>
    <nav>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a> |
        <a href="{{ route('admin.bookings.index') }}">Kelola Bookings</a> |
        <a href="{{ route('admin.venues.index') }}">Kelola Venue & Lapangan</a> |
        <a href="{{ route('admin.customers.index') }}">Data Pelanggan</a> |
        <a href="{{ route('admin.reviews.index') }}">Moderasi Ulasan</a> |
        <a href="{{ route('home') }}">Halaman Depan</a>
    </nav>
    <hr>
    <ul>
        <li>Total Venue: {{ $totalVenues }}</li>
        <li>Total Lapangan: {{ $totalCourts }}</li>
        <li>Total Bookings: {{ $totalBookings }}</li>
        <li>Total Main Bersama: {{ $totalMatches }}</li>
        <li>Total Pelanggan: {{ $totalUsers }}</li>
    </ul>
</body>
</html>