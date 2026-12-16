<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@perpus.com'],
            [
                'name' => 'Administrator',
                'password' => 'admin123',
                'role' => 'admin',
            ]
        );

        // Akun Petugas
        User::updateOrCreate(
            ['email' => 'petugas@perpus.com'],
            [
                'name' => 'Petugas Perpustakaan',
                'password' => 'petugas123',
                'role' => 'petugas',
            ]
        );

        // Akun Anggota
        User::updateOrCreate(
            ['email' => 'anggota@perpus.com'],
            [
                'name' => 'Anggota Perpustakaan',
                'password' => 'anggota123',
                'role' => 'anggota',
            ]
        );
    }
}
