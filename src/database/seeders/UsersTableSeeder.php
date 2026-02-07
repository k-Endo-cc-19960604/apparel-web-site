<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'zaniya@example.com'], 
            [
                'name' => 'Zaniya',
                'password_hash' => Hash::make('zaniyapass'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'alice@example.com'],
            [
                'name' => 'Alice',
                'password_hash' => Hash::make('alicepass'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'bob@example.com'],
            [
                'name' => 'Bob',
                'password_hash' => Hash::make('bobpass'),
            ]
        );
    }
}
