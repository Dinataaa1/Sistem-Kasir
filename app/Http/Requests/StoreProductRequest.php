<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_produk' => 'required|string|max:30|unique:products,kode_produk',
            'nama_produk' => 'required|string|max:150',
            'category_id' => 'required|integer|exists:categories,id',
            'harga_beli'  => 'required|integer|min:0',
            'harga_jual'  => 'required|integer|min:0|gte:harga_beli',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'required|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.unique'   => 'Kode produk sudah digunakan.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists'   => 'Kategori tidak valid.',
            'harga_jual.gte'       => 'Harga jual tidak boleh lebih rendah dari harga beli.',
            'stok.min'             => 'Stok minimal 0.',
        ];
    }
}
