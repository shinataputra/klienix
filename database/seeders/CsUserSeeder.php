<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CsUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'cs@klienix.local'],
            [
                'name' => 'Customer Service',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
