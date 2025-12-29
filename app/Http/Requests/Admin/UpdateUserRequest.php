<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userTable = (new User)->getTable(); // <-- ambil nama tabel dari model
        $userId    = $this->route('user')?->id ?? $this->route('id');

        return [
            'name'        => ['sometimes', 'string', 'max:255'],
            'email'       => [
                'sometimes',
                'email',
                'max:255',
                Rule::unique($userTable, 'email')->ignore($userId),
            ],
            'password'    => ['sometimes', 'nullable', 'string', 'min:8'],
            'role'        => ['sometimes', Rule::in(['admin', 'staff', 'guru', 'orang_tua'])],
            'staff_type'  => ['sometimes', 'nullable', Rule::in(['keuangan', 'akademik'])],
            'status_akun' => ['sometimes', Rule::in(['aktif', 'nonaktif'])],
            'no_hp'       => ['sometimes', 'nullable', 'string', 'max:20'],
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
        ];
    }
}