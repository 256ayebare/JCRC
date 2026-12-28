<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'ayebarepaul24@gmail.com'],
            [
                'name'      => 'Ayebare Paul Muhimbise',
                'password'  => 'ayebare@123456',
                'role'      => 'admin',
                'is_active' => true,
            ]
        );
    }
}