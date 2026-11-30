<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Dashboard Admin - JEBREET!</title></head>
<body>
    <h1>Dashboard Admin JEBREET!</h1>
    <nav>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a> |
        <a href="{{ route('admin.bookings.index') }}">Kelola Bookings</a> |
        <a href="{{ route('admin.venues.index') }}">Kelola Venue &amp; Lapangan</a> |
        <a href="{{ route('admin.categories.index') }}">Kategori Olahraga</a> |
        <a href="{{ route('admin.schedules.index') }}">Jadwal &amp; Blokir Slot</a> |
        <a href="{{ route('admin.customers.index') }}">Data Pelanggan</a> |
        <a href="{{ route('admin.reviews.index') }}">Moderasi Ulasan</a> |
        <a href="{{ route('admin.notifications.index') }}">
            Notifikasi
            @if(($unreadNotifications ?? 0) > 0)
                <span>({{ $unreadNotifications }} baru)</span>
            @endif
        </a> |
        <a href="{{ route('admin.settings.index') }}">Pengaturan</a> |
        <a href="{{ route('home') }}">Halaman Depan</a>
    </nav>
    <hr>
    <ul>
        <li>Total Venue: {{ $totalVenues }}</li>
        <li>Total Lapangan: {{ $totalCourts }}</li>
        <li>Total Bookings: {{ $totalBookings }}</li>
        <li>Total Main Bersama: {{ $totalMatches }}</li>
        <li>Total Pelanggan: {{ $totalUsers }}</li>
        <li>Total Pendapatan (Paid &amp; DP Paid): Rp {{ number_format($totalRevenue ?? 0) }}</li>
        <li>Notifikasi Belum Dibaca: {{ $unreadNotifications ?? 0 }}</li>
    </ul>

    <p>
        <a href="{{ route('admin.reports.bookings.csv') }}">
            <button type="button">Export CSV Pendapatan</button>
        </a>
    </p>
</body>
</html>
