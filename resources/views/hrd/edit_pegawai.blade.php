@extends('layouts.hrd-layout')

@section('title', 'Edit Pegawai - HRD')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Edit Data Pegawai</h1>
        <p class="page-subtitle">Perbarui informasi pegawai</p>
    </div>

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header">
            ✏️ Form Edit Pegawai
        </div>
        <form action="{{ route('hrd.pegawai.update', $pegawai->id) }}" method="POST">
            @csrf

            <div class="form-group mb-3">
                <label class="form-label">Nama Pegawai</label>
                <input type="text" name="nama_pegawai" value="{{ $pegawai->nama_pegawai }}" class="form-control" required>
            </div>

            <div class="form-group mb-3">
                <label class="form-label">NIP</label>
                <input type="text" name="nip" value="{{ $pegawai->nip }}" class="form-control">
            </div>

            <div class="form-group mb-3">
                <label class="form-label">Bagian</label>
                <select name="bagian" class="form-control">
                    <option value="">-- Pilih Bagian --</option>
                    <option value="Produksi 1" {{ $pegawai->bagian == 'Produksi 1' ? 'selected' : '' }}>Produksi 1</option>
                    <option value="Produksi 2" {{ $pegawai->bagian == 'Produksi 2' ? 'selected' : '' }}>Produksi 2</option>
                </select>
            </div>

            <div class="form-group mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" rows="3" class="form-control">{{ $pegawai->alamat }}</textarea>
            </div>

            <div class="form-group mb-4">
                <label class="form-label">Kontak</label>
                <input type="text" name="kontak" value="{{ $pegawai->kontak }}" class="form-control">
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('hrd.data_pegawai') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">💾 Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
