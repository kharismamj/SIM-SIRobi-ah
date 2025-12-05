<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'mtsrobiah@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'Administrator',
            'google_id' => null,
            'guru_id' => null,
            'avatar' => null,
        ]);
    }
}
