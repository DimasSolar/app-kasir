<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin', 'email' => 'admin@kasir.test', 'role' => 'admin'],
            ['name' => 'Cashier', 'email' => 'cashier@kasir.test', 'role' => 'cashier'],
            ['name' => 'Cashier 2', 'email' => 'cashier2@kasir.test', 'role' => 'cashier'],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                $u + ['password' => Hash::make('password')]
            );
        }
    }
}
