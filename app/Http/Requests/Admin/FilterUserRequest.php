<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FilterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        // sudah difilter lewat middleware role:admin
        return true;
    }

    public function rules(): array
    {
        return [
            'role'        => ['nullable', 'string', 'in:admin,staff,guru,orang_tua'],
            'staff_type'  => ['nullable', 'string', 'in:keuangan,akademik'],
            'status_akun' => ['nullable', 'string', 'in:aktif,nonaktif'],
            'search'      => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'role.string'         => 'Role harus berupa teks.',
            'role.in'             => 'Role harus salah satu dari: admin, staff, guru, orang_tua.',

            'staff_type.string'   => 'Tipe staff harus berupa teks.',
            'staff_type.in'       => 'Tipe staff harus salah satu dari: keuangan, akademik.',

            'status_akun.string'  => 'Status akun harus berupa teks.',
            'status_akun.in'      => 'Status akun harus salah satu dari: aktif, nonaktif.',

            'search.string'       => 'Pencarian harus berupa teks.',
            'search.max'          => 'Pencarian maksimal 255 karakter.',
        ];
    }
}