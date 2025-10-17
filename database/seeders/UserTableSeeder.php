<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'username' => 'reflectart',
            'email' => 'refelectart@gmail.com',
            'password' => Hash::make('refelectart@2025'),
            'remember_token' => Str::random(10)        
        ]);
    }
}
