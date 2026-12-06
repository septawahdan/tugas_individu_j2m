<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@j2m.com'],
            ['name' => 'Administrator', 'password' => Hash::make('J2mAdmin123!'), 'role' => 'admin']
        );
    }
}
