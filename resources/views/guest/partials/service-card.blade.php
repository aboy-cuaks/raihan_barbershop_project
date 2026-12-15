@php
    $gambar = isset($dataGambar[$item->layanan_id])
        ? $dataGambar[$item->layanan_id]
        : collect();
@endphp

<div class="col-xl-4 col-lg-4 col-md-6">
    <div class="services-caption text-center mb-30">

        @if ($gambar->isNotEmpty())
            {{-- Gambar utama --}}
            <div class="mb-3">
                <img id="main-gambar-{{ $item->layanan_id }}" src="{{ asset('storage/' . $gambar->first()->path) }}"
                    alt="{{ $item->nama_layanan }}"
                    style="width: 100%; height: 220px; object-fit: cover; border-radius: 8px;">

                {{-- Thumbnail: klik untuk mengganti gambar utama --}}
                @if ($gambar->count() > 1)
                    <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 6px; margin-top: 8px;">
                        @foreach ($gambar as $g)
                            <img src="{{ asset('storage/' . $g->path) }}"
                                alt="Gambar {{ $loop->iteration }} {{ $item->nama_layanan }}"
                                onclick="document.getElementById('main-gambar-{{ $item->layanan_id }}').src = this.src"
                                style="width: 52px; height: 52px; object-fit: cover; border-radius: 6px; cursor: pointer;">
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="service-icon">
                <i class="flaticon-healthcare-and-medical"></i>
            </div>
        @endif

        <div class="service-cap">

            <span class="eyebrow">
                {{ $item->nama_kategori ?? 'Layanan' }}
            </span>

            <h4>
                {{ $item->nama_layanan }}
            </h4>

            <p>
                {{ $item->deskripsi ?? 'Layanan profesional FM Barbershop.' }}
            </p>

            <p>
                Durasi: {{ $item->durasi_menit }} menit
            </p>

            <h5>
                Rp {{ number_format((float) $item->harga, 0, ',', '.') }}
            </h5>

        </div>
    </div>
</div>
