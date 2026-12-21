@extends('guest.layouts.main')

@section('title', 'Lupa Password')

@section('content')

    <x-guest.judul-halaman judul="Lupa Password" deskripsi="Masukkan email Anda untuk menerima link reset password." />

    <section class="seksi">
        <div class="wadah halaman-form">
            <div class="kotak">
                <x-guest.notifikasi />

                <form action="{{ route('password.email') }}" method="POST">
                    @csrf

                    <div class="kolom">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    </div>

                    <button type="submit" class="tombol tombol-emas tombol-penuh">Kirim Link Reset</button>
                </form>

                <div class="tautan-bawah">
                    <a href="{{ route('guest.auth') }}">Kembali ke Masuk</a>
                </div>
            </div>
        </div>
    </section>

@endsection
