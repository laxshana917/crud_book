<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    { {
            DB::table('members')->insert([

                ['name' => 'Patrick Foster', 'email' => 'patrick@example.com', 'phone' => '0711111151', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Layla Simmons', 'email' => 'layla@example.com', 'phone' => '0711111152', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Evan Patterson', 'email' => 'evan@example.com', 'phone' => '0711111153', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Stella Gray', 'email' => 'stella@example.com', 'phone' => '0711111154', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Owen Ramirez', 'email' => 'owen@example.com', 'phone' => '0711111155', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Mila Torres', 'email' => 'mila@example.com', 'phone' => '0711111156', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Dylan Flores', 'email' => 'dylan@example.com', 'phone' => '0711111157', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Eleanor Jenkins', 'email' => 'eleanor@example.com', 'phone' => '0711111158', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Gabriel Perry', 'email' => 'gabriel@example.com', 'phone' => '0711111159', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Lucy Powell', 'email' => 'lucy@example.com', 'phone' => '0711111160', 'created_at' => now(), 'updated_at' => now()]
            ]);
        }
    }
}
