<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_absensi', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jadwal_id')
                ->constrained('jadwal_pelajaran')
                ->cascadeOnDelete();

            // snapshot untuk memudahkan laporan
            $table->foreignId('kelas_id')
                ->constrained('kelas')
                ->cascadeOnDelete();

            $table->foreignId('mapel_id')
                ->constrained('mata_pelajaran')
                ->cascadeOnDelete();

            $table->foreignId('guru_id')
                ->constrained('pengguna')
                ->cascadeOnDelete();

            $table->date('tanggal')->index();
            $table->text('materi')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();

            // optional: satu jadwal per hari hanya boleh ada 1 sesi absensi
            $table->unique(['jadwal_id', 'tanggal'], 'sesi_per_jadwal_per_tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_absensi');
    }
};
