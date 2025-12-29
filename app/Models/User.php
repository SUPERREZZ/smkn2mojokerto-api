<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Support\Str;
use App\Enums\AccountStatus;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    protected $table = 'pengguna'; // <--- penting

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'staff_type',
        'status_akun',
        'phone',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return  [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            // enum casts:
            'role'        => Role::class,
            'status_akun' => AccountStatus::class,
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    // helper opsional
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    public function isStaffKeuangan(): bool
    {
        return $this->role === 'staff' && $this->staff_type === 'keuangan';
    }

    public function isOrangTua(): bool
    {
        return $this->role === 'orang_tua';
    }

    public function kelasYangDiwali()
    {
        return $this->hasMany(Kelas::class, 'wali_kelas_id');
    }

    public function siswaYangDiwalikan()
    {
        return $this->hasMany(Siswa::class, 'wali_id');
    }

    public function penugasanMengajar()
    {
        return $this->hasMany(PenugasanMengajar::class, 'guru_id');
    }

    public function sesiAbsensiDiampu()
    {
        return $this->hasMany(SesiAbsensi::class, 'guru_id');
    }

    public function pembayaranDiproses()
    {
        return $this->hasMany(PembayaranSpp::class, 'staff_id');
    }
}