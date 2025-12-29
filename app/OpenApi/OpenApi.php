<?php

namespace App\OpenApi;

/**
 * @OA\Info(
 *     title="eSchool SMKN 2 Mojokerto API",
 *     version="1.0.0",
 *     description="API untuk sistem absensi dan pembayaran SPP di SMKN 2 Mojokerto dengan role Admin, Staff Keuangan, Staff Akademik, Guru, dan Orang Tua."
 * )
 *
 * @OA\Server(
 *     url="/api/v1",
 *     description="Server utama API v1"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="Token",
 *     description="Gunakan token Sanctum yang didapat dari endpoint login."
 * )
 *
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     description="Representasi user dari UserResource",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Admin eSchool"),
 *     @OA\Property(property="email", type="string", format="email", example="admin@eschool.test"),
 *     @OA\Property(property="role", type="string", example="admin"),
 *     @OA\Property(property="status_akun", type="string", example="aktif"),
 *     @OA\Property(property="staff_type", type="string", nullable=true, example="keuangan"),
 *     @OA\Property(property="no_hp", type="string", nullable=true, example="081234567890"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-12-01T10:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2025-12-01T10:00:00Z")
 * )
 *
 * @OA\Schema(
 *     schema="SiswaSimple",
 *     type="object",
 *     description="Ringkasan data siswa yang muncul di tagihan",
 *     @OA\Property(property="id", type="integer", example=10),
 *     @OA\Property(property="nama", type="string", example="Budi Santoso"),
 *     @OA\Property(property="nis", type="string", example="22001234")
 * )
 *
 * @OA\Schema(
 *     schema="KelasSimple",
 *     type="object",
 *     description="Ringkasan data kelas yang muncul di tagihan",
 *     @OA\Property(property="id", type="integer", example=3),
 *     @OA\Property(property="nama", type="string", example="X RPL 1"),
 *     @OA\Property(property="tingkat", type="string", example="X")
 * )
 *
 * @OA\Schema(
 *     schema="JadwalPelajaran",
 *     type="object",
 *     description="Representasi jadwal pelajaran sesuai JadwalPelajaranResource",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="hari", type="string", example="senin"),
 *     @OA\Property(property="jam_mulai", type="string", example="07:00"),
 *     @OA\Property(property="jam_selesai", type="string", example="08:40"),
 *     @OA\Property(
 *         property="kelas",
 *         type="object",
 *         @OA\Property(property="id", type="integer", example=3),
 *         @OA\Property(property="nama", type="string", example="X RPL 1"),
 *         @OA\Property(property="tingkat", type="string", example="X")
 *     ),
 *     @OA\Property(
 *         property="guru",
 *         type="object",
 *         @OA\Property(property="id", type="integer", example=7),
 *         @OA\Property(property="nama", type="string", example="Siti Aminah, S.Kom"),
 *         @OA\Property(property="email", type="string", example="siti.guru@eschool.test")
 *     ),
 *     @OA\Property(
 *         property="mata_pelajaran",
 *         type="object",
 *         @OA\Property(property="id", type="integer", example=4),
 *         @OA\Property(property="nama", type="string", example="Pemrograman Web"),
 *         @OA\Property(property="kode", type="string", example="RPL-PW")
 *     )
 * )
 *
 * @OA\Schema(
 *     schema="TagihanSpp",
 *     type="object",
 *     description="Representasi Tagihan SPP sesuai TagihanSppResource",
 *     @OA\Property(property="id", type="integer", example=5),
 *     @OA\Property(property="bulan", type="integer", example=7),
 *     @OA\Property(property="tahun", type="integer", example=2025),
 *     @OA\Property(property="nominal", type="integer", example=150000),
 *     @OA\Property(property="status", type="string", example="belum_bayar"),
 *     @OA\Property(
 *         property="siswa",
 *         ref="#/components/schemas/SiswaSimple"
 *     ),
 *     @OA\Property(
 *         property="kelas",
 *         ref="#/components/schemas/KelasSimple"
 *     )
 * )
 *
 * @OA\Schema(
 *     schema="PembayaranSpp",
 *     type="object",
 *     description="Representasi Pembayaran SPP sesuai PembayaranSppResource",
 *     @OA\Property(property="id", type="integer", example=12),
 *     @OA\Property(property="tagihan_id", type="integer", example=5),
 *     @OA\Property(property="staff_id", type="integer", example=2),
 *     @OA\Property(property="tanggal_bayar", type="string", format="date", example="2025-07-15"),
 *     @OA\Property(property="jumlah_bayar", type="integer", example=150000),
 *     @OA\Property(property="metode", type="string", example="cash"),
 *     @OA\Property(property="bukti_url", type="string", nullable=true, example="https://storage.example.com/bukti/xxx.png"),
 *     @OA\Property(property="catatan", type="string", nullable=true, example="Lunas bulan Juli"),
 *     @OA\Property(
 *         property="staff",
 *         type="object",
 *         @OA\Property(property="id", type="integer", example=2),
 *         @OA\Property(property="name", type="string", example="Staff Keuangan 1")
 *     )
 * )
 *
 * @OA\Schema(
 *     schema="PaginatedMeta",
 *     type="object",
 *     description="Metadata paginasi",
 *     @OA\Property(property="current_page", type="integer", example=1),
 *     @OA\Property(property="last_page", type="integer", example=8),
 *     @OA\Property(property="per_page", type="integer", example=15),
 *     @OA\Property(property="total", type="integer", example=120)
 * )
 *
 * @OA\Schema(
 *     schema="RingkasanTagihanSpp",
 *     type="object",
 *     description="Ringkasan statistik tagihan SPP",
 *     @OA\Property(property="total_tagihan", type="integer", example=120),
 *     @OA\Property(property="total_nominal", type="integer", example=18000000),
 *     @OA\Property(property="belum_bayar", type="integer", example=40),
 *     @OA\Property(property="sebagian", type="integer", example=20),
 *     @OA\Property(property="lunas", type="integer", example=60)
 * )
 */
class OpenApi
{
    // hanya untuk anotasi
}
