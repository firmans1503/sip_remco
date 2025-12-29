<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // <--- ubah dari Model
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna'; // sesuaikan nama tabel

    protected $fillable = [
        'nama',
        'email',
        'password',
        'peran'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
