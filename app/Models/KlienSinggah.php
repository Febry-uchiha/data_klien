<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KlienSinggah extends Model
{
    use HasFactory;

    protected $fillable = [
        'foto',
        'nama',
        'alamat',
        'jenis_kelamin',
        'jenis_klien',
        'rujukan',
        'penempatan',
        'tanggal_masuk',
        'tanggal_keluar',
    ];
}