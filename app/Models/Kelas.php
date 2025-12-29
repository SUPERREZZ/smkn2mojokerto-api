<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'jurusan',
        'wali_kelas_id',
    ];

    public function waliKelas()
    {
        return $this->belongsTo(User::class, 'wali_kelas_id');
    }

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }

    public function penugasanMengajar()
    {
        return $this->hasMany(PenugasanMengajar::class, 'kelas_id');
    }

    public function sesiAbsensi()
    {
        return $this->hasMany(SesiAbsensi::class, 'kelas_id');
    }

    public function tarifSpp()
    {
        return $this->hasMany(TarifSpp::class, 'kelas_id');
    }

    public function tagihanSpp()
    {
        return $this->hasMany(TagihanSpp::class, 'kelas_id');
    }
}