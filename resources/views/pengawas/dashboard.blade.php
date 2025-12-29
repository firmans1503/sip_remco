@extends('layouts.pengawas-layout')

@section('title', 'Dashboard Pengawas')

<style>
tbody tr:hover {
    background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%) !important;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.15) !important;
}
table {
    font-size: 14px;
    min-width: 100%;
}
th, td {
    white-space: nowrap;
    padding: 14px 18px !important;
}
.table-container {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
</style>

@section('content')
    <div class="page-header">
        <h1 class="page-title">Dashboard Pengawas</h1>
        <p class="page-subtitle">Selamat datang, {{ session('nama_pegawai') ?? session('nama') ?? 'Pengawas' }}! 👋</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Produksi 1</h3>
            <h2>{{ $produksi1 ?? 0 }}</h2>
        </div>
        <div class="stat-card green">
            <h3>Produksi 2</h3>
            <h2>{{ $produksi2 ?? 0 }}</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            📊 Data Laporan Kinerja
        </div>
        
        <form method="GET" action="{{ route('pengawas.dashboard') }}" class="filter-section mb-3">
            <div class="filter-item">
                <label>Cari Nama Pegawai</label>
                <input type="text" name="cari_nama" value="{{ request('cari_nama') }}" placeholder="Masukkan nama pegawai...">
            </div>
            <div class="filter-item">
                <label>Filter Bagian</label>
                <select name="filter_bagian">
                    <option value="">-- Semua Bagian --</option>
                    <option value="Produksi 1" {{ request('filter_bagian') == 'Produksi 1' ? 'selected' : '' }}>Produksi 1</option>
                    <option value="Produksi 2" {{ request('filter_bagian') == 'Produksi 2' ? 'selected' : '' }}>Produksi 2</option>
                </select>
            </div>
            <div class="filter-item">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}">
            </div>
            <div>
                <button type="submit" class="btn btn-success">🔍 Cari</button>
                <a href="{{ route('pengawas.dashboard') }}" class="btn btn-warning">🔄 Reset</a>
            </div>
        </form>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Pegawai</th>
                        <th>NIP</th>
                        <th>Bagian</th>
                        <th>Tanggal</th>
                        <th>Shift</th>
                        <th>Jenis Kerja</th>
                        <th>Jam Masuk</th>
                        <th>Jam Keluar</th>
                        <th>Total Kerja</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan ?? [] as $item)
                        <tr>
                            <td>{{ $item->id_laporan }}</td>
                            <td>{{ $item->pegawai->nama_pegawai ?? $item->nama_pegawai }}</td>
                            <td>{{ $item->nip ?? ($item->pegawai->nip ?? '-') }}</td>
                            <td>{{ $item->bagian }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>{{ $item->shift }}</td>
                            <td>{{ $item->jenis_kerja }}</td>
                            <td>{{ $item->jam_masuk }}</td>
                            <td>{{ $item->jam_keluar }}</td>
                            <td>{{ $item->total_kerja }}</td>
                            <td>{{ $item->catatan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center">Belum ada laporan kinerja.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
