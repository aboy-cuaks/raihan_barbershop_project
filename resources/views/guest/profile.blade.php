@extends('guest.layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <section class="contact-form-area section-padding30">
        <div class="container" style="max-width: 600px; margin-top: 60px;">
            <div class="section-tittle text-center mb-40">
                <span>FM Barbershop</span>
                <h2>Profil Saya</h2>
                <p>Perbarui foto profil Anda.</p>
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

            <div class="text-center mb-4">
                @if ($user->photo_url)
                    <img id="photoPreview" src="{{ $user->photo_url }}" alt="Foto {{ $user->name }}"
                        style="width: 140px; height: 140px; border-radius: 50%; object-fit: cover;">
                @else
                    <img id="photoPreview" src="" alt="Preview foto"
                        style="width: 140px; height: 140px; border-radius: 50%; object-fit: cover; display: none;">
                    <div id="photoInitials"
                        style="width: 140px; height: 140px; border-radius: 50%; background: #d19f68; color: #fff; font-size: 48px; display: inline-flex; align-items: center; justify-content: center;">
                        {{ $user->initials }}
                    </div>
                @endif

                <h4 class="mt-3">{{ $user->name }}</h4>
                <p>{{ $user->email }}</p>
            </div>

            <form action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group mb-3">
                    <label for="photo">Foto Profil</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/png,image/jpeg,image/webp"
                        required>
                    <small>Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Foto</button>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Preview foto langsung sebelum disimpan
        document.getElementById('photo').addEventListener('change', function (event) {
            const file = event.target.files[0];
            const preview = document.getElementById('photoPreview');
            const initials = document.getElementById('photoInitials');

            if (!file) {
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'inline-block';

            if (initials) {
                initials.style.display = 'none';
            }
        });
    </script>
@endpush
