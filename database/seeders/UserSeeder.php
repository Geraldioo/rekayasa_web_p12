<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // password disimpan dalam bentuk hash (bcrypt), bukan teks asli
        User::updateOrCreate(['email' => 'admin@unpam.test'], [
            'name'     => 'Admin',
            'password' => Hash::make('admin12345'),
            'role'     => 'admin',
        ]);

        User::updateOrCreate(['email' => 'user@unpam.test'], [
            'name'     => 'User Biasa',
            'password' => Hash::make('user12345'),
            'role'     => 'user',
        ]);
    }
}
