<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat tim
        $teams = [
            [
                'name' => 'Tim JDIH Pusat',
                'description' => 'Tim pengelola JDIH tingkat pusat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tim JDIH Daerah',
                'description' => 'Tim pengelola JDIH tingkat daerah',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tim Admin',
                'description' => 'Tim administrator sistem',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('teams')->insert($teams);

        // Update user pertama (admin) ke tim admin
        DB::table('users')
            ->where('id', 1)
            ->update(['tim_id' => 3]); // Tim Admin

        // Update user lain ke tim JDIH Pusat
        DB::table('users')
            ->where('id', '>', 1)
            ->update(['tim_id' => 1]); // Tim JDIH Pusat
    }
} 