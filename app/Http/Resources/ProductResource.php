<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'kode_produk' => $this->kode_produk,
            'nama_produk' => $this->nama_produk,
            'kategori'    => $this->whenLoaded('category', fn () => [
                'id'            => $this->category->id,
                'nama_kategori' => $this->category->nama_kategori,
            ]),
            'harga_beli'  => $this->harga_beli,
            'harga_jual'  => $this->harga_jual,
            'stok'        => $this->stok,
            'satuan'      => $this->satuan,
            'dibuat_pada' => $this->created_at?->toDateTimeString(),
        ];
    }
}
