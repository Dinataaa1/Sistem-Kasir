<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = [
        'nama_toko',
        'alamat_toko',
        'no_hp',
        'footer_struk',
    ];

    public static function current(): self
    {
        return static::firstOrCreate([], [
            'nama_toko'    => 'Toko Sinar Baru',
            'alamat_toko'  => 'Jl. Raya Keputih No. 45, Surabaya',
            'no_hp'        => '031-5991234',
            'footer_struk' => 'Terima kasih telah berbelanja di Toko Sinar Baru.',
        ]);
    }
}
