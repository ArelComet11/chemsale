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
        $admin = User::firstOrCreate(
            ['email' => 'admin@chemsale.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081200000001',
            ]
        );
        $admin->assignRole('admin');

        $staff = User::firstOrCreate(
            ['email' => 'staff@chemsale.test'],
            [
                'name' => 'Staff Gudang',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '081200000002',
            ]
        );
        $staff->assignRole('staff');

        $customerUser = User::firstOrCreate(
            ['email' => 'customer@chemsale.test'],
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
