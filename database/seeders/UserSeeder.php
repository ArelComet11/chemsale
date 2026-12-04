<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun lama (@chemsale.test) dipakai bila sudah ada, agar seeder tidak membuat akun ganda.
        $admin = User::where('email', 'admin@chemsale.test')->first() ?? User::firstOrCreate(
            ['email' => 'admin@molecora.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081200000001',
            ]
        );
        $admin->assignRole('admin');

        // Akun lama (@chemsale.test) dipakai bila sudah ada, agar seeder tidak membuat akun ganda.
        $staff = User::where('email', 'staff@chemsale.test')->first() ?? User::firstOrCreate(
            ['email' => 'staff@molecora.test'],
            [
                'name' => 'Staff Gudang',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '081200000002',
            ]
        );
        $staff->assignRole('staff');

        // Akun lama (@chemsale.test) dipakai bila sudah ada, agar seeder tidak membuat akun ganda.
        $customerUser = User::where('email', 'customer@chemsale.test')->first() ?? User::firstOrCreate(
            ['email' => 'customer@molecora.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '081200000003',
                'address' => 'Jl. Industri Kimia No. 10, Medan',
            ]
        );
        $customerUser->assignRole('customer');

        Customer::firstOrCreate(
            ['user_id' => $customerUser->id],
            [
                'nama' => $customerUser->name,
                'email' => $customerUser->email,
                'telepon' => $customerUser->phone,
                'alamat' => $customerUser->address,
            ]
        );
    }
}
