<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class FilterTagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        // kita sudah filter lewat middleware role + staff.keuangan
        return true;
    }

    public function rules(): array
    {
        return [
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'status'   => ['nullable', 'in:belum_bayar,sebagian,lunas'],
            'bulan'    => ['nullable', 'integer', 'between:1,12'],
            'tahun'    => ['nullable', 'integer', 'between:2000,2100'],
            'search'   => ['nullable', 'string', 'max:255'], // cari nama/nis siswa
        ];
    }
    public function messages(): array
    {
        return [
            'kelas_id.integer'     => 'Kelas ID harus berupa angka.',
            'kelas_id.exists'      => 'Kelas tidak ditemukan.',
            'status.in'            => 'Status harus salah satu dari: belum_bayar, sebagian, lunas.',
            'bulan.integer'        => 'Bulan harus berupa angka.',
            'bulan.between'        => 'Bulan harus antara 1 sampai 12.',
            'tahun.integer'        => 'Tahun harus berupa angka.',
            'tahun.between'        => 'Tahun harus antara 2000 sampai 2100.',
            'search.string'        => 'Pencarian harus berupa teks.',
            'search.max'           => 'Pencarian maksimal 255 karakter.',
        ];
    }
}