<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed akun Admin saja.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@esbuah.com'], // Kunci pencarian (jika ada, diupdate; jika tidak, dibuat baru)
            [
                'name'     => 'Pakde Admin',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
                'phone'    => '0812-3456-7890',
                'address'  => 'Kantor Pusat Es Buah Pakde',
            ]
        );

        // Output info ke terminal
        $this->command->info('✅ Admin berhasil dibuat:');
        $this->command->warn('   Email: admin@esbuah.com');
        $this->command->warn('   Pass : admin123');
    }
}