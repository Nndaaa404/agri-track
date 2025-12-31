<?php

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
        $users = [
            [
                'name' => 'Admin Agritrack',
                'email' => 'admin@agritrack.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'must_change_password' => true,
            ],
            [
                'name' => 'Guru Pertanian',
                'email' => 'guru@agritrack.com',
                'password' => Hash::make('password123'),
                'role' => 'guru',
                'must_change_password' => true,
            ],
            [
                'name' => 'Ahmad Siswa',
                'email' => 'ahmad@agritrack.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
                'must_change_password' => true,
            ],
            [
                'name' => 'Siti Siswa',
                'email' => 'siti@agritrack.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
                'must_change_password' => true,
            ],
            [
                'name' => 'Budi Siswa',
                'email' => 'budi@agritrack.com',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
                'must_change_password' => true,
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
