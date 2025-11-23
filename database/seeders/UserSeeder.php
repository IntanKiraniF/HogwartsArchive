<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'siswa@sekolah.sch.id'], // cek email unik
            [
                'name' => 'Siswa Biasa',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );
    }
}
