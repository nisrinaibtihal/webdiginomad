<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_karyawan');
            $table->string('kategori');
            $table->integer('skor');
            $table->string('tahun_ajaran'); // misal 2024-2025
            $table->text('catatan_positif')->nullable();
            $table->text('catatan_perbaikan')->nullable();

            $table->timestamps();

           $table->foreign('id_karyawan')->references('id_karyawan')->on('karyawans')->onDelete('cascade');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
