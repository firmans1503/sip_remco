@extends('layouts.hrd-layout')

@section('title', 'Tambah Pegawai - HRD')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Tambah Pegawai</h1>
        <p class="page-subtitle">Tambahkan data pegawai baru</p>
    </div>

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header">
            ➕ Form Tambah Pegawai
        </div>
        <form action="{{ route('hrd.pegawai.store') }}" method="POST">
            @csrf

            <div class="form-group mb-3">
                <label class="form-label">Nama Pegawai</label>
                <input type="text" name="nama_pegawai" class="form-control" required placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group mb-3">
                <label class="form-label">NIP</label>
                <input type="text" name="nip" class="form-control" placeholder="Masukkan NIP (opsional)">
            </div>

            <div class="form-group mb-3">
                <label class="form-label">Bagian</label>
                <select name="bagian" class="form-control">
                    <option value="">-- Pilih Bagian --</option>
                    <option value="Produksi 1">Produksi 1</option>
                    <option value="Produksi 2">Produksi 2</option>
                </select>
            </div>

            <div class="form-group mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" rows="3" class="form-control" placeholder="Masukkan alamat lengkap"></textarea>
            </div>

            <div class="form-group mb-4">
                <label class="form-label">Kontak</label>
                <input type="text" name="kontak" class="form-control" placeholder="No. HP / Email">
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('hrd.data_pegawai') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">💾 Simpan</button>
            </div>
        </form>
    </div>
@endsection
