<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIP Remco - Pengawas')</title>
    <link rel="stylesheet" href="{{ asset('css/pengawas-modern.css') }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('pengawas.dashboard') }}" class="navbar-brand">📊 SIP REMCO</a>
            <div class="navbar-menu">
                <a href="{{ route('pengawas.dashboard') }}" class="{{ request()->routeIs('pengawas.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('pengawas.laporan') }}" class="{{ request()->routeIs('pengawas.laporan*') ? 'active' : '' }}">
                    Laporan
                </a>
                <a href="{{ route('logout') }}" class="btn-logout" onclick="return confirm('Yakin ingin logout?')">
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    @yield('scripts')
</body>
</html>
