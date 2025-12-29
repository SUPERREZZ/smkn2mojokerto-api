<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DetailAbsensi extends Model
{
    use HasFactory;

    protected $table = 'detail_absensi';

    protected $fillable = [
        'sesi_absensi_id',
        'siswa_id',
        'status',
        'keterangan',
    ];

    public function sesi()
    {
        return $this->belongsTo(SesiAbsensi::class, 'sesi_absensi_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
