<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Karyawans extends Seeder
{
    public function run(): void
    {
        DB::table('karyawans')->insert([
            'nama' => 'Budi Santoso',
            'nip' => Str::random(10) . '123',
            'jabatan' => 'Staff',
            'tempat_tanggal_lahir' => '1995-05-01',
            'status' => 'Aktif',
            'jenis_kelamin' => 'Laki-laki',
            'agama' => 'Islam',
            'alamat' => 'Jl. Merdeka No. 10',
            'nomor_telepon' => '081234567890',
            'email' => Str::random(5) . '@example.com',
            'tanggal_masuk' => Carbon::now(),
            'image_path' => 'storage/images/min.png', // ✔ tanpa spasi
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
