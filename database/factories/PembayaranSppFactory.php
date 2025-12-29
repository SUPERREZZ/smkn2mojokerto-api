<?php

namespace Database\Factories;

use App\Models\PembayaranSpp;
use App\Models\TagihanSpp;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PembayaranSpp>
 */
class PembayaranSppFactory extends Factory
{
    protected $model = PembayaranSpp::class;

    public function definition(): array
    {
        $tagihan = TagihanSpp::inRandomOrder()->first();
        $staff   = User::where('role', 'staff')
            ->where('staff_type', 'keuangan')
            ->inRandomOrder()
            ->first();

        if (! $tagihan || ! $staff) {
            return []; // biar nggak nge-crash, nanti di seeder bisa di-handle
        }

        $nominal = $tagihan->nominal;
        $pembayaran = fake()->randomElement([
            $nominal,            // lunas
            $nominal * 0.5,      // sebagian
            $nominal * 0.75,
        ]);

        return [
            'tagihan_id'    => $tagihan->id,
            'staff_id'      => $staff->id,
            'tanggal_bayar' => Carbon::now()->subDays(rand(0, 30))->toDateString(),
            'jumlah_bayar'  => $pembayaran,
            'metode'        => fake()->randomElement(['cash', 'transfer']),
            'bukti_url'     => null,
            'catatan'       => fake()->boolean(20) ? fake()->sentence() : null,
        ];
    }
}