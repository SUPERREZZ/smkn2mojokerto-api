<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\TagihanSpp
 */
class TagihanSppResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'bulan'   => $this->bulan,
            'tahun'   => $this->tahun,
            'nominal' => $this->nominal,
            'status'  => $this->status,
            'total_dibayar' => $this->pembayaran->sum('jumlah_bayar'),
            'siswa'   => [
                'id'   => $this->siswa?->id,
                'nama' => $this->siswa?->nama,
                'nis'  => $this->siswa?->nis,
            ],
            'kelas'   => [
                'id'   => $this->kelas?->id,
                'nama' => $this->kelas?->nama_kelas,
                'tingkat' => $this->kelas?->tingkat,
            ],
        ];
    }
}
