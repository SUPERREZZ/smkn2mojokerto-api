<?php

namespace Database\Factories;

use App\Models\DetailAbsensi;
use App\Models\SesiAbsensi;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DetailAbsensi>
 */
class DetailAbsensiFactory extends Factory
{
    protected $model = DetailAbsensi::class;

    public function definition(): array
    {
        $sesi = SesiAbsensi::inRandomOrder()->first();

        // Cari siswa di kelas yang sama dengan sesi, kalau ada
        $siswa = null;
        if ($sesi) {
            $siswa = Siswa::where('kelas_id', $sesi->kelas_id)
                ->inRandomOrder()
                ->first();
        }

        if (! $siswa) {
            $siswa = Siswa::inRandomOrder()->first();
        }

        $status = $this->randomStatusAbsensi();

        return [
            'sesi_absensi_id' => $sesi?->id,
            'siswa_id'        => $siswa?->id,
            'status'          => $status,
            'keterangan'      => $status === 'A'
                ? 'Tidak hadir tanpa keterangan'
                : (fake()->boolean(10) ? fake()->sentence() : null),
        ];
    }

    /**
     * State helper: pakai sesi tertentu dan siswa tertentu
     */
    public function forSesiDanSiswa(SesiAbsensi $sesi, Siswa $siswa): static
    {
        $status = $this->randomStatusAbsensi();

        return $this->state(fn () => [
            'sesi_absensi_id' => $sesi->id,
            'siswa_id'        => $siswa->id,
            'status'          => $status,
            'keterangan'      => $status === 'A'
                ? 'Tidak hadir tanpa keterangan'
                : null,
        ]);
    }

    /**
     * Random status absensi, mayoritas Hadir
     */
    protected function randomStatusAbsensi(): string
    {
        $rand = rand(1, 100);

        if ($rand <= 70) return 'H'; // Hadir
        if ($rand <= 80) return 'I'; // Izin
        if ($rand <= 85) return 'S'; // Sakit
        if ($rand <= 95) return 'A'; // Alfa
        return 'T';                  // Terlambat
    }
}