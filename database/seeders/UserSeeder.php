<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Admin',
            'username' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Guru',
            'username' => 'guru@guru.com',
            'password' => Hash::make('guru123'),
            'role' => 'guru',
        ]);

        User::create([
            'nama' => 'Siswa',
            'username' => 'siswa@siswa.com',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
        ]);
    }
}