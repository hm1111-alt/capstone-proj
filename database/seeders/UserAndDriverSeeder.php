<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Driver;

class UserAndDriverSeeder extends Seeder
{
    public function run()
    {
        // 👤 Admin account (users table)
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin User',
                'email'    => 'admin@example.com',
                'password' => Hash::make('password123'), // 🔑 default password
            ]
        );

        // 🚗 Driver account (drivers table)
       
        Driver::updateOrCreate(
    ['email' => 'driver@example.com'],
    [
        'first_name'          => 'Test',
        'last_name'           => 'Driver',
        'email'               => 'driver@example.com',
        'contact_num'         => '09171234567',
        'password'            => Hash::make('password123'),
        'address'             => 'Science City of Muñoz',
        'position'            => 'Driver',
        'official_station'    => 'CLSU',
        'license_type'        => 'Professional',
        'employment_status'   => 'Active',
        'availability_status' => 'Available',
    ]
);
    }
}
