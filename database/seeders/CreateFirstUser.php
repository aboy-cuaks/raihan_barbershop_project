<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateFirstUser extends Seeder
{
    /**
     * Akun Admin pertama (role Admin tidak bisa dibuat lewat halaman Register).
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@fmbarbershop.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin12345'),
                'role' => 'Admin',
            ]
        );
    }
}
