@props(['nama', 'harga'])

<div class="baris-harga">
    <span class="baris-harga__nama">{{ $nama }}</span>
    <span class="baris-harga__garis"></span>
    <span class="baris-harga__harga">Rp {{ number_format((float) $harga, 0, ',', '.') }}</span>
</div>
