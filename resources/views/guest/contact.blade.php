@extends('guest.layouts.main')

@section('title', 'Kontak')

@section('content')

    <x-guest.judul-halaman judul="Kontak"
        deskripsi="Punya pertanyaan? Kirim pesan dan kami akan membalas lewat email." />

    <section class="seksi">
        <div class="wadah kontak-halaman">

            {{-- Form pesan --}}
            <div class="kotak">
                <h2 class="kotak__judul">Kirim Pesan</h2>

                <x-guest.notifikasi />

                <form action="{{ route('question.store') }}" method="POST">
                    @csrf

                    <div class="baris-dua">
                        <div class="kolom">
                            <label for="nama">Nama</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" minlength="5"
                                maxlength="100" required>
                        </div>

                        <div class="kolom">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="255"
                                required>
                        </div>
                    </div>

                    <div class="kolom">
                        <label for="subjek">Subjek <span class="opsional">(opsional)</span></label>
                        <input type="text" id="subjek" name="subjek" value="{{ old('subjek') }}" maxlength="150">
                    </div>

                    <div class="kolom">
                        <label for="pertanyaan">Pesan</label>
                        <textarea id="pertanyaan" name="pertanyaan" rows="6" minlength="10" maxlength="300"
                            required>{{ old('pertanyaan') }}</textarea>
                    </div>

                    <button type="submit" class="tombol tombol-emas">Kirim Pesan</button>
                </form>
            </div>

            {{-- Info kontak --}}
            <div class="kontak-samping">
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

    {{-- Peta --}}
    <div class="peta">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d593.0611006615193!2d101.42760034148364!3d0.5660263165593494!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5ab9e65f6d3cf%3A0xc4585b872acf5237!2sFM%20BarberShop!5e0!3m2!1sen!2sid!4v1797123246511!5m2!1sen!2sid"
            allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
            title="Lokasi FM Barbershop"></iframe>
    </div>

@endsection
