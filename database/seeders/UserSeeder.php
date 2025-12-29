<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'         => 'Admin eSchool',
            'email'        => 'admin@eschool.test',
            'password'     => 'password', // auto di-hash dari cast
            'role'         => 'admin',
            'staff_type'   => null,
            'status_akun'  => 'aktif',
            'phone'        => '081234567890',
            'avatar'       => null,
        ]);

        // Staff keuangan
        User::create([
            'name'         => 'Staff Keuangan',
            'email'        => 'staff.keuangan@eschool.test',
            'password'     => 'password',
            'role'         => 'staff',
            'staff_type'   => 'keuangan',
            'status_akun'  => 'aktif',
            'phone'        => '081234567891',
            'avatar'       => null,
        ]);

        // Staff akademik
        User::create([
            'name'         => 'Staff Akademik',
            'email'        => 'staff.akademik@eschool.test',
            'password'     => 'password',
            'role'         => 'staff',
            'staff_type'   => 'akademik',
            'status_akun'  => 'aktif',
            'phone'        => '081234567892',
            'avatar'       => null,
        ]);

        // Guru 1 (wali kelas)
        User::create([
            'name'         => 'Guru Wali Kelas',
            'email'        => 'guru.wali@eschool.test',
            'password'     => 'password',
            'role'         => 'guru',
            'staff_type'   => null,
            'status_akun'  => 'aktif',
            'phone'        => '081234567893',
            'avatar'       => null,
        ]);

        // Guru 2 (bukan wali kelas)
        User::create([
            'name'         => 'Guru Mapel',
            'email'        => 'guru.mapel@eschool.test',
            'password'     => 'password',
            'role'         => 'guru',
            'staff_type'   => null,
            'status_akun'  => 'aktif',
            'phone'        => '081234567894',
            'avatar'       => null,
        ]);

        // Orang tua
        User::create([
            'name'         => 'Orang Tua Siswa',
            'email'        => 'ortu@eschool.test',
            'password'     => 'password',
            'role'         => 'orang_tua',
            'staff_type'   => null,
            'status_akun'  => 'aktif',
            'phone'        => '081234567895',
            'avatar'       => null,
        ]);
    }
}