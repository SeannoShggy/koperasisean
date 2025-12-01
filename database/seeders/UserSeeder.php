<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Superadmin
        User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => null,
            'password' => Hash::make('super123'),
            'role' => 'superadmin',
        ]);

        User::create([
    'name' => 'Admin Toko',
    'username' => 'admin',
    'email' => 'null',
    'password' => Hash::make('admin123'),
    'role' => 'admin',
]);

    }
}
