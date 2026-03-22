<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LibClassificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $classifications = [
            [
                'class_code'  => 'ADM',
                'class_name'  => 'Administrative Records',
                'class_desc'  => 'Records related to the daily administration, correspondence, and general operations of the organization.',
                'deleted'     => 'no', 
                'created_by'  => 1,    
                'modified_by' => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'class_code'  => 'LEG',
                'class_name'  => 'Legal Records',
                'class_desc'  => 'Contracts, agreements, litigation files, policies, and other legal documentation.',
                'deleted'     => 'no',
                'created_by'  => 1,
                'modified_by' => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'class_code'  => 'FIN',
                'class_name'  => 'Finance Records',
                'class_desc'  => 'Budgets, financial statements, invoices, receipts, and accounting records.',
                'deleted'     => 'no',
                'created_by'  => 1,
                'modified_by' => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'class_code'  => 'PER',
                'class_name'  => 'Personnel Records',
                'class_desc'  => 'Employee files, HR documents, performance reviews, training, and payroll records.',
                'deleted'     => 'no',
                'created_by'  => 1,
                'modified_by' => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        // Insert the array into the database
        DB::table('lib_classifications')->insert($classifications);
    }
}
