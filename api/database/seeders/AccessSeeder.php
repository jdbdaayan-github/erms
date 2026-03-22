<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Get the first user to act as the creator 
        // (Ensure you have a UserSeeder or users in the DB first)
        $adminUser = DB::table('users')->first();
        
        if (!$adminUser) {
            $this->command->error('No users found. Please seed users table before running AccessSeeder.');
            return;
        }

        $accesses = [
            [
                'access_name' => 'Administrator',
                'access_desc' => 'Full system access, including user management and system configuration.',
                'created_by'  => $adminUser->user_id,
                'updated_by'  => $adminUser->user_id,
                'deleted'     => false,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'access_name' => 'Records Officer',
                'access_desc' => 'Can manage, archive, and dispose of official records.',
                'created_by'  => $adminUser->user_id,
                'updated_by'  => null,
                'deleted'     => false,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'access_name' => 'Standard User',
                'access_desc' => 'General access for viewing and submitting documents.',
                'created_by'  => $adminUser->user_id,
                'updated_by'  => null,
                'deleted'     => false,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ];

        foreach ($accesses as $access) {
            DB::table('accesses')->updateOrInsert(
                ['access_name' => $access['access_name']], // Unique check
                $access
            );
        }
    }
}
