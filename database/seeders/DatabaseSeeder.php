<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Administrator
        User::create([
            'name' => 'Admin Lab PCR',
            'email' => 'admin@pcr.ac.id',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // Akun Pengguna (Mahasiswa)
        User::create([
            'name' => 'Raihanum Faiza',
            'email' => 'raihanum@pcr.ac.id',
            'role' => 'user',
            'password' => Hash::make('password'),
        ]);
    }
}
