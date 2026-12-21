@props(['judul', 'label' => null, 'deskripsi' => null])

<div class="judul-seksi">
    @if ($label)
        <span class="label">{{ $label }}</span>
    @endif

    <h2>{{ $judul }}</h2>

    @if ($deskripsi)
        <p>{{ $deskripsi }}</p>
    @endif
</div>
