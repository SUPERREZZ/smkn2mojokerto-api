<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\PembayaranSpp
 */
class PembayaranSppResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'tagihan_id'    => $this->tagihan_id,
            'staff_id'      => $this->staff_id,
            'tanggal_bayar' => $this->tanggal_bayar instanceof Carbon
                ? $this->tanggal_bayar->toDateString()
                : $this->tanggal_bayar,
            'jumlah_bayar'  => $this->jumlah_bayar,
            'metode'        => $this->metode,
            'bukti_url'     => $this->bukti_url,
            'catatan'       => $this->catatan,
            'staff'         => [
                'id'   => $this->staff?->id,
                'name' => $this->staff?->name ?? $this->staff?->nama,
            ],
        ];
    }
}
