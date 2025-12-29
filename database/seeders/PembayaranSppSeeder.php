<?php

namespace Database\Seeders;

use App\Models\PembayaranSpp;
use App\Models\TagihanSpp;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PembayaranSppSeeder extends Seeder
{
    public function run(): void
    {
        $staffKeuangan = User::where('role', 'staff')
            ->where('staff_type', 'keuangan')
            ->first();

        if (! $staffKeuangan) {
            return;
        }

        // Ambil sebagian tagihan untuk dibuatkan pembayaran
        $tagihanList = TagihanSpp::inRandomOrder()->take(50)->get();

        foreach ($tagihanList as $index => $tagihan) {
            // Tagihan genap: lunas, ganjil: sebagian
            $isLunas = $index % 2 === 0;

            $jumlah = $isLunas
                ? $tagihan->nominal
                : $tagihan->nominal * 0.5;

            PembayaranSpp::create([
                'tagihan_id'    => $tagihan->id,
                'staff_id'      => $staffKeuangan->id,
                'tanggal_bayar' => Carbon::now()->subDays(rand(0, 30))->toDateString(),
                'jumlah_bayar'  => $jumlah,
                'metode'        => 'cash',
                'bukti_url'     => null,
                'catatan'       => $isLunas ? 'Pembayaran lunas' : 'Pembayaran sebagian',
            ]);

            $tagihan->update([
                'status' => $isLunas ? 'lunas' : 'sebagian',
            ]);
        }
    }
}