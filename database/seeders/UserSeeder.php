<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password otomatis di-hash oleh cast 'hashed' di model User.
        // GANTI nilai password di bawah dengan password yang kamu pakai untuk login.
        User::updateOrCreate(
            ['username' => 'azrilpujangga'],
            ['password' => '28mei2k6']
        );
    }
}
