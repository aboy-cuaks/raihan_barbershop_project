@extends('guest.layouts.main')

@section('title', 'Masuk')

@section('content')

    <x-guest.judul-halaman judul="Masuk" deskripsi="Masukkan email dan password akun Anda." />

    <section class="seksi">
        <div class="wadah halaman-form">
            <div class="kotak">
                <x-guest.notifikasi />

                <form action="{{ route('guest.login') }}" method="POST">
                    @csrf

                    <div class="kolom">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    </div>

                    <div class="kolom">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <button type="submit" class="tombol tombol-emas tombol-penuh">Masuk</button>
                </form>

                <div class="pemisah"><span>atau</span></div>

                <a href="{{ route('redirect.google') }}" class="tombol tombol-gelap tombol-penuh">
                    Masuk dengan Google
                </a>

                <div class="tautan-bawah">
                    <a href="{{ route('password.request') }}">Lupa password?</a>
                    <span>Belum punya akun? <a href="{{ route('guest.register') }}">Daftar</a></span>
                </div>
            </div>
        </div>
    </section>

@endsection
