<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
    ];

    public function penugasanMengajar()
    {
        return $this->hasMany(PenugasanMengajar::class, 'mapel_id');
    }

    public function sesiAbsensi()
    {
        return $this->hasMany(SesiAbsensi::class, 'mapel_id');
    }
}
