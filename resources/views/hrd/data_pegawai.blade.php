@extends('layouts.hrd-layout')

@section('title', 'Data Pegawai - HRD')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Data Pegawai</h1>
        <p class="page-subtitle">Kelola data pegawai perusahaan</p>
    </div>

    <div class="card">
        <div class="card-header">
            📋 Daftar Pegawai
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('hrd.pegawai.tambah') }}" class="btn btn-primary">+ Tambah Pegawai</a>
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

        <form method="GET" action="{{ route('hrd.data_pegawai') }}" class="filter-section mb-3">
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
            <div class="d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-success">🔍 Cari</button>
                <a href="{{ route('hrd.data_pegawai') }}" class="btn btn-warning">🔄 Reset</a>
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
                        <th>Alamat</th>
                        <th>Kontak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pegawai as $p)
                        <tr>
                            <td>{{ $p->id }}</td>
                            <td>{{ $p->nama_pegawai }}</td>
                            <td>{{ $p->nip }}</td>
                            <td>{{ $p->bagian }}</td>
                            <td>{{ $p->alamat }}</td>
                            <td>{{ $p->kontak }}</td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <a href="{{ route('hrd.pegawai.edit', $p->id) }}" class="btn btn-success" style="padding: 10px 18px; font-size: 13px; display: flex; align-items: center; gap: 6px;">
                                        <span>✏️</span>
                                        <span>Edit</span>
                                    </a>
                                    <a href="{{ route('hrd.pegawai.hapus', $p->id) }}" class="btn btn-danger" style="padding: 10px 18px; font-size: 13px; display: flex; align-items: center; gap: 6px; background: linear-gradient(135deg, #f093fb, #f5576c); color: white; box-shadow: 0 4px 15px rgba(240, 147, 251, 0.3);" onclick="return confirm('Yakin ingin hapus data pegawai ini?')">
                                        <span>🗑️</span>
                                        <span>Hapus</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data pegawai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
