<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id'        => 'nullable|integer|exists:customers,id',
            'metode_pembayaran'  => 'required|in:tunai,qris,transfer',
            'bayar'              => 'required|integer|min:0',
            'catatan'            => 'nullable|string|max:300',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.qty'        => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required'            => 'Pilih minimal satu barang untuk transaksi.',
            'items.min'                 => 'Pilih minimal satu barang untuk transaksi.',
            'items.*.product_id.exists' => 'Produk yang dipilih tidak valid.',
            'items.*.qty.min'           => 'Jumlah barang minimal 1.',
            'bayar.required'            => 'Nominal bayar wajib diisi.',
            'metode_pembayaran.in'      => 'Metode pembayaran tidak valid.',
        ];
    }
}
