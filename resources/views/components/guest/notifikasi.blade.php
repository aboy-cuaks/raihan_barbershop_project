{{-- Pesan flash (success/error) dan daftar error validasi. galat=false jika error ditampilkan di tempat lain --}}
@props(['galat' => true])

@if (session('success'))
    <div class="notifikasi notifikasi--sukses">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="notifikasi notifikasi--galat">{{ session('error') }}</div>
@endif

@if ($galat && $errors->any())
    <div class="notifikasi notifikasi--galat">
        @foreach ($errors->all() as $pesan)
            <div>{{ $pesan }}</div>
        @endforeach
    </div>
@endif
