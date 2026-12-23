<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(InstrukturSeeder::class);

        $password = env('ADMIN_PASSWORD');
        if (! is_string($password) || $password === '') {
            throw new RuntimeException('Set ADMIN_PASSWORD in your local .env before seeding.');
        }

        User::updateOrCreate(
            ['username' => 'DavinAdmin'],
            [
                'name' => 'DavinAdmin',
                'email' => 'davinadmin@example.com',
                'password' => $password,
                'is_admin' => true,
            ],
        );

        $userPassword = env('USER_PASSWORD');
        if (! is_string($userPassword) || $userPassword === '') {
            throw new RuntimeException('Set USER_PASSWORD in your local .env before seeding.');
        }

        User::updateOrCreate(
            ['username' => 'UserLogin'],
            [
                'name' => 'UserLogin',
                'email' => 'userlogin@example.com',
                'password' => $userPassword,
                'is_admin' => false,
                'role' => 'viewer',
            ],
        );
    }
}
