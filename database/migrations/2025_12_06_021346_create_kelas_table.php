<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas');   // X RPL 1, XI TKJ 2, dll
            $table->string('tingkat')->index();      // X, XI, XII
            $table->string('jurusan');      // RPL, TKJ, dll

            $table->foreignId('wali_kelas_id')
                ->nullable()
                ->constrained('pengguna')
                ->nullOnDelete();          // kalau guru dihapus, wali_kelas_id = null

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
