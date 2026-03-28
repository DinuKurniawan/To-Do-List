<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@todo.plus'],
            [
                'name' => 'Admin To Do Plus',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@todo.plus'],
            [
                'name' => 'User Demo',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );
    }
}
