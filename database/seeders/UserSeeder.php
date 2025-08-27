<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk mengisi data awal.
     */
    public function run(): void
    {
        // 1 Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Beberapa Guru
        $guruData = [
            ['name' => 'Guru Matematika', 'email' => 'guru1@example.com'],
            ['name' => 'Guru Bahasa', 'email' => 'guru2@example.com'],
            ['name' => 'Guru IPA', 'email' => 'guru3@example.com'],
        ];

        foreach ($guruData as $guru) {
            User::create([
                'name' => $guru['name'],
                'email' => $guru['email'],
                'password' => Hash::make('password'),
                'role' => 'guru',
            ]);
        }

        // Beberapa Siswa
        $siswaData = [
            ['name' => 'Siswa A', 'email' => 'siswa1@example.com'],
            ['name' => 'Siswa B', 'email' => 'siswa2@example.com'],
            ['name' => 'Siswa C', 'email' => 'siswa3@example.com'],
            ['name' => 'Siswa D', 'email' => 'siswa4@example.com'],
            ['name' => 'Siswa E', 'email' => 'siswa5@example.com'],
        ];

        foreach ($siswaData as $siswa) {
            User::create([
                'name' => $siswa['name'],
                'email' => $siswa['email'],
                'password' => Hash::make('password'),
                'role' => 'siswa',
            ]);
        }
    }
}
