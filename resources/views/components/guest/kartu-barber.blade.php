@props(['barber'])

@php
    $inisial = \Illuminate\Support\Str::of($barber->nama)
        ->explode(' ')
        ->filter()
        ->take(2)
        ->map(fn($kata) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($kata, 0, 1)))
        ->implode('');
@endphp

<article class="tim">
    <div class="tim__foto">{{ $inisial }}</div>
    <h3>{{ $barber->nama }}</h3>
    <p>{{ $barber->spesialisasi }}</p>
</article>
