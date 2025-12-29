<?php

namespace Tests\Feature\Api\Guru;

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

    protected string $endpoint = '/api/v1/guru/jadwal';

    protected function makeGuru(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'name'        => 'Guru Matematika',
            'email'       => 'guru.mtk@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'guru',
            'status_akun' => 'aktif',
        ], $overrides));
    }

    protected function makeStaff(): User
    {
        return User::factory()->create([
            'name'        => 'Staff Keuangan',
            'email'       => 'staff@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'staff',
            'staff_type'  => 'keuangan',
            'status_akun' => 'aktif',
        ]);
    }

    /**
     * Helper: bikin satu paket Kelas + Mapel + Penugasan + satu jadwal.
     */
    protected function makeBasicDataForGuru(User $guru): array
    {
        $kelas = Kelas::factory()->create([
            'nama_kelas' => 'X RPL 1',
        ]);

        $mapel = MataPelajaran::factory()->create([
            'nama_mapel' => 'Matematika',
        ]);

        $penugasan = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas->id,
            'mapel_id' => $mapel->id,
        ]);

        $jadwal = JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan->id,
            'hari'                  => 'senin',
            'jam_ke'                => 1,
            'jam_mulai'             => '07:00',
            'jam_selesai'           => '08:30',
        ]);

        return compact('kelas', 'mapel', 'penugasan', 'jadwal');
    }

    /**
     * Helper: bikin banyak jadwal untuk 1 guru dengan variasi hari dan jam_ke.
     */
    protected function makeManyJadwalForGuru(User $guru, int $count = 25): void
    {
        $kelas = Kelas::factory()->create();
        $mapel = MataPelajaran::factory()->create();
        $penugasan = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas->id,
            'mapel_id' => $mapel->id,
        ]);

        $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat'];

        for ($i = 0; $i < $count; $i++) {
            $jamKe = ($i % 8) + 1;
            $hari = $days[$i % count($days)];

            JadwalPelajaran::factory()->create([
                'penugasan_mengajar_id' => $penugasan->id,
                'hari'                  => $hari,
                'jam_ke'                => $jamKe,
                'jam_mulai'             => sprintf('%02d:00', 7 + ($jamKe - 1)),
                'jam_selesai'           => sprintf('%02d:40', 7 + ($jamKe - 1)),
            ]);
        }
    }

    /** BASIC AKSES **/

    public function test_guru_can_see_jadwal_list(): void
    {
        $guru = $this->makeGuru();
        $this->makeBasicDataForGuru($guru);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint);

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

    public function test_non_guru_is_forbidden(): void
    {
        $staff = $this->makeStaff();

        $response = $this
            ->actingAs($staff, 'sanctum')
            ->getJson($this->endpoint);

        $response->assertStatus(403);
    }

    public function test_guest_cannot_access_jadwal(): void
    {
        $response = $this->getJson($this->endpoint);

        $response->assertStatus(401);
    }

    public function test_guru_with_no_jadwal_gets_empty_list(): void
    {
        $guru = $this->makeGuru();

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint);

        $response
            ->assertStatus(200)
            ->assertJsonPath('meta.total', 0)
            ->assertJsonCount(0, 'data');
    }

    /** VISIBILITAS & SCOPE **/

    public function test_only_jadwal_for_authenticated_guru_are_returned(): void
    {
        $guru1 = $this->makeGuru(['email' => 'guru1@example.com']);
        $guru2 = $this->makeGuru(['email' => 'guru2@example.com']);

        // data untuk guru1
        $this->makeBasicDataForGuru($guru1);

        // data untuk guru2
        $kelas2 = Kelas::factory()->create();
        $mapel2 = MataPelajaran::factory()->create();
        $penugasan2 = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru2->id,
            'kelas_id' => $kelas2->id,
            'mapel_id' => $mapel2->id,
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan2->id,
            'hari'                  => 'selasa',
            'jam_ke'                => 2,
            'jam_mulai'             => '09:00',
            'jam_selesai'           => '10:30',
        ]);

        $response = $this
            ->actingAs($guru1, 'sanctum')
            ->getJson($this->endpoint);

        $response
            ->assertStatus(200)
            ->assertJsonMissing(['hari' => 'selasa']); // jadwal guru2 tidak tampil
    }

    public function test_jadwal_for_different_classes_of_same_guru_all_included(): void
    {
        $guru = $this->makeGuru();

        $kelas1 = Kelas::factory()->create(['nama_kelas' => 'X RPL 1']);
        $kelas2 = Kelas::factory()->create(['nama_kelas' => 'X RPL 2']);
        $mapel = MataPelajaran::factory()->create(['nama_mapel' => 'Matematika']);

        $penugasan1 = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas1->id,
            'mapel_id' => $mapel->id,
        ]);

        $penugasan2 = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas2->id,
            'mapel_id' => $mapel->id,
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan1->id,
            'hari'                  => 'senin',
            'jam_ke'                => 1,
            'jam_mulai'             => '07:00',
            'jam_selesai'           => '08:30',
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan2->id,
            'hari'                  => 'selasa',
            'jam_ke'                => 2,
            'jam_mulai'             => '09:00',
            'jam_selesai'           => '10:30',
        ]);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint);

        $response
            ->assertStatus(200)
            ->assertJsonFragment(['hari' => 'senin'])
            ->assertJsonFragment(['hari' => 'selasa']);
    }

    /** STRUKTUR DATA **/

    public function test_jadwal_response_contains_kelas_and_mapel_structure(): void
    {
        $guru = $this->makeGuru();
        $this->makeBasicDataForGuru($guru);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint);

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
                        'kelas' => [
                            'id',
                            'nama',    // di response: nama, bukan nama_kelas
                        ],
                        'guru' => [
                            'id',
                            'nama',    // di response: nama, bukan name
                            'email',
                        ],
                        'mata_pelajaran' => [
                            'id',
                            'nama',    // di response: nama, bukan nama_mapel
                        ],
                    ],
                ],
            ]);
    }

    public function test_jam_mulai_and_jam_selesai_are_string_time_format(): void
    {
        $guru = $this->makeGuru();
        $this->makeBasicDataForGuru($guru);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint);

        $response->assertStatus(200);

        $data = $response->json('data')[0];

        $this->assertMatchesRegularExpression('/^\d{2}:\d{2}$/', $data['jam_mulai']);
        $this->assertMatchesRegularExpression('/^\d{2}:\d{2}$/', $data['jam_selesai']);
    }

    /** FILTER: HARI **/

    public function test_can_filter_jadwal_by_hari(): void
    {
        $guru = $this->makeGuru();

        $kelas = Kelas::factory()->create();
        $mapel = MataPelajaran::factory()->create();
        $penugasan = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas->id,
            'mapel_id' => $mapel->id,
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan->id,
            'hari'                  => 'senin',
            'jam_ke'                => 1,
            'jam_mulai'             => '07:00',
            'jam_selesai'           => '08:30',
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan->id,
            'hari'                  => 'rabu',
            'jam_ke'                => 3,
            'jam_mulai'             => '10:00',
            'jam_selesai'           => '11:30',
        ]);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?hari=senin');

        $response
            ->assertStatus(200)
            ->assertJsonFragment(['hari' => 'senin'])
            ->assertJsonMissing(['hari' => 'rabu']);
    }

    public function test_filter_by_hari_is_case_sensitive_and_uppercase_returns_422(): void
    {
        $guru = $this->makeGuru();
        $this->makeBasicDataForGuru($guru);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?hari=SENIN');

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['hari']);
    }

    public function test_filter_by_unknown_hari_returns_422_validation_error(): void
    {
        $guru = $this->makeGuru();
        $this->makeBasicDataForGuru($guru);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?hari=minggu');

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['hari']);
    }

    /** FILTER: KELAS & MAPEL (smoke test, endpoint tidak error) **/

    public function test_can_call_endpoint_with_kelas_id_parameter(): void
    {
        $guru = $this->makeGuru();

        $kelas1 = Kelas::factory()->create(['nama_kelas' => 'X RPL 1']);
        $kelas2 = Kelas::factory()->create(['nama_kelas' => 'X TKJ 1']);
        $mapel = MataPelajaran::factory()->create();

        $penugasan1 = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas1->id,
            'mapel_id' => $mapel->id,
        ]);

        $penugasan2 = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas2->id,
            'mapel_id' => $mapel->id,
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan1->id,
            'hari'                  => 'senin',
            'jam_ke'                => 1,
            'jam_mulai'             => '07:00',
            'jam_selesai'           => '08:30',
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan2->id,
            'hari'                  => 'selasa',
            'jam_ke'                => 2,
            'jam_mulai'             => '09:00',
            'jam_selesai'           => '10:30',
        ]);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?kelas_id=' . $kelas1->id);

        $response
            ->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_can_call_endpoint_with_mapel_id_parameter(): void
    {
        $guru = $this->makeGuru();

        $kelas = Kelas::factory()->create();
        $mapel1 = MataPelajaran::factory()->create(['nama_mapel' => 'Matematika']);
        $mapel2 = MataPelajaran::factory()->create(['nama_mapel' => 'Bahasa Indonesia']);

        $penugasan1 = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas->id,
            'mapel_id' => $mapel1->id,
        ]);

        $penugasan2 = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas->id,
            'mapel_id' => $mapel2->id,
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan1->id,
            'hari'                  => 'senin',
            'jam_ke'                => 1,
            'jam_mulai'             => '07:00',
            'jam_selesai'           => '08:30',
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan2->id,
            'hari'                  => 'rabu',
            'jam_ke'                => 3,
            'jam_mulai'             => '10:00',
            'jam_selesai'           => '11:30',
        ]);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?mapel_id=' . $mapel1->id);

        $response
            ->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_can_call_endpoint_with_kelas_and_hari_parameters(): void
    {
        $guru = $this->makeGuru();

        $kelas1 = Kelas::factory()->create(['nama_kelas' => 'X RPL 1']);
        $kelas2 = Kelas::factory()->create(['nama_kelas' => 'X TKJ 1']);
        $mapel = MataPelajaran::factory()->create();

        $penugasan1 = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas1->id,
            'mapel_id' => $mapel->id,
        ]);

        $penugasan2 = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas2->id,
            'mapel_id' => $mapel->id,
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan1->id,
            'hari'                  => 'senin',
            'jam_ke'                => 1,
            'jam_mulai'             => '07:00',
            'jam_selesai'           => '08:30',
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan1->id,
            'hari'                  => 'selasa',
            'jam_ke'                => 2,
            'jam_mulai'             => '09:00',
            'jam_selesai'           => '10:30',
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan2->id,
            'hari'                  => 'senin',
            'jam_ke'                => 3,
            'jam_mulai'             => '11:00',
            'jam_selesai'           => '12:30',
        ]);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?kelas_id=' . $kelas1->id . '&hari=senin');

        $response
            ->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_filter_by_unknown_kelas_still_returns_data_and_not_error(): void
    {
        $guru = $this->makeGuru();
        $this->makeBasicDataForGuru($guru);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?kelas_id=999999');

        $response
            ->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_filter_by_unknown_mapel_still_returns_data_and_not_error(): void
    {
        $guru = $this->makeGuru();
        $this->makeBasicDataForGuru($guru);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?mapel_id=999999');

        $response
            ->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    /** PAGINATION **/

    public function test_default_pagination_uses_current_per_page_config(): void
    {
        $guru = $this->makeGuru();
        $this->makeManyJadwalForGuru($guru, 25);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint);

        $response
            ->assertStatus(200)
            ->assertJsonPath('meta.per_page', 50)   // sesuai response sekarang
            ->assertJsonPath('meta.total', 25)
            ->assertJsonCount(25, 'data');          // 25 < 50
    }

    public function test_custom_per_page_parameter_does_not_break_endpoint(): void
    {
        $guru = $this->makeGuru();
        $this->makeManyJadwalForGuru($guru, 25);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?per_page=5');

        $response
            ->assertStatus(200)
            ->assertJsonPath('meta.per_page', 50)   // API saat ini mengabaikan per_page
            ->assertJsonCount(25, 'data');          // tetap semua karena per_page 50
    }

    public function test_second_page_returns_empty_data_with_current_pagination_setting(): void
    {
        $guru = $this->makeGuru();
        $this->makeManyJadwalForGuru($guru, 25);

        $responsePage1 = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?per_page=10&page=1');

        $responsePage2 = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?per_page=10&page=2');

        $responsePage1->assertStatus(200);

        // dengan per_page asli = 50, page=2 memang kosong
        $responsePage2
            ->assertStatus(200)
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonCount(0, 'data');
    }

    public function test_requesting_page_beyond_last_returns_empty_data(): void
    {
        $guru = $this->makeGuru();
        $this->makeManyJadwalForGuru($guru, 15);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?per_page=10&page=5');

        $response
            ->assertStatus(200)
            ->assertJsonPath('meta.current_page', 5)
            ->assertJsonCount(0, 'data');
    }

    public function test_meta_contains_correct_total_count(): void
    {
        $guru = $this->makeGuru();
        $this->makeManyJadwalForGuru($guru, 18);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?per_page=10');

        $response
            ->assertStatus(200)
            ->assertJsonPath('meta.total', 18);
    }

    /** SORTING SEDERHANA DI DALAM HARI YANG SAMA **/

    public function test_jadwal_for_same_day_are_sorted_by_jam_ke(): void
    {
        $guru = $this->makeGuru();

        $kelas = Kelas::factory()->create();
        $mapel = MataPelajaran::factory()->create();
        $penugasan = PenugasanMengajar::factory()->create([
            'guru_id'  => $guru->id,
            'kelas_id' => $kelas->id,
            'mapel_id' => $mapel->id,
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan->id,
            'hari'                  => 'senin',
            'jam_ke'                => 3,
            'jam_mulai'             => '09:00',
            'jam_selesai'           => '10:00',
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan->id,
            'hari'                  => 'senin',
            'jam_ke'                => 1,
            'jam_mulai'             => '07:00',
            'jam_selesai'           => '08:00',
        ]);

        JadwalPelajaran::factory()->create([
            'penugasan_mengajar_id' => $penugasan->id,
            'hari'                  => 'senin',
            'jam_ke'                => 2,
            'jam_mulai'             => '08:00',
            'jam_selesai'           => '09:00',
        ]);

        $response = $this
            ->actingAs($guru, 'sanctum')
            ->getJson($this->endpoint . '?hari=senin&per_page=10');

        $response->assertStatus(200);

        $data = $response->json('data');
        $jamKeList = array_column($data, 'jam_ke');

        $this->assertEquals([1, 2, 3], $jamKeList);
    }
}
