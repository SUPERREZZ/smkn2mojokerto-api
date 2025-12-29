<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class FilterJadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kelas_id'          => ['nullable', 'integer', 'exists:kelas,id'],
            'guru_id'           => ['nullable', 'integer', 'exists:pengguna,id'],
            'mata_pelajaran_id' => ['nullable', 'integer', 'exists:mata_pelajaran,id'],
            'hari'              => ['nullable', 'string', 'in:senin,selasa,rabu,kamis,jumat,sabtu'],
        ];
    }

    public function messages(): array
    {
        return [
            'kelas_id.integer'          => 'Kelas ID harus berupa angka.',
            'kelas_id.exists'           => 'Kelas tidak ditemukan.',
            'guru_id.integer'           => 'Guru ID harus berupa angka.',
            'guru_id.exists'            => 'Guru tidak ditemukan.',
            'mata_pelajaran_id.integer' => 'Mata Pelajaran ID harus berupa angka.',
            'mata_pelajaran_id.exists'  => 'Mata Pelajaran tidak ditemukan.',
            'hari.in'                   => 'Hari harus salah satu dari: senin, selasa, rabu, kamis, jumat, sabtu.',
        ];
    }
}
