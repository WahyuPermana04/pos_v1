<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'nama_role' => 'Owner',
                'deskripsi' => 'Pemilik Usaha'
            ],
            [
                'nama_role' => 'Kasir',
                'deskripsi' => 'Kasir operasional'
            ],
            [
                'nama_role' => 'Gudang',
                'deskripsi' => 'Pengelola stok'
            ],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['nama_role' => $role['nama_role']],
                $role
            );
        }
    }
}
