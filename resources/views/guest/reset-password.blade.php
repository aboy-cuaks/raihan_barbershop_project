@extends('guest.layouts.main')

@section('title', 'Atur Ulang Password')

@section('content')

    <x-guest.judul-halaman judul="Atur Ulang Password" deskripsi="Buat password baru untuk akun Anda." />

    <section class="seksi">
        <div class="wadah halaman-form">
            <div class="kotak">
                <x-guest.notifikasi />

                <form action="{{ route('password.update') }}" method="POST">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="kolom">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required>
                    </div>

                    <div class="kolom">
                        <label for="password">Password Baru</label>
                        <input type="password" id="password" name="password" minlength="8" required>
                    </div>

                    <div class="kolom">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" minlength="8"
                            required>
                    </div>

                    <button type="submit" class="tombol tombol-emas tombol-penuh">Simpan Password</button>
                </form>

                <div class="tautan-bawah">
                    <a href="{{ route('guest.auth') }}">Kembali ke Masuk</a>
                </div>
            </div>
        </div>
    </section>

@endsection
