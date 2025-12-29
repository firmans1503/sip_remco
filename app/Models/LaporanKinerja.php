<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanKinerja extends Model
{
    protected $table = 'laporan_kinerja'; // pastikan sesuai nama tabel
    protected $primaryKey = 'id_laporan'; // Custom primary key
    public $timestamps = false; // <-- tambahkan ini supaya Laravel tidak paksa created_at dan updated_at

    protected $fillable = [
        'nama_pegawai',
        'nip',
        'bagian',
        'tanggal',
        'shift',
        'jenis_kerja',
        'jam_masuk',
        'jam_keluar',
        'total_kerja',
        'catatan'
    ];

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }
}
