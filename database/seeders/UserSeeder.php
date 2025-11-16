<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'aa@gmail.com'], // new email
            [
                'name' => 'Admin',
                'password' => Hash::make('aa123'), // new password
                'role' => 'admin',                // must stay admin for middleware
                'phone' => '0948571834',
                'address' => 'Quezon City',
            ]
        );
    }
}
