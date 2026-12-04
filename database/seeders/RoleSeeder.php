<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'produk.lihat', 'produk.kelola',
            'kategori.lihat', 'kategori.kelola',
            'customer.lihat', 'customer.kelola',
            'supplier.lihat', 'supplier.kelola',
            'purchase_order.lihat', 'purchase_order.kelola',
            'transaksi.lihat', 'transaksi.kelola',
            'pembayaran.lihat',
            'laporan.lihat',
            'berita.lihat', 'berita.kelola',
            'toko.lihat', 'toko.kelola',
            'user.lihat', 'user.kelola',
            'dashboard.lihat',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions($permissions);

        $staff = Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'web']);
        $staff->syncPermissions([
            'dashboard.lihat',
            'produk.lihat', 'produk.kelola',
            'kategori.lihat',
            'customer.lihat',
            'supplier.lihat', 'supplier.kelola',
            'purchase_order.lihat', 'purchase_order.kelola',
            'transaksi.lihat', 'transaksi.kelola',
            'pembayaran.lihat',
            'berita.lihat',
            'laporan.lihat',
        ]);

        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'api']);
        Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'api']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'api']);
    }
}
