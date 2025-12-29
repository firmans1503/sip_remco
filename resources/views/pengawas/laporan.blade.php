@extends('layouts.pengawas-layout')

@section('title', 'Laporan Kinerja Pegawai')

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
    <div class="card">
        <div class="card-header">📋 Laporan Kinerja Pegawai</div>
        
        <div style="margin-bottom: 20px;">
            <a href="{{ route('pengawas.laporan.tambah') }}" class="btn btn-success">➕ Tambah Laporan</a>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">
                ❌ {{ session('error') }}
            </div>
        @endif

        <form method="GET" action="{{ route('pengawas.laporan') }}" class="filter-section mb-3">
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
                <a href="{{ route('pengawas.laporan') }}" class="btn btn-warning">🔄 Reset</a>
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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $item)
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
                            <td>{{ $item->catatan }}</td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <a href="{{ route('pengawas.laporan.edit', ['id' => $item->id_laporan]) }}" class="btn btn-success" style="padding: 10px 18px; font-size: 13px; display: flex; align-items: center; gap: 6px;">
                                        <span>✏️</span>
                                        <span>Edit</span>
                                    </a>
                                    <a href="{{ route('pengawas.laporan.hapus', ['id' => $item->id_laporan]) }}" class="btn btn-danger" style="padding: 10px 18px; font-size: 13px; display: flex; align-items: center; gap: 6px; background: linear-gradient(135deg, #f093fb, #f5576c); color: white; box-shadow: 0 4px 15px rgba(240, 147, 251, 0.3);" onclick="return confirm('Yakin ingin hapus laporan ini?')">
                                        <span>🗑️</span>
                                        <span>Hapus</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center">Belum ada laporan kinerja.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
