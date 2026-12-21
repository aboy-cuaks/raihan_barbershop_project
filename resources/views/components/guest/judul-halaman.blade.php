@props(['judul', 'deskripsi' => null])

<section class="judul-halaman">
    <div class="wadah">
        <h1>{{ $judul }}</h1>

        @if ($deskripsi)
            <p>{{ $deskripsi }}</p>
        @endif
    </div>
</section>