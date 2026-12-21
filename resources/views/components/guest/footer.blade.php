<footer class="footer">
    <div class="wadah">
        <div class="footer__grid">
            <div>
                <a href="{{ route('guest.home') }}" class="merek">
                    <img src="{{ asset('assets-guest/img/logo/logo2_footer.png') }}" alt="FM Barbershop">
                </a>
                <p>Solusi penampilan terbaik untuk Anda.</p>
            </div>

            <div>
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ route('guest.home') }}">Beranda</a></li>
                    <li><a href="{{ route('guest.services') }}">Layanan</a></li>
                    <li><a href="{{ route('guest.contact') }}">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h4>Akun</h4>
                <ul>
                    @auth
                        <li><a href="{{ route('profile.edit') }}">Profil Saya</a></li>
                    @else
                        <li><a href="{{ route('guest.auth') }}">Masuk</a></li>
                        <li><a href="{{ route('guest.register') }}">Daftar</a></li>
                    @endauth
                </ul>
            </div>
        </div>

        <div class="footer__hak">
            &copy; {{ date('Y') }} FM Barbershop. Seluruh hak cipta dilindungi.
        </div>
    </div>
</footer>
