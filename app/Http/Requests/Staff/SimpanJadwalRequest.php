<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class SimpanJadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'penugasan_mengajar_id' => ['required', 'integer', 'exists:penugasan_mengajar,id'],
            'hari'                  => ['required', 'string', 'in:senin,selasa,rabu,kamis,jumat,sabtu'],
            'jam_ke'                => ['required', 'integer', 'min:1'],
            'jam_mulai'             => ['required', 'date_format:H:i'],
            'jam_selesai'           => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ];
    }

    public function attributes(): array
    {
        return [
            'penugasan_mengajar_id' => 'penugasan mengajar',
            'jam_mulai'             => 'jam mulai',
            'jam_selesai'           => 'jam selesai',
        ];
    }

    public function messages(): array
    {
        return [
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ];
    }
}