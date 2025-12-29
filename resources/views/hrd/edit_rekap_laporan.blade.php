@extends('layouts.hrd-layout')

@section('title', 'Edit Rekap Laporan - HRD')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Edit Rekap Laporan</h1>
        <p class="page-subtitle">Perbarui data rekapitulasi kinerja</p>
    </div>

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header">
            ✏️ Form Edit Rekap
        </div>
        <form action="{{ route('hrd.rekap_laporan.update', $rekap->id_rekap) }}" method="POST">
            @csrf

            <div class="form-group mb-3">
                <label class="form-label">Periode</label>
                <select name="periode" class="form-control" required>
                    <option value="minggu" {{ $rekap->periode == 'minggu' ? 'selected' : '' }}>Minggu</option>
                    <option value="bulan" {{ $rekap->periode == 'bulan' ? 'selected' : '' }}>Bulan</option>
                    <option value="tahun" {{ $rekap->periode == 'tahun' ? 'selected' : '' }}>Tahun</option>
                </select>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ $rekap->tanggal_mulai }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ $rekap->tanggal_selesai }}" class="form-control" required>
                </div>
            </div>

            <div class="form-group mb-3">
                <label class="form-label">Nama Pegawai</label>
                <select name="nama_pegawai" class="form-control" required>
                    <option value="">-- Pilih Pegawai --</option>
                    @foreach($pegawai as $p)
                        <option value="{{ $p->nama_pegawai }}" {{ $rekap->nama_pegawai == $p->nama_pegawai ? 'selected' : '' }}>
                            {{ $p->nama_pegawai }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group mb-3">
                <label class="form-label">Bagian</label>
                <select name="bagian" class="form-control" required>
                    <option value="Produksi 1" {{ $rekap->bagian == 'Produksi 1' ? 'selected' : '' }}>Produksi 1</option>
                    <option value="Produksi 2" {{ $rekap->bagian == 'Produksi 2' ? 'selected' : '' }}>Produksi 2</option>
                </select>
            </div>

            <div class="form-group mb-3">
                <label class="form-label">Total Kerja</label>
                <input type="number" name="total_kerja" value="{{ $rekap->total_kerja }}" class="form-control" required min="0">
            </div>

            <div class="form-group mb-4">
                <label class="form-label">Catatan</label>
                <input type="text" name="catatan" value="{{ $rekap->catatan }}" class="form-control">
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('hrd.rekap_laporan') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">💾 Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
