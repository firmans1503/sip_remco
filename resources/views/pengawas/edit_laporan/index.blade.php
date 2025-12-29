@extends('layouts.pengawas-layout')

@section('title', 'Edit Laporan Kinerja')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Edit Laporan Kinerja</h1>
        <p class="page-subtitle">Perbarui data laporan kinerja pegawai</p>
    </div>

    <div class="card" style="max-width: 1200px; margin: 0 auto;">
        <div class="card-header">✏️ Form Edit Laporan</div>

        @if(session('error'))
            <div class="alert alert-danger">
                ❌ {{ session('error') }}
            </div>
        @endif
        
        <form action="{{ route('pengawas.laporan.update', ['id' => $laporan->id_laporan]) }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Nama Pegawai</label>
                    <select name="nama_pegawai" id="nama_pegawai" required>
                        <option value="">-- Pilih Pegawai --</option>
                        @foreach($pegawai as $p)
                            <option value="{{ $p->nama_pegawai }}" {{ $laporan->nama_pegawai == $p->nama_pegawai ? 'selected' : '' }}>
                                {{ $p->nama_pegawai }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>NIP</label>
                    <input type="text" name="nip" id="nip" readonly value="{{ $laporan->nip }}">
                </div>

                <div class="form-group">
                    <label>Bagian</label>
                    <select name="bagian" required>
                        <option value="">-- Pilih Bagian --</option>
                        <option value="Produksi 1" {{ $laporan->bagian == 'Produksi 1' ? 'selected' : '' }}>Produksi 1</option>
                        <option value="Produksi 2" {{ $laporan->bagian == 'Produksi 2' ? 'selected' : '' }}>Produksi 2</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $laporan->tanggal }}" required>
                </div>

                <div class="form-group">
                    <label>Shift</label>
                    <select name="shift" required>
                        <option value="Pagi" {{ $laporan->shift == 'Pagi' ? 'selected' : '' }}>Pagi</option>
                        <option value="Malam" {{ $laporan->shift == 'Malam' ? 'selected' : '' }}>Malam</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jenis Kerja</label>
                    <select name="jenis_kerja" required>
                        <option value="">-- Pilih Jenis Kerja --</option>
                        @foreach(['Pecah','Giling','Jemur','Timbang','Kontaminasi'] as $jenis)
                            <option value="{{ $jenis }}" {{ $laporan->jenis_kerja == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Jam Masuk</label>
                    <input type="time" name="jam_masuk" value="{{ $laporan->jam_masuk }}" required>
                </div>

                <div class="form-group">
                    <label>Jam Keluar</label>
                    <input type="time" name="jam_keluar" value="{{ $laporan->jam_keluar }}" required>
                </div>

                <div class="form-group">
                    <label>Total Kerja (jam)</label>
                    <input type="number" name="total_kerja" value="{{ $laporan->total_kerja }}" required min="0">
                </div>

                <div class="form-group">
                    <label>Catatan</label>
                    <input type="text" name="catatan" value="{{ $laporan->catatan }}">
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-success">💾 Update Laporan</button>
                <a href="{{ route('pengawas.laporan') }}" class="btn btn-warning">❌ Batal</a>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
$(document).ready(function(){
    $('#nama_pegawai').change(function(){
        var nama = $(this).val();
        if(nama){
            $.ajax({
                url: '{{ route('pengawas.getNip', ['nama_pegawai' => 'PLACEHOLDER']) }}'.replace('PLACEHOLDER', nama),
                type: 'GET',
                success: function(data){
                    $('#nip').val(data.nip);
                },
                error: function(){
                    $('#nip').val('');
                }
            });
        } else {
            $('#nip').val('');
        }
    });
});
</script>
@endsection
