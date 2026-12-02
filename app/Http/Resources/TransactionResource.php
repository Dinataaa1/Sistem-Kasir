<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'kode_transaksi'    => $this->kode_transaksi,
            'tanggal_transaksi' => $this->tanggal_transaksi?->toDateTimeString(),
            'pelanggan'         => $this->customer ? [
                'id'             => $this->customer->id,
                'kode_pelanggan' => $this->customer->kode_pelanggan,
                'nama'           => $this->customer->nama,
            ] : [
                'id'             => null,
                'kode_pelanggan' => 'UMUM',
                'nama'           => 'Pelanggan Umum',
            ],
            'kasir' => $this->whenLoaded('user', fn () => [
                'id'   => $this->user->id,
                'nama' => $this->user->name,
            ]),
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'product_id'   => $item->product_id,
                'kode_produk'  => $item->product?->kode_produk,
                'nama_produk'  => $item->product?->nama_produk,
                'qty'          => $item->qty,
                'harga_satuan' => $item->harga_satuan,
                'subtotal'     => $item->subtotal,
            ])),
            'total_harga'       => $this->total_harga,
            'bayar'             => $this->bayar,
            'kembalian'         => $this->kembalian,
            'metode_pembayaran' => $this->metode_pembayaran,
            'status'            => $this->status,
            'catatan'           => $this->catatan,
        ];
    }
}
