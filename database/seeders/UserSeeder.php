<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus akun Manajemen lama dari rancangan sebelumnya
        User::where('email', 'manajemen@sirkula.id')->delete();

        $users = [
            [
                'name' => 'Administrator SIPEKA',
                'email' => 'admin@sirkula.id',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas SIPEKA',
                'email' => 'petugas@sirkula.id',
                'password' => Hash::make('Petugas123!'),
                'role' => 'petugas',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}