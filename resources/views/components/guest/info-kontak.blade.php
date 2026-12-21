@props(['judul', 'ikon'])

<div class="info-kontak">
    <span class="info-kontak__ikon">
        <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            @if ($ikon === 'email')
                <rect x="3" y="5" width="18" height="14" rx="1"></rect>
                <path d="m3 6 9 7 9-7"></path>
            @elseif ($ikon === 'telepon')
                <path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z">
                </path>
            @else
                <path d="M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"></path>
                <circle cx="12" cy="9" r="2.5"></circle>
            @endif
        </svg>
    </span>

    <div>
        <h4>{{ $judul }}</h4>
        <p>{{ $slot }}</p>
    </div>
</div>
