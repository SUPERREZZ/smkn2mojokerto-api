<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PembayaranSppListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $siswa = $this->tagihan?->siswa;
        $kelas = $siswa?->kelas;

        return [
            'id' => $this->id,
            'tanggal_bayar' => optional($this->tanggal_bayar)->toDateString() ?? $this->tanggal_bayar,
            'metode' => $this->metode,
            'nominal_bayar' => (int) $this->jumlah_bayar,
            'catatan' => $this->catatan,
            'bukti_url' => $this->bukti_url,

            'siswa' => $siswa ? [
                'id' => $siswa->id,
                'nis' => $siswa->nis,
                'nama' => $siswa->nama,
                'kelas' => $kelas ? [
                    'id' => $kelas->id,
                    'nama' => $kelas->nama_kelas,
                ] : null,
            ] : null,

            'tagihan' => $this->tagihan ? [
                'id' => $this->tagihan->id,
                'bulan' => (int) $this->tagihan->bulan,
                'tahun' => (int) $this->tagihan->tahun,
            ] : null,

            'staff' => $this->whenLoaded('staff', fn() => [
                'id' => $this->staff->id,
                'nama' => $this->staff->nama ?? $this->staff->name ?? null,
            ]),
        ];
    }
}
