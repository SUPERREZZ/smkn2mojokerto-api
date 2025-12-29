<?php

namespace Database\Factories;

use App\Models\JadwalPelajaran;
use App\Models\SesiAbsensi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SesiAbsensi>
 */
class SesiAbsensiFactory extends Factory
{
    protected $model = SesiAbsensi::class;

    public function definition(): array
    {
        // Ambil satu jadwal random beserta relasinya
        $jadwal = JadwalPelajaran::with('penugasanMengajar')
            ->inRandomOrder()
            ->first();

        $kelasId = null;
        $mapelId = null;
        $guruId  = null;

        if ($jadwal && $jadwal->penugasanMengajar) {
            $kelasId = $jadwal->penugasanMengajar->kelas_id;
            $mapelId = $jadwal->penugasanMengajar->mapel_id;
            $guruId  = $jadwal->penugasanMengajar->guru_id;
        }

        $tanggal = fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d');

        return [
            'jadwal_id' => $jadwal?->id,
            'kelas_id'  => $kelasId,
            'mapel_id'  => $mapelId,
            'guru_id'   => $guruId,
            'tanggal'   => $tanggal,
            'materi'    => 'Materi pertemuan: '.fake()->sentence(3),
            'catatan'   => fake()->boolean(20) ? fake()->sentence() : null,
        ];
    }

    /**
     * State untuk tanggal tertentu (kalau mau diatur di seeder)
     */
    public function onDate(Carbon|string $date): static
    {
        $dateString = $date instanceof Carbon ? $date->toDateString() : $date;

        return $this->state(fn () => [
            'tanggal' => $dateString,
        ]);
    }
}