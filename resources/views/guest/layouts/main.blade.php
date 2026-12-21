<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>FM Barbershop | @yield('title', 'Beranda')</title>

    <link rel="shortcut icon" href="{{ asset('assets-guest/img/favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets-guest/css/guest.css') }}">

    @stack('styles')
</head>

<body>
    <x-guest.navbar />

    <main>
        @yield('content')
    </main>

    <x-guest.footer />

    <script>
        // Buka/tutup menu navigasi di layar kecil
        document.getElementById('navToggle').addEventListener('click', function () {
            document.getElementById('navPanel').classList.toggle('terbuka');
        });
    </script>

    @stack('scripts')
</body>

</html>
