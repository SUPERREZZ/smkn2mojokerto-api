<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\PenugasanMengajar;
use App\Models\JadwalPelajaran;
use App\Models\TarifSpp;
use App\Models\TagihanSpp;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. User penting yang fixed
        $admin = User::factory()->admin()->create([
            'name'  => 'Admin eSchool',
            'email' => 'admin@eschool.test',
        ]);

        $staffKeuangan = User::factory()->staffKeuangan()->create([
            'name'  => 'Staff Keuangan',
            'email' => 'staff.keuangan@eschool.test',
        ]);

        $guruWali = User::factory()->guru()->create([
            'name'  => 'Guru Wali Kelas',
            'email' => 'guru.wali@eschool.test',
        ]);

        // 2. Extra user banyak
        User::factory()->guru()->count(10)->create();
        User::factory()->orangTua()->count(50)->create();

        // 3. Kelas
        $kelasList = Kelas::factory()->count(6)->create();

        // Set wali_kelas ke random guru
        $guruList = User::where('role', 'guru')->get();
        foreach ($kelasList as $kelas) {
            $kelas->update([
                'wali_kelas_id' => $guruList->random()->id,
            ]);
        }

        // 4. Mata pelajaran
        MataPelajaran::factory()->count(6)->create();

        // 5. Siswa banyak (tiap kelas 20 siswa)
        foreach ($kelasList as $kelas) {
            $ortuList = User::where('role', 'orang_tua')->inRandomOrder()->take(20)->get();

            Siswa::factory()
                ->count(20)
                ->state(function () use ($kelas, $ortuList) {
                    return [
                        'kelas_id' => $kelas->id,
                        'wali_id'  => $ortuList->random()->id,
                    ];
                })
                ->create();
        }

        // 6. Penugasan mengajar & jadwal
        PenugasanMengajar::factory()->count(20)->create();
        JadwalPelajaran::factory()->count(40)->create();

        // 7. Tarif SPP per tingkat
        foreach (['X', 'XI', 'XII'] as $tingkat) {
            TarifSpp::factory()->create([
                'tingkat' => $tingkat,
            ]);
        }

        // 8. Tagihan SPP banyak (misal 3 bulan terakhir)
        $siswaAll = Siswa::all();
        $tarifAll = TarifSpp::all();

        foreach ($siswaAll as $siswa) {
            for ($bulan = 7; $bulan <= 9; $bulan++) {
                $tarif = $tarifAll->firstWhere('tingkat', $siswa->kelas->tingkat);

                TagihanSpp::factory()->create([
                    'siswa_id'     => $siswa->id,
                    'kelas_id'     => $siswa->kelas_id,
                    'tarif_spp_id' => $tarif?->id,
                    'bulan'        => $bulan,
                    'tahun'        => 2024,
                    'nominal'      => $tarif?->nominal ?? 250000,
                ]);
            }
        }

        // 9. Jalankan seeder tambahan (absensi & pembayaran SPP)
        $this->call([
            AbsensiSeeder::class,
            PembayaranSppSeeder::class,
        ]);
    }
}