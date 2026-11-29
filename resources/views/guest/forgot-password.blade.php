@extends('guest.layouts.app')

@section('title', 'Lupa Password')

@section('content')
    <section class="contact-form-area section-padding30">
        <div class="container" style="max-width: 600px; margin-top: 60px;">
            <div class="section-tittle text-center mb-40">
                <span>FM Barbershop</span>
                <h2>Lupa Password</h2>
                <p>Masukkan email Anda untuk menerima link reset password.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Kirim Link Reset
                </button>

                <a href="{{ route('guest.auth') }}" class="btn btn-secondary">
                    Kembali ke Login
                </a>
            </form>
        </div>
    </section>
@endsection
