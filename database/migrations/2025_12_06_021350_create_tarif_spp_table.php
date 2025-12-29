<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarif_spp', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_ajaran');           // 2024/2025
            $table->string('tingkat');                // X, XI, XII

            $table->foreignId('kelas_id')
                ->nullable()                          // null = tarif per tingkat
                ->constrained('kelas')
                ->nullOnDelete();

            $table->decimal('nominal', 12, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif_spp');
    }
};