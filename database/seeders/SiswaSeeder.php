<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Siswa Reguler',
            'email' => 'siswa@example.com',
            'password' => Hash::make('123456'), // Password: 123456
            'role' => 'siswa',
        ]);
    }
}