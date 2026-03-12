<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'testuser',
            'email' => 'test@test.com',
            'password' => Hash::make('password'),
        ]);

        User::factory(5)->create();
    }
}
