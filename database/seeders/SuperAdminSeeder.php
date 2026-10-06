<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'zzmkhlzzz@gmail.com',
            ],
            [
                'business_id' => null,
                'name' => 'Super Admin',
                'password' => Hash::make('muchas2810'),
                'role' => 'super_admin',
            ]
        );
    }
}