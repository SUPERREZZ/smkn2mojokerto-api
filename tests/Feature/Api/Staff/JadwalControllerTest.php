<?php

namespace Tests\Feature\Api\Staff;

use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PenugasanMengajar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class JadwalControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function makeStaffAkademik(): User
    {
        return User::factory()->create([
            'name'        => 'Staff Akademik',
            'email'       => 'staff.akademik@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'staff',
            'staff_type'  => 'akademik',
            'status_akun' => 'aktif',
        ]);
    }

    protected function makeGuru(): User
    {
        return User::factory()->create([
            'name'        => 'Guru Matematika',
            'email'       => 'guru.mtk@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'guru',
            'status_akun' => 'aktif',
        ]);
    }

    /**
     * Bikin data dasar: kelas, mapel, guru, penugasan_mengajar
     */
    protected function makeBasicData()
    {
        $kelas = Kelas::factory()->create([
            'nama_kelas' => 'X RPL 1',
        ]);

        $mapel = MataPelajaran::factory()->create([
            'nama_mapel' => 'Matematika',
        ]);

        $guru = $this->makeGuru();

        $penugasan = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas->id,
            'mapel_id' => $mapel->id,
        ]);

        return [$kelas, $mapel, $guru, $penugasan];
    }

    public function test_staff_akademik_can_see_jadwal_list(): void
    {
        $staff = $this->makeStaffAkademik();
        [$kelas, $mapel, $guru, $penugasan] = $this->makeBasicData();

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan->id,
            'hari'                  => 'senin',
            'jam_ke'                => 1,
            'jam_mulai'             => '07:00',
            'jam_selesai'           => '08:30',
        ]);

        $response = $this
            ->actingAs($staff, 'sanctum')
            ->getJson('/api/v1/staff/akademik/jadwal');

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    [
                        'id',
                        'hari',
                        'jam_ke',
                        'jam_mulai',
                        'jam_selesai',
                        'kelas',
                        'guru',
                        'mata_pelajaran',
                    ],
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);
    }

    public function test_staff_keuangan_is_forbidden(): void
    {
        $staffKeu = User::factory()->create([
            'name'        => 'Staff Keuangan',
            'email'       => 'staff.keu@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'staff',
            'staff_type'  => 'keuangan',
            'status_akun' => 'aktif',
        ]);

        $response = $this
            ->actingAs($staffKeu, 'sanctum')
            ->getJson('/api/v1/staff/akademik/jadwal');

        $response->assertStatus(403);
    }

    public function test_staff_akademik_can_create_jadwal(): void
    {
        $staff = $this->makeStaffAkademik();
        [$kelas, $mapel, $guru, $penugasan] = $this->makeBasicData();

        // payload HARUS berisi penugasan_mengajar_id dan jam_ke
        $payload = [
            'penugasan_mengajar_id' => $penugasan->id,
            'hari'                  => 'selasa',
            'jam_ke'                => 2,
            'jam_mulai'             => '09:00',
            'jam_selesai'           => '10:30',
        ];

        $response = $this
            ->actingAs($staff, 'sanctum')
            ->postJson('/api/v1/staff/akademik/jadwal', $payload);

        $response
            ->assertStatus(201)
            ->assertJsonPath('data.hari', 'selasa')
            ->assertJsonPath('data.kelas.id', $kelas->id)
            ->assertJsonPath('data.mata_pelajaran.id', $mapel->id)
            ->assertJsonPath('data.guru.id', $guru->id);
    }
}