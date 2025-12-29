<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pelajaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penugasan_mengajar_id')
                ->constrained('penugasan_mengajar')
                ->cascadeOnDelete();

            $table->string('hari')->index();               // Senin, Selasa, dll
            $table->unsignedTinyInteger('jam_ke')->index(); // 1,2,3...
            $table->time('jam_mulai');
            $table->time('jam_selesai');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pelajaran');
    }
};