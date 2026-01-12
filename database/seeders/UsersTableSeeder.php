<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $users = [
            [
                'name' => 'Administrator',
                'email' => 'admin@example.com',
                'password' => bcrypt('123456'),
                'role' => 'admin'
            ],
            [
                'name' => 'Normal User',
                'email' => 'normal@example.com',
                'password' => bcrypt('123456'),
                'role' => 'normal_user'
            ],
            [
                'name' => 'Guest User',
                'email' => 'guest@example.com',
                'password' => bcrypt('123456'),
                'role' => 'guest_user'
            ]
        ];

        DB::table('users')->insert($users);

    }
}
