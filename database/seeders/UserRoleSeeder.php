<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Rina Wijaya',
                'email' => 'manager@tim.test',
                'password' => Hash::make('password123'),
                'role' => 'manager',
            ],
            [
                'name' => 'Dimas Pratama',
                'email' => 'dimas@tim.test',
                'password' => Hash::make('password123'),
                'role' => 'staff',
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti@tim.test',
                'password' => Hash::make('password123'),
                'role' => 'staff',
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
