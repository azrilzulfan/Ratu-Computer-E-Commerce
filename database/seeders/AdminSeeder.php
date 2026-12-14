<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $user_id = 'USR01';

        User::updateOrCreate([
            'user_id' => $user_id
        ], [
            'nama' => 'Admin',
            'email' => 'admin@ratu.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Admin::updateOrCreate([
            'admin_id' => 'ADM01'
        ], [
            'user_id' => $user_id,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
