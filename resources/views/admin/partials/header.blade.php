<header class="topbar">
    <div class="topbar-left">
        <button class="icon-btn" id="sidebarToggle" type="button" aria-label="Buka sidebar">☰</button>
        <div class="divider"></div>
        <nav class="topnav">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                href="{{ route('admin.dashboard') }}">Ringkasan</a>
            <a class="{{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}"
                href="{{ route('admin.pelanggan.index') }}">Pelanggan</a>
            <a class="{{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}"
                href="{{ route('admin.layanan.index') }}">Layanan</a>
            <a class="{{ request()->routeIs('admin.barber.*') ? 'active' : '' }}"
                href="{{ route('admin.barber.index') }}">Barber</a>
            <a class="{{ request()->routeIs('admin.user.*') ? 'active' : '' }}" href="{{ route('admin.user.index') }}">
                User
            </a>
        </nav>
    </div>
    <div class="topbar-actions">
        <div class="search-box"><span>⌕</span><input id="globalSearch" type="search"
                placeholder="Cari di halaman ini..." autocomplete="off"></div>
        <button class="icon-btn" id="themeToggle" type="button" aria-label="Ubah tema">☾</button>
        <div class="profile-wrap">
            <button class="profile-button" type="button" id="profileButton" aria-label="Menu profil">
                @if (Auth::user()->photo_url)
                    <img class="avatar avatar-small" src="{{ Auth::user()->photo_url }}" alt="Foto {{ Auth::user()->name }}"
                        style="object-fit: cover;">
                @else
                    <span class="avatar avatar-small">{{ Auth::user()->initials }}</span>
                @endif
            </button>
            <div class="profile-menu" id="profileMenu" hidden>
                <div class="profile-heading">
                    <strong>{{ Auth::user()->name }}</strong><span>{{ Auth::user()->role }}</span>@if (session('last_login'))<span>Login
                    terakhir: {{ session('last_login') }}</span>@endif</div><a
                    href="{{ route('admin.dashboard') }}">Dashboard</a><a href="{{ route('guest.home') }}"
                    target="_blank" rel="noopener">Lihat Guest</a>
                <form method="POST" action="{{ route('guest.logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </div>
        </div>
    </div>
</header>
