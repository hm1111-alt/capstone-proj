<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItinerarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tbl_itineraries')->insert([
            [
                'name' => 'Juan Dela Cruz',
                'position' => 'Driver',
                'official_station' => 'CLSU Motorpool Office',
                'purpose_of_travel' => 'Transport officials to regional meeting',
                'date' => '2025-09-01',
                'destination' => 'Department of Agriculture, Quezon City',
                'departure_time' => '07:00:00',
                'means_of_transportation' => 'Toyota Hiace',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Maria Santos',
                'position' => 'Administrative Officer',
                'official_station' => 'CLSU Registrar\'s Office',
                'purpose_of_travel' => 'Submission of official documents',
                'date' => '2025-09-05',
                'destination' => 'CHED Regional Office, Pampanga',
                'departure_time' => '08:30:00',
                'means_of_transportation' => 'Mitsubishi Adventure',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Roberto Reyes',
                'position' => 'Research Assistant',
                'official_station' => 'CLSU Research Office',
                'purpose_of_travel' => 'Field data collection for research project',
                'date' => '2025-09-10',
                'destination' => 'Science City of Muñoz, Nueva Ecija',
                'departure_time' => '06:00:00',
                'means_of_transportation' => 'Isuzu Elf Truck',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
