<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Karyawans; 

class Penilaians extends Model
{
    use HasFactory;

    protected $table = 'penilaians';

    protected $fillable = [
        'id_karyawan',
        'kategori',
        'skor',
        'tahun_ajaran',
        'catatan_positif',
        'catatan_perbaikan',
    ];

    // Relasi ke Karyawans
    public function karyawans()
    {
        return $this->belongsTo(Karyawans::class, 'id_karyawan', 'id_karyawan');
    }
}
