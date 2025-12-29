<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'nis',
        'nama',
        'kelas_id',
        'wali_id',
        'aktif',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function wali()
    {
        return $this->belongsTo(User::class, 'wali_id');
    }

    public function detailAbsensi()
    {
        return $this->hasMany(DetailAbsensi::class, 'siswa_id');
    }

    public function tagihanSpp()
    {
        return $this->hasMany(TagihanSpp::class, 'siswa_id');
    }
}
