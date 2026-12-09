<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'AdminUser',
            'email' => 'admin@admin',
            'password' => Hash::make('admin'),
        ]);

        User::create([
            'name' => 'TestUser',
            'email' => 'test@test',
            'password' => Hash::make('test'),
        ]);

        User::create([
            'name' => 'TeamAskja',
            'email' => 'TeamAskja@team',
            'password' => Hash::make('TeamAskja'),
        ]);
    }
}
