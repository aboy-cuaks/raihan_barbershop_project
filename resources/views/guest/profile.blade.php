@extends('guest.layouts.main')

@section('title', 'Profil Saya')

@section('content')

    <x-guest.judul-halaman judul="Profil Saya" deskripsi="Perbarui foto profil Anda." />

    <section class="seksi">
        <div class="wadah halaman-form">
            <div class="kotak">
                <x-guest.notifikasi />

                <div class="profil">
                    @if ($user->photo_url)
                        <img class="profil__foto" id="photoPreview" src="{{ $user->photo_url }}" alt="Foto {{ $user->name }}">
                    @else
                        <img class="profil__foto" id="photoPreview" src="" alt="Pratinjau foto" hidden>
                        <div class="profil__inisial" id="photoInitials">{{ $user->initials }}</div>
                    @endif

                    <h3>{{ $user->name }}</h3>
                    <p>{{ $user->email }}</p>
                </div>

                <form action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="kolom">
                        <label for="photo">Foto Profil</label>
                        <input type="file" id="photo" name="photo" accept="image/png,image/jpeg,image/webp" required>
                        <small>Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                    </div>

                    <button type="submit" class="tombol tombol-emas tombol-penuh">Simpan Foto</button>
                </form>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        // Pratinjau foto sebelum disimpan
        document.getElementById('photo').addEventListener('change', function (event) {
            const file = event.target.files[0];
            const preview = document.getElementById('photoPreview');
            const initials = document.getElementById('photoInitials');

            if (!file) {
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.hidden = false;

            if (initials) {
                initials.hidden = true;
            }
        });
    </script>
@endpush
