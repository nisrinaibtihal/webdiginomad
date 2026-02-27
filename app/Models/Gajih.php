<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Gajih extends Model
{
    use HasFactory;

    protected $table = 'gajih'; // nama tabel di database
    protected $fillable = [
        'id_karyawan',
        'bulan',
        'tahun',
        'gaji_pokok',
        'tunjangan',
        'potongan',
        'total_gaji'
    ];
    public function karyawans()
{
    return $this->belongsTo(karyawans::class, 'id_karyawan', 'id_karyawan');
}


}
