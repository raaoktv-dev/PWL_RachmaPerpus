<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Akun Petugas (Staff)
        User::updateOrCreate(
            ['email' => 'petugas@perpus.com'],
            [
                'name'     => 'Petugas Perpustakaan',
                'email'    => 'petugas@perpus.com',
                'password' => Hash::make('petugas123'),
                'role'     => 'petugas',
            ]
        );

        // Akun Anggota (Member)
        User::updateOrCreate(
            ['email' => 'anggota@perpus.com'],
            [
                'name'     => 'Anggota Perpustakaan',
                'email'    => 'anggota@perpus.com',
                'password' => Hash::make('anggota123'),
                'role'     => 'anggota',
            ]
        );
    }
}
