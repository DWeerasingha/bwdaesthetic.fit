<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Seed the single admin user from environment configuration.
     */
    public function run(): void
    {
        $email = (string) config('admin.email');
        $password = (string) config('admin.password');

        if ($email === '' || $password === '') {
            throw new RuntimeException('ADMIN_EMAIL and ADMIN_PASSWORD must be set in .env before running AdminSeeder.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Dulen Weerasingha',
                'password' => Hash::make($password),
            ]
        );
    }
}
