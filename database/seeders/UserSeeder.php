<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {

        // User::create([
        //     'name' => 'Admin HR',
        //     'email' => 'hr@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'HR',
        // ]);


        // User::create([
        //     'name' => 'Karyawan User',
        //     'email' => 'karyawan@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'KARYAWAN',
        // ]);

        // User::create([
        //     'name' => 'User1',
        //     'email' => 'user1@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'KARYAWAN',
        // ]);

        // User::create([
        //     'name' => 'User2',
        //     'email' => 'user2@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'KARYAWAN',
        // ]);

        // User::create([
        //     'name' => 'User3',
        //     'email' => 'user3@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'KARYAWAN',
        // ]);

        // User::create([
        //     'name' => 'User4',
        //     'email' => 'user4@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'KARYAWAN',
        // ]);

        // User::create([
        //     'name' => 'User5',
        //     'email' => 'user5@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'KARYAWAN',
        // ]);

        // User::create([
        //     'name' => 'User6',
        //     'email' => 'user6@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'KARYAWAN',
        // ]);

        // User::create([
        //     'name' => 'User7',
        //     'email' => 'user7@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'KARYAWAN',
        // ]);

        // User::create([
        //     'name' => 'User8',
        //     'email' => 'user8@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'KARYAWAN',
        // ]);

        // User::create([
        //     'name' => 'User9',
        //     'email' => 'user9@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'KARYAWAN',
        // ]);

        // User::create([
        //     'name' => 'User10',
        //     'email' => 'user10@example.com',
        //     'password' => Hash::make('password123'),
        //     'role' => 'KARYAWAN',
        // ]);
        User::create([
            'name' => 'Admin It',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'SUPER ADMIN',
        ]);
    }
}
