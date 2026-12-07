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
        // Membuat atau memperbarui akun Tamu
        User::updateOrCreate(
            ['email' => 'tamu@gmail.com'], // Cek berdasarkan email agar tidak duplikat
            [
                'name' => 'Tamu',
                'password' => Hash::make('tamu12345'),
                'email_verified_at' => now(),
                // Jika tabel users Anda memiliki kolom role/level, hapus tanda // di baris bawah ini:
                // 'role' => 'tamu',
            ]
        );
    }
}