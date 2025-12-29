<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class FilterPembayaranSppRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // middleware sudah handle role staff keuangan
    }

    public function rules(): array
    {
        return [
            'kelas_id' => ['nullable', 'integer', 'exists:kelas,id'],
            'metode' => ['nullable', 'in:cash,transfer,qris'],
            'bulan' => ['nullable', 'integer', 'min:1', 'max:12'],
            'tahun' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'search' => ['nullable', 'string', 'max:100'],

            'tanggal_from' => ['nullable', 'date'],
            'tanggal_to' => ['nullable', 'date', 'after_or_equal:tanggal_from'],

            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'disposition' => ['nullable', 'in:inline,attachment'], // untuk struk pdf
        ];
    }
}
