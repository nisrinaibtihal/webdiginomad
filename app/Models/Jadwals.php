<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwals extends Model
{
    use HasFactory;

    protected $fillable = [
    'id_karyawan',
    'hari',
    'jam_mulai',
    'jam_selesai',
    'keterangan'];
    public function karyawans()
{
    return $this->belongsTo(karyawans::class, 'id_karyawan', 'id_karyawan');
}

}
