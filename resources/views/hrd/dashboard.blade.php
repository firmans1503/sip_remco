@extends('layouts.hrd-layout')

@section('title', 'Dashboard HRD')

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
        <h1 class="page-title">Dashboard HRD</h1>
        <p class="page-subtitle">Selamat datang, {{ session('nama_pegawai') ?? session('nama') ?? 'HRD' }}! 👋</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Pegawai</h3>
            <h2>{{ $totalPegawai ?? 0 }}</h2>
        </div>
        <div class="stat-card green">
            <h3>Total Rekap Laporan</h3>
            <h2>{{ $totalRekapLaporan ?? 0 }}</h2>
        </div>
    </div>

    <div class="card">
        <div class="card-header">📊 Rekap Laporan Kinerja</div>
        
        <form method="GET" action="{{ route('hrd.dashboard') }}" class="filter-section mb-3">
            <div class="filter-item">
                <label>Cari Nama Pegawai</label>
                <input type="text" name="cari_nama" value="{{ request('cari_nama') }}" placeholder="Masukkan nama pegawai...">
            </div>
            <div class="filter-item">
                <label>Filter Periode</label>
                <select name="filter_periode">
                    <option value="">-- Semua Periode --</option>
                    @foreach($periodeList ?? [] as $p)
                        <option value="{{ $p }}" {{ request('filter_periode') == $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-item">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}">
            </div>
            <div>
                <button type="submit" class="btn btn-success">🔍 Cari</button>
                <a href="{{ route('hrd.dashboard') }}" class="btn btn-warning">🔄 Reset</a>
            </div>
        </form>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID Rekap</th>
                        <th>Periode</th>
                        <th>Tanggal</th>
                        <th>Nama Pegawai</th>
                        <th>NIP</th>
                        <th>Bagian</th>
                        <th>Total Kerja</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapLaporan ?? [] as $item)
                        <tr>
                            <td>{{ $item->id_rekap }}</td>
                            <td>{{ ucfirst($item->periode) }}</td>
                            <td>
                                @if($item->tanggal_mulai && $item->tanggal_selesai)
                                    {{ date('d/m/Y', strtotime($item->tanggal_mulai)) }} - {{ date('d/m/Y', strtotime($item->tanggal_selesai)) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $item->nama_pegawai }}</td>
                            <td>{{ $item->nip ?? '-' }}</td>
                            <td>{{ $item->bagian }}</td>
                            <td>{{ $item->total_kerja }}</td>
                            <td>{{ $item->catatan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada rekap laporan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
