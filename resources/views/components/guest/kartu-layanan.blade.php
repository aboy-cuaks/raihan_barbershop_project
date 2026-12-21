@props(['layanan', 'gambar' => null])

@php
    $daftarGambar = $gambar ?? collect();
@endphp

<article class="kartu">
    @if ($daftarGambar->isNotEmpty())
        <img class="kartu__utama" id="gambar-utama-{{ $layanan->layanan_id }}"
            src="{{ asset('storage/' . $daftarGambar->first()->path) }}" alt="{{ $layanan->nama_layanan }}">

        {{-- Thumbnail: klik untuk mengganti gambar utama --}}
        @if ($daftarGambar->count() > 1)
            <div class="kartu__thumb">
                @foreach ($daftarGambar as $item)
                    <img src="{{ asset('storage/' . $item->path) }}"
                        alt="Gambar {{ $loop->iteration }} {{ $layanan->nama_layanan }}"
                        onclick="document.getElementById('gambar-utama-{{ $layanan->layanan_id }}').src = this.src">
                @endforeach
            </div>
        @endif
    @else
        <div class="kartu__kosong">Belum ada gambar</div>
    @endif

    <div class="kartu__isi">
        <span class="kartu__kategori">{{ $layanan->nama_kategori ?? 'Layanan' }}</span>
        <h3 class="kartu__judul">{{ $layanan->nama_layanan }}</h3>
        <p class="kartu__deskripsi">
            {{ \Illuminate\Support\Str::limit($layanan->deskripsi ?? 'Layanan profesional FM Barbershop.', 90) }}
        </p>

        <div class="kartu__bawah">
            <span>{{ $layanan->durasi_menit }} menit</span>
            <span class="kartu__harga">Rp {{ number_format((float) $layanan->harga, 0, ',', '.') }}</span>
        </div>
    </div>
</article>
