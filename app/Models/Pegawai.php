<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    public $timestamps = false;

    protected $fillable = [
        'nama_pegawai',
        'nip',
        'bagian',
        'alamat',
        'kontak'
    ];

    public function laporan()
    {
        return $this->hasMany(LaporanKinerja::class, 'id_pegawai');
    }
}
