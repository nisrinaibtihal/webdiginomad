<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // ← WAJIB ADA
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // cek apakah ada karyawan
        $karyawan = DB::table('karyawans')->first();

        // kalau tidak ada → buat 1 karyawan dulu
        if (!$karyawan) {
            $id = DB::table('karyawans')->insertGetId([
                'nama' => 'Budi Santoso',
                'nip' => Str::random(10),
                'jabatan' => 'Staff',
                'tempat_tanggal_lahir' => '1995-05-01',
                'status' => 'Aktif',
                'jenis_kelamin' => 'Laki-laki',
                'agama' => 'Islam',
                'alamat' => 'Jl. Merdeka No. 10',
                'nomor_telepon' => '081234567890',
                'email' => Str::random(5).'@example.com',
                'tanggal_masuk' => Carbon::now(),
                'image_path' => 'storage/images/min.png',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $id = $karyawan->id_karyawan;
        }

        // seed absensi
        DB::table('absensis')->insert([
            "id_karyawan" => $id,
            "tanggal" => now(),
            "status_karyawan" => "hadir",
            "waktu_masuk" => now(),
            "waktu_keluar" => now(),
        ]);

        // panggil seeder lain bila ada
        // $this->call([
        //     Karyawans::class,
        //     Absensis::class,
        // ]);
        $this->call(EventSeeder::class);

    }
    
}
