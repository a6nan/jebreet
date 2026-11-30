<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>JEBREET! - Reservasi Lapangan Olahraga</title></head>
<body>
    <nav>
        <a href="{{ route('home') }}"><strong>JEBREET!</strong></a> |
        <a href="{{ route('venues.explore') }}">Explore Venue</a> |
        @auth
            <a href="{{ route('bookings.index') }}">My Booking</a> |
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a> |
            @endif
            <span>Halo, {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf <button type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a> |
            <a href="{{ route('register') }}">Daftar</a>
        @endauth
        <a href="{{ route('matches.index') }}">Main Bersama</a> |
    </nav>
    <hr>

    <h1>Booking Lapangan Olahraga Online Mudah & Cepat</h1>
    <form action="{{ route('venues.explore') }}" method="GET">
        <input type="text" name="q" placeholder="Cari kota atau nama venue...">
        <select name="sport_type">
            <option value="">Semua Olahraga</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}">{{ ucfirst($cat) }}</option>
            @endforeach
        </select>
        <button type="submit">Cari Venue</button>
    </form>

    <h2>Kategori Olahraga</h2>
    <ul>
        @foreach($categories as $cat)
            <li><a href="{{ route('venues.explore', ['sport_type' => $cat]) }}">{{ ucfirst($cat) }}</a></li>
        @endforeach
    </ul>

    <h2>Venue Populer</h2>
    @foreach($popularVenues as $venue)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <img src="{{ $venue->image_url }}" alt="{{ $venue->name }}" width="260" style="display:block; margin-bottom:8px;">
            <h3>{{ $venue->name }} ({{ $venue->city }})</h3>
            <p>{{ $venue->address }}</p>
            <p>Rating: {{ $venue->average_rating ?: 'Baru' }} | Mulai Rp {{ number_format($venue->starting_price) }}/jam</p>
            <a href="{{ route('venues.show', $venue) }}">Lihat Detail Venue</a>
        </div>
    @endforeach

<hr>
<div id="gemini-chatbox" style="border:1px solid #033E30; padding:12px; max-width:450px;">
    <strong>Asisten AI JEBREET! (Powered by Gemini)</strong>
    <div id="chat-messages" style="height:150px; overflow-y:auto; border:1px solid #ddd; padding:8px; margin:8px 0; font-size:14px;">
        <div><em>Halo! Tanya rekomendasi lapangan, harga weekday/weekend, atau promo JEBREET! di sini.</em></div>
    </div>
    <form id="chat-form">
        <input type="text" id="chat-input" placeholder="Tulis pertanyaan..." style="width:72%;" required>
        <button type="submit">Kirim</button>
    </form>
</div>

<script>
function isSafeUrl(url) {
    return /^(https?:\/\/|\/)/i.test(url);
}

function appendTextWithAutoLinks(container, plainText) {
    const urlRegex = /(https?:\/\/[^\s<>"')]+)/gi;
    let lastIndex = 0;
    let match;

    while ((match = urlRegex.exec(plainText)) !== null) {
        if (match.index > lastIndex) {
            container.appendChild(document.createTextNode(plainText.slice(lastIndex, match.index)));
        }
        const url = match[1];
        if (isSafeUrl(url)) {
            const link = document.createElement('a');
            link.href = url;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            link.textContent = url;
            container.appendChild(link);
        } else {
            container.appendChild(document.createTextNode(url));
        }
        lastIndex = urlRegex.lastIndex;
    }

    if (lastIndex < plainText.length) {
        container.appendChild(document.createTextNode(plainText.slice(lastIndex)));
    }
}

function appendChatMessage(sender, text, allowLinks = false) {
    const box = document.getElementById('chat-messages');
    const row = document.createElement('div');
    const label = document.createElement('strong');
    label.textContent = sender + ': ';
    row.appendChild(label);

    if (!allowLinks) {
        row.appendChild(document.createTextNode(text));
    } else {
        const anchorRegex = /<a\s+[^>]*href=["']([^"']+)["'][^>]*>(.*?)<\/a>/gi;
        let lastIndex = 0;
        let match;

        while ((match = anchorRegex.exec(text)) !== null) {
            if (match.index > lastIndex) {
                appendTextWithAutoLinks(row, text.slice(lastIndex, match.index));
            }

            const href = match[1].trim();
            const linkText = match[2].replace(/<[^>]*>/g, '').trim() || href;
            if (isSafeUrl(href)) {
                const link = document.createElement('a');
                link.href = href;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.textContent = linkText;
                row.appendChild(link);
            } else {
                row.appendChild(document.createTextNode(linkText));
            }
            lastIndex = anchorRegex.lastIndex;
        }

        if (lastIndex < text.length) {
            appendTextWithAutoLinks(row, text.slice(lastIndex));
        }
    }

    box.appendChild(row);
    box.scrollTop = box.scrollHeight;
}

document.getElementById('chat-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const input = document.getElementById('chat-input');
    const msg = input.value.trim();
    if (!msg) return;

    appendChatMessage('Kamu', msg, false);
    input.value = '';

    const res = await fetch("{{ route('chat.gemini') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ message: msg })
    });
    const data = await res.json();
    appendChatMessage('Jebreet AI', data.reply ?? 'Maaf, terjadi gangguan.', true);
});
</script>

</body>
</html>