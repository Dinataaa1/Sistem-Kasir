<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'kode_pelanggan' => $this->kode_pelanggan,
            'nama'           => $this->nama,
            'no_hp'          => $this->no_hp,
            'email'          => $this->email,
            'alamat'         => $this->alamat,
            'status'         => $this->status,
            'terdaftar_pada' => $this->created_at?->toDateTimeString(),
        ];
    }
}
