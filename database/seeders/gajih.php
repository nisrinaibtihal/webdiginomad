<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class gajih extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('gajih')->insert ([
         "id_karyawan" => $karyawans->id_karyawan,
        'bulan' => 'September',
        'tahun' => '2025',
        'gaji_pokok' => 5000000,
        'tunjangan' => 1000000,
        'potongan' => 500000,
        'total_gaji' => 5500000,
        'created_at' => now(),
        'updated_at' => now(),

        //
       ]);
    }
}
