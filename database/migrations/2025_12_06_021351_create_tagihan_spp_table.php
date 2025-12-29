<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan_spp', function (Blueprint $table) {
            $table->id();

            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->cascadeOnDelete();

            $table->foreignId('kelas_id')
                ->constrained('kelas')
                ->cascadeOnDelete();

            $table->foreignId('tarif_spp_id')
                ->nullable()
                ->constrained('tarif_spp')
                ->nullOnDelete();

            $table->unsignedTinyInteger('bulan');   // 1-12
            $table->integer('tahun');
            $table->decimal('nominal', 12, 2);
            $table->date('jatuh_tempo')->nullable();

            $table->enum('status', ['belum_bayar', 'sebagian', 'lunas'])
                ->default('belum_bayar')->index();

            $table->timestamps();

            $table->unique(['siswa_id', 'bulan', 'tahun'], 'tagihan_spp_per_bulan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan_spp');
    }
};
