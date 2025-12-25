<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Super Admin',
                'password' => Hash::make('admin123'),
                'is_super_admin' => 1,
                'status' => 'aktif',
            ]
        );
    }
}
