<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JadwalPelajaran extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pelajaran';

    protected $fillable = [
        'penugasan_mengajar_id',
        'hari',
        'jam_ke',
        'jam_mulai',
        'jam_selesai',
    ];

    public function penugasanMengajar()
    {
        return $this->belongsTo(PenugasanMengajar::class, 'penugasan_mengajar_id');
    }

    public function sesiAbsensi()
    {
        return $this->hasMany(SesiAbsensi::class, 'jadwal_id');
    }
    
}