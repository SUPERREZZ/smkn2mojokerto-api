<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        // sudah difilter oleh middleware role:admin, jadi true aja
        return true;
    }

    public function rules(): array
    {
        $userTable = (new User)->getTable(); // <-- TIDAK hardcode 'users'

        return [
            'name'        => ['required', 'string', 'max:255'],
            'email'       => [
                'required',
                'email',
                'max:255',
                Rule::unique($userTable, 'email'),
            ],
            'password'    => ['required', 'string', 'min:8'],
            'role'        => ['required', Rule::in(['admin', 'staff', 'guru', 'orang_tua'])],
            'staff_type'  => [
                'nullable',
                Rule::in(['keuangan', 'akademik']),
            ],
            'status_akun' => ['nullable', Rule::in(['aktif', 'nonaktif'])],
            'no_hp'       => ['nullable', 'string', 'max:20'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name'        => 'nama',
            'email'       => 'email',
            'password'    => 'kata sandi',
            'role'        => 'peran',
            'staff_type'  => 'jenis staff',
            'status_akun' => 'status akun',
            'no_hp'       => 'nomor HP',
        ];
    }

    public function messages(): array
    {
        return [
            'role.in'             => 'Peran harus salah satu dari: admin, staff, guru, orang_tua.',
            'staff_type.in'       => 'Jenis staff harus salah satu dari: keuangan, akademik.',
            'status_akun.in'      => 'Status akun harus salah satu dari: aktif, nonaktif.',
            'email.unique'        => 'Email sudah terdaftar.',
            'password.min'        => 'Kata sandi minimal 8 karakter.',
            'no_hp.max'           => 'Nomor HP maksimal 20 karakter.',
        ];
    }
}