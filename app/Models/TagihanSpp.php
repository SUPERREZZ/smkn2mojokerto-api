<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TagihanSpp extends Model
{
    use HasFactory;

    protected $table = 'tagihan_spp';

    protected $fillable = [
        'siswa_id',
        'kelas_id',
        'tarif_spp_id',
        'bulan',
        'tahun',
        'nominal',
        'jatuh_tempo',
        'status',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function tarif()
    {
        return $this->belongsTo(TarifSpp::class, 'tarif_spp_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(PembayaranSpp::class, 'tagihan_id', 'id');
    }
}
