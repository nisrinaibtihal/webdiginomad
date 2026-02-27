<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Absensis extends Model
{
    use HasFactory;

    protected $table = 'absensis';

    protected $fillable = [
        'id_karyawan',   // yang benar ini
        'tanggal',
        'status_karyawan',
        'waktu_masuk',
        'waktu_keluar',
    ];

    // Relasi ke karyawan
    public function karyawans()
    {
        return $this->belongsTo(karyawans::class, 'id_karyawan', 'id_karyawan');
    }
}
