@extends('guest.layouts.main')

@section('title', 'Layanan')

@section('content')

    <x-guest.judul-halaman judul="Layanan Kami" deskripsi="Pilih perawatan yang sesuai dengan gaya dan kebutuhan Anda." />

    <section class="seksi">
        <div class="wadah">
            @if ($dataLayanan->isEmpty())
                <div class="kosong">Belum ada layanan yang tersedia saat ini.</div>
            @else
                <div class="grid-kartu">
                    @foreach ($dataLayanan as $item)
                        <x-guest.kartu-layanan :layanan="$item" :gambar="$dataGambar->get($item->layanan_id)" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
