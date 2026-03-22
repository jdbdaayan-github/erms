<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LibRecordSeriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $series = [
            // --- ADMINISTRATIVE (class_id: 1) ---
            ['series_name' => 'General Correspondence 2026-A', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Office Orders 2026-B', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Memorandum Circulars', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Minutes of Management Meetings', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Special Orders (Personnel)', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Travel Orders - Local', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Travel Orders - Foreign', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Notice of Meetings', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Inward Transmittals', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Outward Transmittals', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Annual Accomplishment Reports', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Weekly Unit Reports', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Standard Operating Procedures', 'class_id' => 1, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],

            // --- LEGAL (class_id: 2) ---
            ['series_name' => 'Contracts of Service', 'class_id' => 2, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Memorandum of Agreement (MOA)', 'class_id' => 2, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Memorandum of Understanding (MOU)', 'class_id' => 2, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Legal Opinions - Internal', 'class_id' => 2, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Legal Opinions - External', 'class_id' => 2, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Case Folders - Administrative', 'class_id' => 2, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Case Folders - Civil', 'class_id' => 2, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Notarized Documents 2026', 'class_id' => 2, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Affidavits and Sworn Statements', 'class_id' => 2, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Board Resolutions - Approved', 'class_id' => 2, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Compliance Certificates', 'class_id' => 2, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Execution Writs', 'class_id' => 2, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],

            // --- FINANCE (class_id: 3) ---
            ['series_name' => 'Disbursement Vouchers - Maintenance', 'class_id' => 3, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Disbursement Vouchers - Capital Outlay', 'class_id' => 3, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Purchase Requests - Supplies', 'class_id' => 3, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Purchase Orders - Equipment', 'class_id' => 3, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Journal Entry Vouchers', 'class_id' => 3, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Bank Reconciliation Statements', 'class_id' => 3, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Cash Disbursement Journals', 'class_id' => 3, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'General Ledgers 2026', 'class_id' => 3, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Trial Balances - Monthly', 'class_id' => 3, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Financial Plan & Budget', 'class_id' => 3, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Tax Remittance Advices', 'class_id' => 3, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Petty Cash Liquidation', 'class_id' => 3, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],

            // --- PERSONNEL (class_id: 4) ---
            ['series_name' => '201 Files - Active Employees', 'class_id' => 4, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => '201 Files - Inactive/Resigned', 'class_id' => 4, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Plantilla of Personnel', 'class_id' => 4, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Service Records', 'class_id' => 4, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Leave Applications - Sick Leave', 'class_id' => 4, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Leave Applications - Vacation Leave', 'class_id' => 4, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Performance Evaluation Sheets', 'class_id' => 4, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Daily Time Records (DTR)', 'class_id' => 4, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Payroll Slips - Permanent', 'class_id' => 4, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Payroll Slips - Job Order', 'class_id' => 4, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Training & Seminar Certificates', 'class_id' => 4, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
            ['series_name' => 'Notice of Salary Adjustment', 'class_id' => 4, 'created_by' => 1, 'modified_by' => 1, 'deleted' => false, 'created_at' => $now, 'updated_at' => $now],
        ];

        // Insert sa database
        DB::table('lib_record_series')->insert($series);
    }
}