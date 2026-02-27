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
        Schema::create('gajih', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("id_karyawan");
            $table->string('bulan');
            $table->string('tahun');
            $table->integer('gaji_pokok');
            $table->integer('tunjangan');
            $table->integer('potongan');
            $table->integer('total_gaji');
            $table->timestamps();
             $table->foreign("id_karyawan")->references("id_karyawan")->on("karyawans")->onDelete("cascade");
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gajih');
    }
};
