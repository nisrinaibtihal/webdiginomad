<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
           $table->id();
            $table->string('nama_event');
            $table->date('tanggal')->nullable();
            $table->string('lokasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('lampiran')->nullable();
            $table->string('status')->default('Private');
            $table->string('prioritas')->nullable();
            $table->string('thumbnail')->nullable();
            $table->json('members')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};