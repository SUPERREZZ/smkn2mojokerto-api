<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PembayaranSpp extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_spp';

    protected $fillable = [
        'tagihan_id',
        'staff_id',
        'tanggal_bayar',
        'jumlah_bayar',
        'metode',
        'bukti_url',
        'catatan',
    ];

    public function tagihan()
    {
        return $this->belongsTo(TagihanSpp::class, 'tagihan_id', 'id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
