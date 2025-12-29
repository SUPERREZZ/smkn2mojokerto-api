<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan_mengajar', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guru_id')
                ->constrained('pengguna')
                ->cascadeOnDelete();

            $table->foreignId('kelas_id')
                ->constrained('kelas')
                ->cascadeOnDelete();

            $table->foreignId('mapel_id')
                ->constrained('mata_pelajaran')
                ->cascadeOnDelete();

            $table->string('tahun_ajaran')->index();   // 2024/2025
            $table->string('semester')->index();       // ganjil / genap

            $table->timestamps();

            $table->unique(
                ['guru_id', 'kelas_id', 'mapel_id', 'tahun_ajaran', 'semester'],
                'penugasan_mengajar_unik'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penugasan_mengajar');
    }
};
