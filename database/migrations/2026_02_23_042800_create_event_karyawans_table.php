<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('event_karyawans', function (Blueprint $table) {
    $table->id();

    $table->unsignedBigInteger('event_id');
    $table->unsignedBigInteger('id_karyawan'); // 🔥 SESUAI TABEL KARYAWANS

    $table->foreign('event_id')
          ->references('id')
          ->on('events')
          ->cascadeOnDelete();

    $table->foreign('id_karyawan')
          ->references('id_karyawan')
          ->on('karyawans')
          ->cascadeOnDelete();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('event_karyawans');
    }
};
