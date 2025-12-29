<?php

namespace Tests\Feature\Api\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @var string */
    protected string $userTable;

    protected function setUp(): void
    {
        parent::setUp();

        // Supaya tidak hardcode 'users'
        $this->userTable = (new User)->getTable();
    }

    protected function createAdmin(): User
    {
        return User::factory()->create([
            'name'        => 'Super Admin',
            'email'       => 'admin@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'admin',
            'status_akun' => 'aktif',
        ]);
    }

    protected function createStaffKeuangan(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'name'        => 'Staff Keuangan',
            'email'       => 'staff.keuangan@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'staff',
            'staff_type'  => 'keuangan',
            'status_akun' => 'aktif',
        ], $overrides));
    }

    protected function createStaffAkademik(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'name'        => 'Staff Akademik',
            'email'       => 'staff.akademik@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'staff',
            'staff_type'  => 'akademik',
            'status_akun' => 'aktif',
        ], $overrides));
    }

    protected function createGuru(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'name'        => 'Guru Matematika',
            'email'       => 'guru@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'guru',
            'status_akun' => 'aktif',
        ], $overrides));
    }

    protected function createOrangTua(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'name'        => 'Orang Tua Siswa',
            'email'       => 'ortu@example.com',
            'password'    => Hash::make('password123'),
            'role'        => 'orang_tua',
            'status_akun' => 'aktif',
        ], $overrides));
    }

    /** @test */
    public function admin_can_list_users(): void
    {
        $admin = $this->createAdmin();
        $this->createStaffKeuangan();
        $this->createGuru();

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users');

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    [
                        'id',
                        'name',
                        'email',
                        'role',
                        'status_akun',
                        'staff_type',
                        'no_hp',       // JSON tetap no_hp
                        'created_at',
                        'updated_at',
                    ],
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);
    }

    /** @test */
    public function non_admin_cannot_access_admin_user_routes(): void
    {
        $staff = $this->createStaffKeuangan();

        $response = $this
            ->actingAs($staff, 'sanctum')
            ->getJson('/api/v1/admin/users');

        $response->assertStatus(403);
    }

    /** @test */
    public function admin_can_filter_users_by_role(): void
    {
        $admin = $this->createAdmin();
        $this->createStaffKeuangan();
        $this->createGuru();
        $this->createOrangTua();

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users?role=guru');

        $response
            ->assertStatus(200)
            ->assertJsonMissing(['email' => 'staff.keuangan@example.com'])
            ->assertJsonMissing(['email' => 'ortu@example.com'])
            ->assertJsonFragment(['role' => 'guru']);
    }

    /** @test */
    public function admin_can_filter_staff_by_staff_type(): void
    {
        $admin = $this->createAdmin();
        $this->createStaffKeuangan();
        $this->createStaffAkademik();

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users?role=staff&staff_type=keuangan');

        $response
            ->assertStatus(200)
            ->assertJsonFragment(['staff_type' => 'keuangan'])
            ->assertJsonMissing(['staff_type' => 'akademik']);
    }

    /** @test */
    public function admin_can_filter_users_by_status_akun(): void
    {
        $admin = $this->createAdmin();
        $this->createGuru();
        $this->createOrangTua(['status_akun' => 'nonaktif']);

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users?status_akun=nonaktif');

        $response
            ->assertStatus(200)
            ->assertJsonFragment(['status_akun' => 'nonaktif'])
            ->assertJsonMissing(['status_akun' => 'aktif']);
    }

    /** @test */
    public function admin_can_search_users_by_name_or_email(): void
    {
        $admin = $this->createAdmin();
        $this->createGuru(['name' => 'Budi Santoso', 'email' => 'budi@example.com']);
        $this->createOrangTua(['name' => 'Siti Aminah', 'email' => 'siti@example.com']);

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users?search=budi');

        $response
            ->assertStatus(200)
            ->assertJsonFragment(['email' => 'budi@example.com'])
            ->assertJsonMissing(['email' => 'siti@example.com']);
    }

    /** @test */
    public function admin_can_create_staff_keuangan_user(): void
    {
        $admin = $this->createAdmin();

        $payload = [
            'name'        => 'Staff Keuangan Baru',
            'email'       => 'staff.new.keu@example.com',
            'password'    => 'password123',
            'role'        => 'staff',
            'staff_type'  => 'keuangan',
            'status_akun' => 'aktif',
            'no_hp'       => '081234567890',
        ];

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/users', $payload);

        $response
            ->assertStatus(201)
            ->assertJsonPath('data.email', 'staff.new.keu@example.com')
            ->assertJsonPath('data.role', 'staff')
            ->assertJsonPath('data.staff_type', 'keuangan');

        // DB pakai kolom `phone`
        $this->assertDatabaseHas($this->userTable, [
            'email'      => 'staff.new.keu@example.com',
            'staff_type' => 'keuangan',
            'role'       => 'staff',
            'phone'      => '081234567890',
        ]);
    }

    /** @test */
    public function admin_can_create_guru_user(): void
    {
        $admin = $this->createAdmin();

        $payload = [
            'name'        => 'Guru Baru',
            'email'       => 'guru.baru@example.com',
            'password'    => 'password123',
            'role'        => 'guru',
            'status_akun' => 'aktif',
        ];

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/users', $payload);

        $response
            ->assertStatus(201)
            ->assertJsonPath('data.email', 'guru.baru@example.com')
            ->assertJsonPath('data.role', 'guru')
            ->assertJsonPath('data.status_akun', 'aktif');
    }

    /** @test */
    public function admin_can_create_orang_tua_user(): void
    {
        $admin = $this->createAdmin();

        $payload = [
            'name'        => 'Ortu Baru',
            'email'       => 'ortu.baru@example.com',
            'password'    => 'password123',
            'role'        => 'orang_tua',
            'status_akun' => 'aktif',
            'no_hp'       => '0899999999',
        ];

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/users', $payload);

        $response
            ->assertStatus(201)
            ->assertJsonPath('data.role', 'orang_tua')
            ->assertJsonPath('data.no_hp', '0899999999');
    }

    /** @test */
    public function admin_cannot_create_user_with_duplicate_email(): void
    {
        $admin = $this->createAdmin();
        $this->createGuru(['email' => 'duplicate@example.com']);

        $payload = [
            'name'        => 'User Duplikat',
            'email'       => 'duplicate@example.com',
            'password'    => 'password123',
            'role'        => 'guru',
            'status_akun' => 'aktif',
        ];

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/users', $payload);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function admin_cannot_create_user_with_invalid_role(): void
    {
        $admin = $this->createAdmin();

        $payload = [
            'name'        => 'User Invalid Role',
            'email'       => 'invalid.role@example.com',
            'password'    => 'password123',
            'role'        => 'siswa', // tidak ada di in:admin,staff,guru,orang_tua
        ];

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/users', $payload);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['role']);
    }

    /** @test */
    public function admin_cannot_create_user_with_short_password(): void
    {
        $admin = $this->createAdmin();

        $payload = [
            'name'        => 'User Short Pass',
            'email'       => 'short.pass@example.com',
            'password'    => '123', // terlalu pendek
            'role'        => 'guru',
        ];

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/admin/users', $payload);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }

    /** @test */
    public function admin_can_update_user_basic_profile(): void
    {
        $admin = $this->createAdmin();
        $guru  = $this->createGuru();

        $payload = [
            'name'        => 'Guru Update',
            'email'       => 'guru.update@example.com',
            'no_hp'       => '0811111111',
            'status_akun' => 'nonaktif',
        ];

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->patchJson("/api/v1/admin/users/{$guru->id}", $payload);

        $response
            ->assertStatus(200)
            ->assertJsonPath('data.name', 'Guru Update')
            ->assertJsonPath('data.email', 'guru.update@example.com')
            ->assertJsonPath('data.status_akun', 'nonaktif')
            ->assertJsonPath('data.no_hp', '0811111111');

        $this->assertDatabaseHas($this->userTable, [
            'id'          => $guru->id,
            'name'        => 'Guru Update',
            'email'       => 'guru.update@example.com',
            'status_akun' => 'nonaktif',
            'phone'       => '0811111111',   // 👈 kolom DB
        ]);
    }

    /** @test */
    public function admin_can_update_user_password(): void
    {
        $admin = $this->createAdmin();
        $guru  = $this->createGuru([
            'email'    => 'guru.pwd@example.com',
            'password' => Hash::make('oldpassword'),
        ]);

        $payload = [
            'password' => 'newpassword123',
        ];

        $this
            ->actingAs($admin, 'sanctum')
            ->patchJson("/api/v1/admin/users/{$guru->id}", $payload)
            ->assertStatus(200);

        $this->assertTrue(
            Hash::check('newpassword123', $guru->fresh()->password)
        );
    }

    /** @test */
    public function admin_cannot_update_user_to_duplicate_email(): void
    {
        $admin = $this->createAdmin();
        $guru1 = $this->createGuru(['email' => 'guru1@example.com']);
        $guru2 = $this->createGuru(['email' => 'guru2@example.com']);

        $payload = [
            'email' => 'guru1@example.com',
        ];

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->patchJson("/api/v1/admin/users/{$guru2->id}", $payload);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function admin_can_toggle_user_status_to_nonaktif_and_back_to_aktif(): void
    {
        $admin = $this->createAdmin();
        $guru  = $this->createGuru(['status_akun' => 'aktif']);

        // toggle pertama: aktif -> nonaktif
        $this
            ->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/users/{$guru->id}/toggle-status")
            ->assertStatus(200)
            ->assertJsonPath('data.status_akun', 'nonaktif');

        // ⬇⬇⬇ UBAH DI SINI
        $this->assertEquals('nonaktif', $guru->fresh()->status_akun->value);

        // toggle kedua: nonaktif -> aktif
        $this
            ->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/users/{$guru->id}/toggle-status")
            ->assertStatus(200)
            ->assertJsonPath('data.status_akun', 'aktif');

        // ⬇⬇⬇ DAN DI SINI
        $this->assertEquals('aktif', $guru->fresh()->status_akun->value);
    }


    /** @test */
    public function admin_can_reset_user_password_and_user_can_login_with_default_password(): void
    {
        $admin = $this->createAdmin();
        $guru  = $this->createGuru([
            'email'    => 'guru.reset@example.com',
            'password' => Hash::make('oldpassword'),
        ]);

        // reset password via admin endpoint
        $this
            ->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/admin/users/{$guru->id}/reset-password")
            ->assertStatus(200);

        // coba login dengan password default "password123"
        $loginResponse = $this->postJson('/api/v1/login', [
            'email'       => 'guru.reset@example.com',
            'password'    => 'password123',
            'device_name' => 'test-device',
        ]);

        $loginResponse
            ->assertStatus(200)
            ->assertJsonStructure(['token', 'user']);
    }

    /** @test */
    public function admin_user_list_uses_pagination(): void
    {
        $admin = $this->createAdmin();

        // buat banyak user
        User::factory()->count(30)->create([
            'role'        => 'guru',
            'status_akun' => 'aktif',
        ]);

        $response = $this
            ->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/admin/users');

        $response
            ->assertStatus(200)
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.per_page', 20);
    }
}