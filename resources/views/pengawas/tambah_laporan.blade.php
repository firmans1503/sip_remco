@extends('layouts.pengawas-layout')

@section('title', 'Tambah Laporan Kinerja')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Tambah Laporan Kinerja</h1>
        <p class="page-subtitle">Buat laporan kinerja pegawai baru</p>
    </div>

    <div class="card" style="max-width: 1200px; margin: 0 auto;">
        <div class="card-header">📝 Form Tambah Laporan</div>
        
        <form action="{{ route('pengawas.laporan.store') }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Nama Pegawai</label>
                    <select name="nama_pegawai" id="nama_pegawai" required>
                        <option value="">-- Pilih Pegawai --</option>
                        @foreach($pegawai as $p)
                            <option value="{{ $p->nama_pegawai }}">
                                {{ $p->nama_pegawai }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>NIP</label>
                    <input type="text" name="nip" id="nip" readonly value="">
                </div>

                <div class="form-group">
                    <label>Bagian</label>
                    <select name="bagian" required>
                        <option value="">-- Pilih Bagian --</option>
                        <option value="Produksi 1">Produksi 1</option>
                        <option value="Produksi 2">Produksi 2</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-group">
                    <label>Shift</label>
                    <select name="shift" required>
                        <option value="">-- Pilih Shift --</option>
                        <option value="Pagi">Pagi</option>
                        <option value="Malam">Malam</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jenis Kerja</label>
                    <select name="jenis_kerja" required>
                        <option value="">-- Pilih Jenis Kerja --</option>
                        @foreach(['Pecah','Giling','Jemur','Timbang','Kontaminasi'] as $jenis)
                            <option value="{{ $jenis }}">{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Jam Masuk</label>
                    <input type="time" name="jam_masuk" required>
                </div>

                <div class="form-group">
                    <label>Jam Keluar</label>
                    <input type="time" name="jam_keluar" required>
                </div>

                <div class="form-group">
                    <label>Total Kerja (jam)</label>
                    <input type="number" name="total_kerja" required min="0" step="0.1">
                </div>

                <div class="form-group">
                    <label>Catatan</label>
                    <input type="text" name="catatan" value="">
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-success">💾 Simpan Laporan</button>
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
