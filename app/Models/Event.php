<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'nama_event','tanggal','lokasi','deskripsi',
        'lampiran','status','prioritas','thumbnail','members'
    ];

    protected $casts = [
        'lampiran' => 'array',
        'members'  => 'array',
    ];

    public function karyawans()
    {
        return $this->belongsToMany(
            Karyawans::class,
            'event_karyawans',
            'event_id',
            'id_karyawan'
        );
    }
}