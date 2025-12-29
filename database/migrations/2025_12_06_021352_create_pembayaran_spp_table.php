<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran_spp', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tagihan_id')
                ->constrained('tagihan_spp')
                ->cascadeOnDelete();

            $table->foreignId('staff_id')
                ->constrained('pengguna')
                ->cascadeOnDelete();

            $table->date('tanggal_bayar')->index();
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('metode')->nullable()->index();   // cash, transfer, dll
            $table->string('bukti_url')->nullable();
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_spp');
    }
};
