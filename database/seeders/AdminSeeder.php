<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Buat 4 akun admin jika belum ada
        $admins = [
            ['name' => 'Admin Satu', 'email' => 'admin1@admin.com'],
            ['name' => 'Admin Dua',  'email' => 'admin2@admin.com'],
            ['name' => 'Admin Tiga', 'email' => 'admin3@admin.com'],
            ['name' => 'Admin Empat','email' => 'admin4@admin.com'],
        ];

        foreach ($admins as $admin) {
            User::firstOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => Hash::make('1234'),
                    'role' => 'admin',
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
