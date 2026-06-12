<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Creates or updates the record where email/username is 'admin'
        User::updateOrCreate(
            ['email' => 'admin'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('admin'),
                'is_admin' => true,
            ]
        );
    }
}