<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Bersihkan tabel user agar tidak duplikat
        User::truncate();

        User::create([
            'name' => 'Pengajar Utama',
            'email' => 'pengajar@gmail.com',
            'role' => 'pengajar',
            'password' => Hash::make('pengaja123'),
        ]);
    }
}
