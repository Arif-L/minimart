<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator',
                'email' => 'admin',
                'username' => 'admin',
                'password' => 'admin123',
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas Gudang',
                'email' => 'gudang',
                'username' => 'gudang',
                'password' => 'gudang123',
                'role' => 'gudang',
            ],
            [
                'name' => 'Kasir',
                'email' => 'kasir',
                'username' => 'kasir',
                'password' => 'kasir123',
                'role' => 'kasir',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['username' => $user['username']],
                $user
            );
        }
    }
}
