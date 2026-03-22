<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        // User::factory(10)->create();
        DB::table('users')->insert([
            'user_id'  => 1, 
            'name'     => 'System Admin',
            'username' => 'admin',
            'email'    => 'admin@erms.com',
            'password' => Hash::make('password'),
            'access_id' => 1,
        ]);

        $this->call([
            LibClassificationSeeder::class,
            LibRecordSeriesSeeder::class,
            AccessSeeder::class,
            RegionSeeder::class,
            OfficeSeeder::class,
        ]);

        Schema::enableForeignKeyConstraints();
    }
}
