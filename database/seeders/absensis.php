<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use DB;

class absensis extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
$karyawan = DB::table('karyawans')->first();

DB::table('absensis')->insert([
    "id_karyawan" => $karyawans->id_karyawan, // WAJIB
    "tanggal" => now(),
    "status_karyawan" => "hadir",
    "waktu_masuk" => now(),
    "waktu_keluar" => now(),
]);

       
    }
}
