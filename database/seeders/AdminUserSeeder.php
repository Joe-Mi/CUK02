<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin_01',
            'surname' => 'test',
            'username' => 'Admin01',
            'type' => 'Admin',
            'email' => 'test@gmail.com',
            'password' => 'test123',
        ]);
    }
}
