<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Jesika',
            'email' => 'jesika@gmail.com',
            'password' => Hash::make('jesika123'),
            'role' => 'admin'
        ]);
    }
}