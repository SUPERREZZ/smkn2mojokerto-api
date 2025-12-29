<?php

namespace App\Http\Requests\Guru;

use Illuminate\Foundation\Http\FormRequest;

class FilterJadwalGuruRequest extends FormRequest
{
    public function authorize(): bool
    {
        // sudah difilter lewat middleware auth + role:guru
        return true;
    }

    public function rules(): array
    {
        return [
            'hari' => ['nullable', 'string', 'in:senin,selasa,rabu,kamis,jumat'],
        ];
    }

    public function messages(): array
    {
        return [
            'hari.string' => 'Hari harus berupa teks.',
            'hari.in'     => 'Hari harus salah satu dari: senin, selasa, rabu, kamis, jumat',
        ];
    }
}