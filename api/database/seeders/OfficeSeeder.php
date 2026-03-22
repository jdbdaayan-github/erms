<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OfficeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $offices = [
            // --- MAIN OFFICE DEPARTMENTS (Region ID: 1) ---
            ['office_id' => 1, 'office_code' => 'MO-ORD', 'office_name' => 'Office of the Regional Director', 'region_id' => 1],
            ['office_id' => 2, 'office_code' => 'MO-HR', 'office_name' => 'Human Resource Management Division', 'region_id' => 1],
            ['office_id' => 3, 'office_code' => 'MO-FIN', 'office_name' => 'Finance and Administrative Division', 'region_id' => 1],
            ['office_id' => 4, 'office_code' => 'MO-IT', 'office_name' => 'Information Technology Department', 'region_id' => 1],
            ['office_id' => 5, 'office_code' => 'MO-LEG', 'office_name' => 'Legal Affairs Division', 'region_id' => 1],

            // --- NCR (Region ID: 2) ---
            ['office_id' => 6, 'office_code' => 'NCR-MNL', 'office_name' => 'Manila District Office', 'region_id' => 2],
            ['office_id' => 7, 'office_code' => 'NCR-QC', 'office_name' => 'Quezon City Branch Office', 'region_id' => 2],
            ['office_id' => 8, 'office_code' => 'NCR-MAK', 'office_name' => 'Makati Satellite Office', 'region_id' => 2],

            // --- CAR (Region ID: 3) ---
            ['office_id' => 9, 'office_code' => 'CAR-BAG', 'office_name' => 'Baguio City Field Office', 'region_id' => 3],
            ['office_id' => 10, 'office_code' => 'CAR-BEN', 'office_name' => 'Benguet Provincial Office', 'region_id' => 3],

            // --- Region I (Region ID: 4) ---
            ['office_id' => 11, 'office_code' => 'R1-LAO', 'office_name' => 'Laoag District Office', 'region_id' => 4],
            ['office_id' => 12, 'office_code' => 'R1-DAG', 'office_name' => 'Dagupan Extension Office', 'region_id' => 4],

            // --- Region II (Region ID: 5) ---
            ['office_id' => 13, 'office_code' => 'R2-TUG', 'office_name' => 'Tuguegarao Regional Branch', 'region_id' => 5],

            // --- Region III (Region ID: 6) ---
            ['office_id' => 14, 'office_code' => 'R3-SFP', 'office_name' => 'San Fernando Pampanga Office', 'region_id' => 6],
            ['office_id' => 15, 'office_code' => 'R3-TAR', 'office_name' => 'Tarlac Field Office', 'region_id' => 6],

            // --- Region IV-A CALABARZON (Region ID: 7) ---
            ['office_id' => 16, 'office_code' => 'R4A-CAL', 'office_name' => 'Calamba Regional Office', 'region_id' => 7],
            ['office_id' => 17, 'office_code' => 'R4A-BAT', 'office_name' => 'Batangas City Branch', 'region_id' => 7],
            ['office_id' => 18, 'office_code' => 'R4A-LUC', 'office_name' => 'Lucena District Office', 'region_id' => 7],

            // --- Region IV-B MIMAROPA (Region ID: 8) ---
            ['office_id' => 19, 'office_code' => 'R4B-PUE', 'office_name' => 'Puerto Princesa Field Office', 'region_id' => 8],

            // --- Region V (Region ID: 9) ---
            ['office_id' => 20, 'office_code' => 'R5-LEG', 'office_name' => 'Legazpi District Office', 'region_id' => 9],
            ['office_id' => 21, 'office_code' => 'R5-NAG', 'office_name' => 'Naga Satellite Office', 'region_id' => 9],

            // --- Region VI (Region ID: 10) ---
            ['office_id' => 22, 'office_code' => 'R6-ILO', 'office_name' => 'Iloilo Regional Branch', 'region_id' => 10],
            ['office_id' => 23, 'office_code' => 'R6-BAC', 'office_name' => 'Bacolod Field Office', 'region_id' => 10],

            // --- Region VII (Region ID: 11) ---
            ['office_id' => 24, 'office_code' => 'R7-CEB', 'office_name' => 'Cebu Central Office', 'region_id' => 11],
            ['office_id' => 25, 'office_code' => 'R7-DUM', 'office_name' => 'Dumaguete Extension Office', 'region_id' => 11],

            // --- Region VIII (Region ID: 12) ---
            ['office_id' => 26, 'office_code' => 'R8-TAC', 'office_name' => 'Tacloban District Office', 'region_id' => 12],

            // --- Region IX (Region ID: 13) ---
            ['office_id' => 27, 'office_code' => 'R9-ZAM', 'office_name' => 'Zamboanga City Field Office', 'region_id' => 13],

            // --- Region X (Region ID: 14) ---
            ['office_id' => 28, 'office_code' => 'R10-CDO', 'office_name' => 'Cagayan de Oro Branch', 'region_id' => 14],

            // --- Region XI (Region ID: 15) ---
            ['office_id' => 29, 'office_code' => 'R11-DAV', 'office_name' => 'Davao Regional Office', 'region_id' => 15],
            ['office_id' => 30, 'office_code' => 'R11-TAG', 'office_name' => 'Tagum Satellite Office', 'region_id' => 15],

            // --- Region XII (Region ID: 16) ---
            ['office_id' => 31, 'office_code' => 'R12-GEN', 'office_name' => 'General Santos Field Office', 'region_id' => 16],

            // --- Region XIII Caraga (Region ID: 17) ---
            ['office_id' => 32, 'office_code' => 'R13-BUT', 'office_name' => 'Butuan District Office', 'region_id' => 17],

            // --- BARMM (Region ID: 18) ---
            ['office_id' => 33, 'office_code' => 'BARMM-COT', 'office_name' => 'Cotabato Regional Branch', 'region_id' => 18],
        ];

        // Loop para lagyan ng default values at timestamps yung bawat entry para iwas redundant typing
        $offices = array_map(function ($office) use ($now) {
            return array_merge($office, [
                'created_by' => null,
                'updated_by' => null,
                'deleted'    => false,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }, $offices);

        // Insert lahat sa database
        DB::table('offices')->insert($offices);
    }
}
