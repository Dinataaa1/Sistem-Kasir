<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sinarbaru.id'],
            [
                'name'     => 'Bambang Sutrisno',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir1@sinarbaru.id'],
            [
                'name'     => 'Siti Rahmawati',
                'password' => Hash::make('password'),
                'role'     => 'kasir',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir2@sinarbaru.id'],
            [
                'name'     => 'Ahmad Fauzi',
                'password' => Hash::make('password'),
                'role'     => 'kasir',
            ]
        );
    }
}
