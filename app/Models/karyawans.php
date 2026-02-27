<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class karyawans extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_karyawan';
    protected $table = 'karyawans'; 
    // Nama tabel di database
    protected $fillable = [
        'nama',
        'NIP',
        'jabatan',
        'tempat_tanggal_lahir',
        'status',
        'jenis_kelamin',
        'agama',
        'alamat',
        'nomor_telepon',
        'email',
        'tanggal_masuk',
        'image_path',

    ];
    public function absensis()
{
    return $this->hasMany(Absensi::class, 'id_karyawan', 'id_karyawan');
}
public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}


public function events()
{
    return $this->belongsToMany(
        Event::class,
        'event_karyawans',
        'id_karyawan',
        'event_id'
    );
}
}
