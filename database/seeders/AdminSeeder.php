<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin CEMS',
            'email' => 'admin@cems.sn',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
            'is_active' => true,
        ]);
    }
}
