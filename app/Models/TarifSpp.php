<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TarifSpp extends Model
{
    use HasFactory;

    protected $table = 'tarif_spp';

    protected $fillable = [
        'tahun_ajaran',
        'tingkat',
        'kelas_id',
        'nominal',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function tagihan()
    {
        return $this->hasMany(TagihanSpp::class, 'tarif_spp_id');
    }
}
