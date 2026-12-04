<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Wiwik Sundari',
                'email' => 'wiwik@contoh.com',
                'password' => 'password123',
            ],
            [
                'name' => 'Admin Ruangan',
                'email' => 'admin@example.com',
                'password' => 'password123',
            ],
            [
                'name' => 'Petugas Ruangan',
                'email' => 'petugas@example.com',
                'password' => 'password123',
            ],
        ];

        foreach ($accounts as $acc) {
            User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $acc['name'],
                    'password' => Hash::make($acc['password']),
                ]
            );
        }
    }
}