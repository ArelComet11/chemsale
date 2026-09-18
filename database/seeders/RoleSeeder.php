<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'produk.lihat', 'produk.kelola',
            'kategori.lihat', 'kategori.kelola',
            'customer.lihat', 'customer.kelola',
            'supplier.lihat', 'supplier.kelola',
            'purchase_order.lihat', 'purchase_order.kelola',
            'transaksi.lihat', 'transaksi.kelola',
            'laporan.lihat',
            'dashboard.lihat',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions($permissions); // admin: akses penuh

        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $staff->syncPermissions([
            'produk.lihat', 'produk.kelola',
            'kategori.lihat',
            'customer.lihat',
            'supplier.lihat', 'supplier.kelola',
            'purchase_order.lihat', 'purchase_order.kelola',
            'transaksi.lihat', 'transaksi.kelola',
            'dashboard.lihat',
        ]);

        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        // Guard 'api' juga dibuat karena Flutter memakai Sanctum dengan guard default,
        // tapi bila nanti perlu policy khusus API, role ini sudah tersedia.
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'api']);
        Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'api']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'api']);
    }
}
