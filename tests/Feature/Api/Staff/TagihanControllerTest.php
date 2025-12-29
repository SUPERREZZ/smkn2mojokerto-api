<?php

namespace Tests\Feature\Api\Staff;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TagihanControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function makeStaffKeuangan(): User
    {
        return User::factory()->create([
            'name'        => 'Staff Keuangan',
            'email'       => 'staff@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'staff',
            'staff_type' => 'keuangan',
            'status_akun' => 'aktif',
        ]);
    }

    protected function makeBasicData()
    {
        // 1. Buat wali (orang tua)
        $wali = User::factory()->create([
            'name'        => 'Orang Tua Budi',   // atau 'nama'
            'email'       => 'ortu.budi@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'orang_tua',
            'status_akun' => 'aktif',
        ]);

        // 2. Buat kelas
        $kelas = Kelas::factory()->create([
            'nama_kelas' => 'X RPL 1',
        ]);

        // 3. Buat siswa dengan wali_id wajib diisi
        $siswa = Siswa::factory()->create([
            'nama'     => 'Budi',
            'nis'      => '12345',
            'kelas_id' => $kelas->id,
            'wali_id'  => $wali->id,   // <- ini yang tadinya kosong/null
            'aktif'    => true,        // kalau kolom ini ada & NOT NULL
        ]);

        // 4. Buat satu tagihan SPP untuk siswa tsb
        TagihanSpp::factory()->create([
            'siswa_id' => $siswa->id,
            'kelas_id' => $kelas->id,
            'bulan'    => 7,
            'tahun'    => 2024,
            'nominal'  => 250000,
            'status'   => 'belum_bayar',
        ]);

        return [$kelas, $siswa];
    }


    public function test_staff_keuangan_can_see_tagihan_list(): void
    {
        $staff = $this->makeStaffKeuangan();
        $this->makeBasicData();

        $response = $this
            ->actingAs($staff, 'sanctum')
            ->getJson('/api/v1/staff/tagihan');

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    ['id', 'bulan', 'tahun', 'nominal', 'status', 'siswa', 'kelas'],
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);
    }

    public function test_staff_non_keuangan_is_forbidden(): void
    {
        $staff = User::factory()->create([
            'name'        => 'Staff Akademik',
            'email'       => 'staff.akademik@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'staff',
            'staff_type' => 'akademik',
            'status_akun' => 'aktif',
        ]);

        $response = $this
            ->actingAs($staff, 'sanctum')
            ->getJson('/api/v1/staff/tagihan');

        $response->assertStatus(403);
    }

    public function test_staff_keuangan_can_pay_bill(): void
    {
        $staff = $this->makeStaffKeuangan();
        [$kelas,$siswa] = $this->makeBasicData();

        $tagihan = TagihanSpp::first();

        $response = $this
            ->actingAs($staff, 'sanctum')
            ->postJson("/api/v1/staff/tagihan/{$tagihan->id}/bayar", [
                'jumlah_bayar'  => 250000,
                'metode'        => 'cash',
                'tanggal_bayar' => '2024-07-10',
                'catatan'       => 'Lunas Juli',
            ]);

        $response
            ->assertStatus(200)
            ->assertJsonPath('tagihan.status', 'lunas')
            ->assertJsonPath('pembayaran.jumlah_bayar', 250000);
    }
}