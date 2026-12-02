<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $customerId = $this->route('customer');

        return [
            'kode_pelanggan' => [
                'required',
                'string',
                'max:30',
                Rule::unique('customers', 'kode_pelanggan')->ignore($customerId),
            ],
            'nama'   => 'required|string|max:120',
            'no_hp'  => 'nullable|string|max:25',
            'email'  => [
                'nullable',
                'email',
                'max:120',
                Rule::unique('customers', 'email')->ignore($customerId),
            ],
            'alamat' => 'nullable|string|max:300',
            'status' => 'required|in:aktif,nonaktif',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_pelanggan.required' => 'Kode pelanggan wajib diisi.',
            'kode_pelanggan.unique'   => 'Kode pelanggan sudah terdaftar.',
            'nama.required'           => 'Nama pelanggan wajib diisi.',
            'email.unique'            => 'Email pelanggan sudah terdaftar.',
        ];
    }
}
