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
            ['email' => 'pemilik@rumahcue.id'],
            [
                'name' => 'Pemilik Rumah Cue',
                'password' => Hash::make('password123'),
                'role' => 'pemilik',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@rumahcue.id'],
            [
                'name' => 'Admin Pengadaan',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );
    }
}
