@extends('guest.layouts.main')

@section('title', 'Daftar')

@section('content')

    <x-guest.judul-halaman judul="Daftar" deskripsi="Buat akun baru untuk FM Barbershop." />

    <section class="seksi">
        <div class="wadah halaman-form">
            <div class="kotak">
                <x-guest.notifikasi />

                <form action="{{ route('guest.register.store') }}" method="POST">
                    @csrf

                    <div class="kolom">
                        <label for="name">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="kolom">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    </div>

                    <div class="kolom">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" minlength="8" required>
                    </div>

                    <div class="kolom">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" minlength="8"
                            required>
                    </div>

                    <button type="submit" class="tombol tombol-emas tombol-penuh">Daftar</button>
                </form>

                <div class="tautan-bawah">
                    <span>Sudah punya akun? <a href="{{ route('guest.auth') }}">Masuk</a></span>
                </div>
            </div>
        </div>
    </section>

@endsection
