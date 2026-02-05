<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Klien extends Model
{
    use HasFactory;

    // Tambahkan bagian ini agar data bisa disimpan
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