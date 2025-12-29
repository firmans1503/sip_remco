<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIP Remco - HRD')</title>
    <link rel="stylesheet" href="{{ asset('css/pengawas-modern.css') }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <nav class="navbar">
        <div class="navbar-container">
            <a href="{{ route('hrd.dashboard') }}" class="navbar-brand">📊 SIP REMCO</a>
            <div class="navbar-menu">
                <a href="{{ route('hrd.dashboard') }}" class="{{ request()->routeIs('hrd.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('hrd.data_pegawai') }}" class="{{ request()->routeIs('hrd.data_pegawai') || request()->routeIs('hrd.pegawai.*') ? 'active' : '' }}">
                    Data Pegawai
                </a>
                <a href="{{ route('hrd.riwayat_laporan') }}" class="{{ request()->routeIs('hrd.riwayat_laporan') ? 'active' : '' }}">
                    Riwayat Laporan
                </a>
                <a href="{{ route('hrd.rekap_laporan') }}" class="{{ request()->routeIs('hrd.rekap_laporan*') ? 'active' : '' }}">
                    Rekap Laporan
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
