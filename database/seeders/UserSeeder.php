<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $akun = [
            ['name' => 'admin',     'email' => 'admin@example.com',     'role' => 'admin'],
            ['name' => 'pelanggan', 'email' => 'pelanggan@example.com', 'role' => 'pelanggan'],
        ];

        foreach ($akun as $a) {
            $user = User::firstOrNew(['email' => $a['email']]);
            $user->forceFill([
                'name'     => $a['name'],
                'role'     => $a['role'],
                'password' => 'password123',
            ])->save();
        }
    }
}
