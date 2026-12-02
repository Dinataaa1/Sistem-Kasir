<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $hargaBeli = fake()->numberBetween(3, 50) * 1000;
        $margin = fake()->numberBetween(1, 10) * 1000;

        return [
            'kode_produk' => 'PRD-' . fake()->unique()->numerify('####'),
            'nama_produk' => ucwords(fake()->words(2, true)),
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'harga_beli'  => $hargaBeli,
            'harga_jual'  => $hargaBeli + $margin,
            'stok'        => fake()->numberBetween(4, 40),
            'satuan'      => fake()->randomElement(['pcs', 'pack', 'botol', 'bungkus']),
        ];
    }
}
