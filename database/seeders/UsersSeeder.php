<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Admin (approved)
        User::updateOrCreate(
            ['email' => 'admin@paws.com'],
            [
                'name' => 'PAWS Admin',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'status' => 'approved',
            ]
        );

        // Staff (mix of approved + pending)
        $staff = [
            ['name' => 'Staff Aina',  'email' => 'aina@paws.com',  'status' => 'approved'],
            ['name' => 'Staff Faris', 'email' => 'faris@paws.com', 'status' => 'approved'],
            ['name' => 'Staff Hana',  'email' => 'hana@paws.com',  'status' => 'pending'],
            ['name' => 'Staff Iman',  'email' => 'iman@paws.com',  'status' => 'pending'],
        ];

        foreach ($staff as $s) {
            User::updateOrCreate(
                ['email' => $s['email']],
                [
                    'name' => $s['name'],
                    'password' => Hash::make('staff12345'),
                    'role' => 'staff',
                    'status' => $s['status'],
                ]
            );
        }
    }
}
