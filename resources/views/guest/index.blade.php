@extends('guest.layouts.main')

@section('title', 'Beranda')

@section('content')

    {{-- HERO --}}
    <section class="hero">
        <div class="wadah hero__isi">
            <span class="hero__label">Ditangani oleh barber profesional</span>
            <h1>Tampil maksimal, naikkan percaya dirimu</h1>
            <p>FM Barbershop, barbershop terpercaya di Rumbai sejak 2014.</p>
            <a href="{{ route('guest.contact') }}" class="tombol tombol-emas">Hubungi Kami</a>
        </div>
    </section>

    {{-- SELAMAT DATANG --}}
    <section class="seksi">
        <div class="wadah">
            <x-guest.judul-seksi label="Cerita Singkat Owner" judul="Selamat Datang" />

            <div class="selamat">
                <p>Perjalanan saya di dunia barber dimulai pada tahun 2012, saat belajar mencukur dari seorang
                    barber senior. Berawal dari membantu di tempat cukur kecil, saya terus mengasah keterampilan
                    dan belajar memahami kebutuhan pelanggan. Pengalaman ini mengajarkan saya bahwa kualitas,
                    ketekunan, dan kepercayaan adalah kunci dalam membangun usaha.</p>
                <p>Hingga kini, saya terus menjaga komitmen tersebut agar FM Barbershop menjadi tempat cukur
                    terpercaya di Rumbai.</p>
                <img src="{{ asset('assets-guest/img/gallery/ttd-raihan.png') }}" alt="Tanda tangan owner">
            </div>
        </div>
    </section>

    {{-- TIM --}}
    <section class="seksi seksi--putih">
        <div class="wadah">
            <x-guest.judul-seksi judul="Tim Kami" />

            @if ($dataBarber->isEmpty())
                <div class="kosong">Data barber belum tersedia.</div>
            @else
                <div class="grid-tim">
                    @foreach ($dataBarber as $barber)
                        <x-guest.kartu-barber :barber="$barber" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- DAFTAR HARGA --}}
    <section class="seksi">
        <div class="wadah">
            <x-guest.judul-seksi judul="Daftar Harga" />

            @if ($daftarLayanan->isEmpty())
                <div class="kosong">Belum ada layanan yang tersedia.</div>
            @else
                <div class="daftar-harga">
                    @foreach ($daftarLayanan as $layanan)
                        <x-guest.baris-harga :nama="$layanan->nama_layanan" :harga="$layanan->harga" />
                    @endforeach
                </div>

                <div class="seksi__aksi">
                    <a href="{{ route('guest.services') }}" class="tombol">Lihat Detail Layanan</a>
                </div>
            @endif
        </div>
    </section>

    {{-- GALERI: gambar hasil upload, atau foto bawaan jika belum ada --}}
    @php
        $foto = $galeri->isNotEmpty()
            ? $galeri->map(fn($path) => asset('storage/' . $path))
            : collect(['gallery1.png', 'gallery2.png', 'gallery3.png', 'gallery4.png'])
                ->map(fn($file) => asset('assets-guest/img/gallery/' . $file));
    @endphp

    <section class="galeri">
        @foreach ($foto as $url)
            <img src="{{ $url }}" alt="Galeri FM Barbershop {{ $loop->iteration }}">
        @endforeach
    </section>

    {{-- KONTAK --}}
    <section class="seksi">
        <div class="wadah">
            <x-guest.judul-seksi judul="Kontak" />

            <div class="kontak">
                <x-guest.info-kontak ikon="alamat" judul="Alamat Kami">
                    Jl. Tegalsari, Umban Sari, Rumbai, Kota Pekanbaru, Riau 28265
                </x-guest.info-kontak>

                <x-guest.info-kontak ikon="telepon" judul="Telepon">
                    08988223998
                </x-guest.info-kontak>

                <x-guest.info-kontak ikon="email" judul="Email">
                    raihan25si@mahasiswa.pcr.ac.id
                </x-guest.info-kontak>
            </div>
        </div>
    </section>

    {{-- PETA --}}
    <div class="peta">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d593.0611006615193!2d101.42760034148364!3d0.5660263165593494!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5ab9e65f6d3cf%3A0xc4585b872acf5237!2sFM%20BarberShop!5e0!3m2!1sen!2sid!4v1797123246511!5m2!1sen!2sid"
            allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
            title="Lokasi FM Barbershop"></iframe>
    </div>

@endsection
