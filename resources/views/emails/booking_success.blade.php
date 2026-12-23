@php
    $mulai = \Carbon\Carbon::parse($booking->tanggal_mulai);
    $selesai = \Carbon\Carbon::parse($booking->tanggal_selesai);
    $durasi = $mulai->diffInDays($selesai) + 1;
    $total = $booking->total_biaya;
@endphp
<h2>Booking Berhasil 🎉</h2>

<p>Halo {{ $booking->user->name }},</p>

<p>Booking kostum Anda telah berhasil dilakukan.</p>

<p><strong>Detail:</strong></p>
<ul>
    <li>Kostum: {{ $booking->katalog->nama }}</li>
    <li>Tanggal: {{ $mulai->format('Y-m-d') }} - {{ $selesai->format('Y-m-d') }}</li>
    <li>Durasi: {{ $durasi }} hari</li>
    <li>Total Harga: Rp {{ number_format($total,0,',','.') }}</li>
</ul>

<p>Status: Menunggu Konfirmasi Admin</p>

<p>Terima kasih telah menggunakan layanan kami.</p>
