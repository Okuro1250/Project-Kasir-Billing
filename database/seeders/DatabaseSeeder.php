<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate([
            'email' => 'user@klinik.com',
        ], [
            'name' => 'Admin Kasir',
            'username' => 'admin',
            'password' => 'password',
            'role' => 'admin',
            'jabatan' => 'Admin Kasir',
            'is_active' => true,
        ]);

        User::firstOrCreate([
            'email' => 'kasir@klinik.com',
        ], [
            'name' => 'Petugas Kasir',
            'username' => 'kasir',
            'password' => 'password',
            'role' => 'kasir',
            'jabatan' => 'Petugas Kasir',
            'is_active' => true,
        ]);
    }
}
