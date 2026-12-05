<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Temukan Acara Kampus') · Agendain</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="public-body">
<header class="topnav">
    <div class="container">
        <a href="{{ route('home') }}" class="brand">Agendain<span>.</span></a>
        <nav>
            <a href="{{ route('discovery.index') }}">Jelajahi Acara</a>
            @auth
                <a href="{{ route('registrations.mine') }}">Pendaftaran Saya</a>
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
            @endauth
        </nav>
    </div>
</header>

<main class="@yield('main-class', 'public-main')">
    <div class="container">
        @include('layouts.partials.flash')
    </div>
    @yield('content')
</main>

<footer class="footer">
    <div class="container">© {{ date('Y') }} Agendain · Platform kegiatan organisasi kampus · Kelompok 1 PAW TI-D</div>
</footer>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
