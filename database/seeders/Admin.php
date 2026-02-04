<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class Admin extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'nomor_hp' => '089876543210',
            'nik' => '320xxxxxxxxxxxxx',
            'alamat' => 'Bandung',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
        ]);
    }
}
