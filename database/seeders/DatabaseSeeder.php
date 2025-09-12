<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Driver;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1 Admin User
        User::create([
            'first_name' => 'System',
            'last_name'  => 'Administrator',
            'email'      => 'admin123@gmail.com',
            'password'   => Hash::make('admin123'),
            'role'       => 'Admin',
        ]);

        // 1 Driver (separate from User)
        Driver::create([
            'first_name'         => 'Juan',
            'last_name'          => 'Dela Cruz',
            'email'              => 'driver@gmail.com',
            'password'           => Hash::make('driver123'),
            'contact_num'        => '09171234567',
            'address'            => 'Science City of Muñoz, Nueva Ecija',
            'position'           => 'Driver I',
            'official_station'   => 'Motor Pool Section',
            'license_type'       => 'professional',
            'employment_status'  => 'Permanent',
            'availability_status'=> 'Available',
        ]);
    }
}
