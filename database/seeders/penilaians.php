<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class penilaians extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('penilaians')->insert ([
        'id_karyawan' => $karyawans->id_karyawan,
       'aspek_penilaian' => 'Kedisiplinan',
        'skor' => 85,
        'tanggal_penilaian' => now(),
        'catatan' => 'Karyawan menunjukkan kedisiplinan yang baik.',

    
    
    ]); //
    }
}
