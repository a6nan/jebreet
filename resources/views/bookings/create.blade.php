<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Booking {{ $venue->name }} - JEBREET!</title></head>
<body>
    <a href="{{ route('venues.show', $venue) }}">&larr; Kembali ke Detail Venue</a>
    <h1>Reservasi: {{ $venue->name }}</h1>

    @if ($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
        </ul>
    @endif

    <form method="GET" action="{{ route('bookings.create', $venue) }}">
        <label>Tanggal Main:</label>
        <input type="date" name="date" value="{{ $selectedDate }}" min="{{ now()->toDateString() }}">

        <label>Pilih Lapangan:</label>
        <select name="court_id">
            @foreach($venue->courts as $c)
                <option value="{{ $c->id }}" @selected($selectedCourt?->id === $c->id)>
                    {{ $c->name }} (Rp {{ number_format($c->priceForDate($selectedDate)) }}/jam)
                </option>
            @endforeach
        </select>
        <button type="submit">Muat Slot</button>
    </form>

    <hr>

    @if($selectedCourt)
    <form method="POST" action="{{ route('bookings.store', $venue) }}">
        @csrf
        <input type="hidden" name="court_id" value="{{ $selectedCourt->id }}">
        <input type="hidden" name="booking_date" value="{{ $selectedDate }}">

        @if($activeOtherOrder)
            <div style="border:1px solid orange; padding:10px; margin-bottom:10px;">
                <strong>Perhatian:</strong> Kamu masih memiliki pesanan aktif yang belum dibayar di
                <strong>{{ $activeOtherOrder->court->venue->name }}</strong> ({{ $activeOtherOrder->booking_code }}).<br>
                <label>
                    <input type="checkbox" name="confirm_switch_venue" value="1" required>
                    Ya, Ganti Venue (batalkan order sebelumnya)
                </label>
            </div>
        @endif

        <h3>1. Pilih Slot Waktu ({{ $selectedDate }})</h3>
        @foreach($slots as $s)
            <label style="margin-right:10px;">
                <input type="checkbox" name="hours[]" value="{{ $s['hour'] }}" @disabled(!$s['available'])>
                {{ $s['label'] }} — Rp {{ number_format($s['price']) }}
                @if(! empty($s['price_label']))
                    <strong>[{{ $s['price_label'] }}]</strong>
                @endif
                {{ $s['available'] ? '' : '(Terisi)' }}
            </label><br>
        @endforeach

        <h3>2. Data Pemesan</h3>
        <label><input type="radio" name="customer_mode" value="account" checked> Sesuai data akun ({{ auth()->user()->name }})</label><br>
        <label><input type="radio" name="customer_mode" value="custom"> Isi data berbeda (baru):</label><br>
        <input type="text" name="customer_name" placeholder="Nama pemesan">
        <input type="text" name="customer_phone" placeholder="No. HP / WA">
        <input type="email" name="customer_email" placeholder="Email">

        <h3>3. Add-ons Tambahan (Opsional)</h3>
        @foreach($addonsCatalog as $code => $addon)
            <label style="margin-right:12px;">
                <input type="checkbox" name="addons[]" value="{{ $code }}" @checked(in_array($code, old('addons', [])))>
                {{ $addon['label'] }} (+Rp {{ number_format($addon['price']) }})
            </label><br>
        @endforeach

        <h3>4. Voucher, Jebreet Points, &amp; Pembayaran</h3>
        <div style="border:1px solid #ddd; padding:8px; margin-bottom:10px;">
            <strong>Badge Anda:</strong> {{ auth()->user()->badge }} |
            <strong>Saldo Jebreet Points:</strong> {{ number_format(auth()->user()->points ?? 0) }} poin
            (1 poin = Rp 100, maks potongan 50% dari subtotal setelah voucher)<br>
            @if((auth()->user()->points ?? 0) > 0)
                <label>
                    <input type="checkbox" name="use_points" value="1" @checked(old('use_points'))>
                    Tukarkan Jebreet Points saya untuk potongan harga
                </label>
            @else
                <small>Kumpulkan poin dengan menyelesaikan transaksi (1 poin per Rp 10.000).</small>
            @endif
        </div>

        <label>Kode Voucher (Opsional: coba <code>JEBREET10</code> atau <code>MABAR20K</code>):</label><br>
        <input type="text" name="voucher_code" value="{{ old('voucher_code') }}"><br><br>

        <label>Skema Pembayaran:</label><br>
        <select name="payment_type">
            <option value="full">Bayar Penuh (100%)</option>
            <option value="dp">Down Payment / DP (50%)</option>
        </select><br><br>

        <label>Metode Pembayaran:</label><br>
        <select name="payment_method">
            <option value="QRIS">QRIS</option>
            <option value="BCA_VA">Transfer Virtual Account BCA</option>
            <option value="MANDIRI_VA">Transfer Virtual Account Mandiri</option>
        </select><br><br>

        <label>Catatan (Opsional):</label><br>
        <input type="text" name="notes"><br><br>

        <button type="submit">Lanjut ke Checkout</button>
    </form>
    @endif
</body>
</html>
