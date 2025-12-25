<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $owner  = Role::where('nama_role', 'Owner')->first();
        $kasir  = Role::where('nama_role', 'Kasir')->first();
        $gudang = Role::where('nama_role', 'Gudang')->first();

        // OWNER → semua permission
        $allPermissions = Permission::all();
        foreach ($allPermissions as $permission) {
            DB::table('role_permissions')->insertOrIgnore([
                'role_id' => $owner->id,
                'permission_id' => $permission->id,
            ]);
        }

        // KASIR → penjualan saja
        $kasirPermissions = [
            'penjualan.lihat',
            'penjualan.input',
        ];

        foreach ($kasirPermissions as $code) {
            $perm = Permission::where('kode_permission', $code)->first();
            DB::table('role_permissions')->insertOrIgnore([
                'role_id' => $kasir->id,
                'permission_id' => $perm->id,
            ]);
        }

        // GUDANG → produk & pembelian
        $gudangPermissions = [
            'produk.lihat',
            'produk.tambah',
            'produk.edit',
            'pembelian.lihat',
            'pembelian.input',
        ];

        foreach ($gudangPermissions as $code) {
            $perm = Permission::where('kode_permission', $code)->first();
            DB::table('role_permissions')->insertOrIgnore([
                'role_id' => $gudang->id,
                'permission_id' => $perm->id,
            ]);
        }
    }
}
