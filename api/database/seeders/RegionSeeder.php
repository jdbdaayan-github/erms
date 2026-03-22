<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $regions = [
            [
                'region_id' => 1,
                'region_code' => 'MO',
                'region_name' => 'Main Office',
            ],
            [
                'region_id' => 2,
                'region_code' => 'NCR',
                'region_name' => 'National Capital Region',
            ],
            [
                'region_id' => 3,
                'region_code' => 'CAR',
                'region_name' => 'Cordillera Administrative Region',
            ],
            [
                'region_id' => 4,
                'region_code' => 'Region I',
                'region_name' => 'Ilocos Region',
            ],
            [
                'region_id' => 5,
                'region_code' => 'Region II',
                'region_name' => 'Cagayan Valley',
            ],
            [
                'region_id' => 6,
                'region_code' => 'Region III',
                'region_name' => 'Central Luzon',
            ],
            [
                'region_id' => 7,
                'region_code' => 'Region IV-A',
                'region_name' => 'CALABARZON',
            ],
            [
                'region_id' => 8,
                'region_code' => 'MIMAROPA',
                'region_name' => 'Southwestern Tagalog Region',
            ],
            [
                'region_id' => 9,
                'region_code' => 'Region V',
                'region_name' => 'Bicol Region',
            ],
            [
                'region_id' => 10,
                'region_code' => 'Region VI',
                'region_name' => 'Western Visayas',
            ],
            [
                'region_id' => 11,
                'region_code' => 'Region VII',
                'region_name' => 'Central Visayas',
            ],
            [
                'region_id' => 12,
                'region_code' => 'Region VIII',
                'region_name' => 'Eastern Visayas',
            ],
            [
                'region_id' => 13,
                'region_code' => 'Region IX',
                'region_name' => 'Zamboanga Peninsula',
            ],
            [
                'region_id' => 14,
                'region_code' => 'Region X',
                'region_name' => 'Northern Mindanao',
            ],
            [
                'region_id' => 15,
                'region_code' => 'Region XI',
                'region_name' => 'Davao Region',
            ],
            [
                'region_id' => 16,
                'region_code' => 'Region XII',
                'region_name' => 'SOCCSKSARGEN',
            ],
            [
                'region_id' => 17,
                'region_code' => 'Region XIII',
                'region_name' => 'Caraga',
            ],
            [
                'region_id' => 18,
                'region_code' => 'BARMM',
                'region_name' => 'Bangsamoro Autonomous Region in Muslim Mindanao',
            ],
        ];

        // Add timestamps and default boolean values to each record
        $regions = array_map(function ($region) use ($now) {
            return array_merge($region, [
                'created_by' => null, // Assuming no user context during seeding
                'updated_by' => null,
                'deleted'    => false,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }, $regions);

        DB::table('regions')->insert($regions);
    }
}
