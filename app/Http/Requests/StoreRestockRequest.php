<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRestockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|integer|exists:products,id',
            'jumlah'     => 'required|integer|min:1',
            'keterangan' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Barang wajib dipilih.',
            'jumlah.required'     => 'Jumlah stok masuk wajib diisi.',
            'jumlah.min'          => 'Jumlah stok masuk minimal 1.',
            'keterangan.required' => 'Keterangan restok wajib diisi.',
        ];
    }
}
