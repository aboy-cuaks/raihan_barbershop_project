<header class="navbar">
    <div class="wadah navbar__isi">
        <a href="{{ route('guest.home') }}" class="merek">
            <img src="{{ asset('assets-guest/img/logo/logo.png') }}" alt="FM Barbershop">
        </a>

        <button type="button" class="navbar__toggle" id="navToggle" aria-label="Buka menu navigasi">
            Menu
        </button>

        <div class="navbar__panel" id="navPanel">
            <nav class="navbar__menu">
                <a href="{{ route('guest.home') }}"
                    class="{{ request()->routeIs('guest.home') ? 'aktif' : '' }}">Beranda</a>
                <a href="{{ route('guest.services') }}"
                    class="{{ request()->routeIs('guest.services') ? 'aktif' : '' }}">Layanan</a>
                <a href="{{ route('guest.contact') }}"
                    class="{{ request()->routeIs('guest.contact') ? 'aktif' : '' }}">Kontak</a>
            </nav>

            <div class="navbar__aksi">
                @auth
                    @if (Auth::user()->role === 'Admin')
                        <a href="{{ route('admin.dashboard') }}" class="tombol tombol-garis tombol-kecil">
                            Dashboard Admin
                        </a>
                    @endif

                    <a href="{{ route('profile.edit') }}" class="navbar__pengguna">
                        @if (Auth::user()->photo_url)
                            <img class="navbar__foto" src="{{ Auth::user()->photo_url }}" alt="Foto {{ Auth::user()->name }}">
                        @else
                            <span class="navbar__inisial">{{ Auth::user()->initials }}</span>
                        @endif
                        <span>{{ Auth::user()->name }}</span>
                    </a>

                    <form method="POST" action="{{ route('guest.logout') }}">
                        @csrf
                        <button type="submit" class="tombol tombol-garis tombol-kecil">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('guest.auth') }}" class="tombol tombol-garis tombol-kecil">Masuk</a>
                    <a href="{{ route('guest.register') }}" class="tombol tombol-emas tombol-kecil">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</header>
