<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email'=>'admin@mail.com'],
            [
                'name'=>'Administrator',
                'password'=> Hash::make('password'),
                'role'=>'admin',
            ]
        );

        // User biasa
        User::updateOrCreate(
            ['email' => 'user@mail.com'],
            [
                'name' => 'User Biasa',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        // Dummy users
        User::factory()->count(5)->create([
            'role'=> 'user',
        ]);

        User::updateOrCreate(
            ['email'=>'deaoliviaa19@gmail.com'],
            [
                'name'=>'Dea',
                'password'=> Hash::make('password'),
                'role'=>'admin',
            ]
        );
    }
}