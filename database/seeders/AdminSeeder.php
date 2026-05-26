<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@esbuah.com'],
            [
                'name'     => 'Pakde Admin',
                'email'    => 'admin@esbuah.com',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
                'phone'    => '0812-3456-7890',
                'address'  => 'Kantor Pusat Es Buah Pakde',
            ]
        );
    }
}