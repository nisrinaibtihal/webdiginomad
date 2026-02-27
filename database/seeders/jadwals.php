<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use DB;

class jadwals extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('jadwals')->insert ([
        "id_karyawan" => $karyawans->id_karyawan,
        'hari' => 'Senin',
        'jam_mulai' => '08:00:00',
        'jam_selesai' => '17:00:00',
        'keterangan' => 'Jam Kerja Reguler',
        //
         ]);
    }
}
