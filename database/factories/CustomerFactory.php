<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_pelanggan' => 'PLG-' . fake()->unique()->numerify('####'),
            'nama'           => fake()->name(),
            'no_hp'          => fake()->numerify('0812########'),
            'email'          => fake()->unique()->safeEmail(),
            'alamat'         => fake()->address(),
            'status'         => fake()->randomElement(['aktif', 'aktif', 'aktif', 'nonaktif']),
        ];
    }
}
