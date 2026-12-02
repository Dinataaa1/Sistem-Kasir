<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_pelanggan' => 'required|string|max:30|unique:customers,kode_pelanggan',
            'nama'           => 'required|string|max:120',
            'no_hp'          => 'nullable|string|max:25',
            'email'          => 'nullable|email|max:120|unique:customers,email',
            'alamat'         => 'nullable|string|max:300',
            'status'         => 'required|in:aktif,nonaktif',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_pelanggan.required' => 'Kode pelanggan wajib diisi.',
            'kode_pelanggan.unique'   => 'Kode pelanggan sudah terdaftar.',
            'nama.required'           => 'Nama pelanggan wajib diisi.',
            'email.email'             => 'Format email tidak valid.',
            'email.unique'            => 'Email pelanggan sudah terdaftar.',
        ];
    }
}
