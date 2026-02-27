<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('karyawans', function (Blueprint $table) {
            $table->id("id_karyawan");
            $table->string("nama");
            $table->string("NIP");
            $table->string("jabatan");
            $table->date("tempat_tanggal_lahir");
            $table->string("status");
            $table->string("jenis_kelamin");
            $table->string("agama");
            $table->string("alamat");
            $table->string("nomor_telepon");
            $table->string("email");
            $table->date("tanggal_masuk");
            $table->string("image_path");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karyawans');
    }
};
