@extends('layouts.hrd-layout')

@section('title', 'Rekap Laporan - HRD')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Rekap Laporan Kinerja</h1>
        <p class="page-subtitle">Kelola rekapitulasi kinerja pegawai</p>
    </div>

    <div class="card">
        <div class="card-header">
            📋 Data Rekap Laporan
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('hrd.rekap_laporan.tambah') }}" class="btn btn-primary">+ Tambah Rekap Laporan</a>
        </div>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="GET" action="{{ route('hrd.rekap_laporan') }}" class="filter-section mb-3">
            <div class="filter-item">
                <label>Cari Nama Pegawai</label>
                <input type="text" name="cari_nama" value="{{ request('cari_nama') }}" placeholder="Masukkan nama pegawai...">
            </div>
            <div class="filter-item">
                <label>Filter Periode</label>
                <select name="filter_periode">
                    <option value="">-- Semua Periode --</option>
                    <option value="minggu" {{ request('filter_periode') == 'minggu' ? 'selected' : '' }}>Minggu</option>
                    <option value="bulan" {{ request('filter_periode') == 'bulan' ? 'selected' : '' }}>Bulan</option>
                    <option value="tahun" {{ request('filter_periode') == 'tahun' ? 'selected' : '' }}>Tahun</option>
                </select>
            </div>
            <div class="filter-item">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}">
            </div>
            <div class="d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-success">🔍 Cari</button>
                <a href="{{ route('hrd.rekap_laporan') }}" class="btn btn-warning">🔄 Reset</a>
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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekap as $item)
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
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <a href="{{ route('hrd.rekap_laporan.edit', $item->id_rekap) }}" class="btn btn-success" style="padding: 10px 18px; font-size: 13px; display: flex; align-items: center; gap: 6px;">
                                        <span>✏️</span>
                                        <span>Edit</span>
                                    </a>
                                    <a href="{{ route('hrd.rekap_laporan.hapus', $item->id_rekap) }}" class="btn btn-danger" style="padding: 10px 18px; font-size: 13px; display: flex; align-items: center; gap: 6px; background: linear-gradient(135deg, #f093fb, #f5576c); color: white; box-shadow: 0 4px 15px rgba(240, 147, 251, 0.3);" onclick="return confirm('Yakin ingin hapus rekap laporan ini?')">
                                        <span>🗑️</span>
                                        <span>Hapus</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">Belum ada rekap laporan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
