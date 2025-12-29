<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class BayarTagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // sudah difilter middleware
    }

    public function rules(): array
    {
        return [
            'jumlah_bayar'  => ['required', 'numeric', 'min:1'],
            'metode'        => ['required', 'in:cash,transfer,qris'],
            'tanggal_bayar' => ['nullable', 'date'],
            'catatan'       => ['nullable', 'string', 'max:255'],
            'bukti_url'     => ['nullable', 'string', 'max:255'], // bisa kamu ganti ke file upload nanti
        ];
    }

    public function attributes(): array
    {
        return [
            'jumlah_bayar' => 'jumlah bayar',
            'metode'       => 'metode pembayaran',
            'tanggal_bayar'=> 'tanggal bayar',
            'catatan'      => 'catatan',
            'bukti_url'    => 'bukti URL',
        ];
    }
    public function messages(): array
    {
        return [
            'jumlah_bayar.required' => 'Jumlah bayar wajib diisi.',
            'jumlah_bayar.numeric'  => 'Jumlah bayar harus berupa angka.',
            'jumlah_bayar.min'      => 'Jumlah bayar minimal adalah 1.',

            'metode.required'       => 'Metode pembayaran wajib diisi.',
            'metode.in'             => 'Metode pembayaran harus salah satu dari: cash, transfer, qris.',

            'tanggal_bayar.date'    => 'Tanggal bayar harus berupa tanggal yang valid.',

            'catatan.string'        => 'Catatan harus berupa teks.',
            'catatan.max'           => 'Catatan maksimal 255 karakter.',

            'bukti_url.string'      => 'Bukti URL harus berupa teks.',
            'bukti_url.max'         => 'Bukti URL maksimal 255 karakter.',
        ];
    }
}
