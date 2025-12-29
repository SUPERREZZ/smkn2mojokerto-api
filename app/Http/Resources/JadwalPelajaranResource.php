<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\JadwalPelajaran
 */
class JadwalPelajaranResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $penugasan = $this->penugasanMengajar;

        return [
            'id'          => $this->id,
            'hari'        => $this->hari,
            'jam_ke'      => $this->jam_ke,
            'jam_mulai'   => $this->formatTime($this->jam_mulai),
            'jam_selesai' => $this->formatTime($this->jam_selesai),

            'kelas' => [
                'id'      => $penugasan?->kelas?->id,
                'nama'    => $penugasan?->kelas?->nama_kelas,
                'tingkat' => $penugasan?->kelas?->tingkat,
            ],

            'guru' => [
                'id'    => $penugasan?->guru?->id,
                'nama'  => $penugasan?->guru?->name ?? $penugasan?->guru?->nama,
                'email' => $penugasan?->guru?->email,
            ],

            'mata_pelajaran' => [
                'id'   => $penugasan?->mataPelajaran?->id,
                'nama' => $penugasan?->mataPelajaran?->nama_mapel,
                'kode' => $penugasan?->mataPelajaran?->kode_mapel ?? null,
            ],
        ];
    }
    protected function formatTime($value): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('H:i');
        }

        // string "07:00" atau "07:00:00" → ambil 5 karakter pertama
        return substr((string) $value, 0, 5);
    }
}
