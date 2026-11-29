@extends('guest.layouts.app')

@section('title', 'Reset Password')

@section('content')
    <section class="contact-form-area section-padding30">
        <div class="container" style="max-width: 600px; margin-top: 60px;">
            <div class="section-tittle text-center mb-40">
                <span>FM Barbershop</span>
                <h2>Reset Password</h2>
                <p>Buat password baru untuk akun Anda.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group mb-3">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                        value="{{ old('email', $email) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="password">Password Baru</label>
                    <input type="password" class="form-control" id="password" name="password" minlength="8" required>
                </div>

                <div class="form-group mb-3">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                        minlength="8" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Reset Password
                </button>

                <a href="{{ route('guest.auth') }}" class="btn btn-secondary">
                    Kembali ke Login
                </a>
            </form>
        </div>
    </section>
@endsection
