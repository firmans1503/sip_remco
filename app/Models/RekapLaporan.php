<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekapLaporan extends Model
{
    protected $table = 'rekap_laporan';
    protected $primaryKey = 'id_rekap';

    protected $fillable = [
        'periode',
        'tanggal_mulai',
        'tanggal_selesai',
        'nama_pegawai',
        'nip',
        'bagian',
        'total_kerja',
        'catatan'
    ];
}
