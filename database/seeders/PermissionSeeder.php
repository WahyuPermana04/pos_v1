<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // user management
            ['kode_permission' => 'user.lihat', 'deskripsi' => 'Lihat user'],
            ['kode_permission' => 'user.tambah', 'deskripsi' => 'Tambah user'],
            ['kode_permission' => 'user.edit', 'deskripsi' => 'Edit user'],

            // produk
            ['kode_permission' => 'produk.lihat', 'deskripsi' => 'Lihat produk'],
            ['kode_permission' => 'produk.tambah', 'deskripsi' => 'Tambah produk'],
            ['kode_permission' => 'produk.edit', 'deskripsi' => 'Edit produk'],

            // penjualan
            ['kode_permission' => 'penjualan.lihat', 'deskripsi' => 'Lihat penjualan'],
            ['kode_permission' => 'penjualan.input', 'deskripsi' => 'Input penjualan'],

            // pembelian
            ['kode_permission' => 'pembelian.lihat', 'deskripsi' => 'Lihat pembelian'],
            ['kode_permission' => 'pembelian.input', 'deskripsi' => 'Input pembelian'],

            // laporan
            ['kode_permission' => 'laporan.lihat', 'deskripsi' => 'Lihat laporan'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['kode_permission' => $permission['kode_permission']],
                $permission
            );
        }
    }
}
