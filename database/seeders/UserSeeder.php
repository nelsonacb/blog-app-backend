<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('super-admin');

        $user1 = User::firstOrCreate(
            ['email' => 'user@user.com'],
            [
                'name' => 'Usuario Regular',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ]
        );
        $user1->assignRole('user');

        $user2 = User::firstOrCreate(
            ['email' => 'maria@example.com'],
            [
                'name' => 'María García',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ]
        );
        $user2->assignRole('user');
    }
}
