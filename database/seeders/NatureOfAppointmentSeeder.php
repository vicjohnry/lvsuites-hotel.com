<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NatureOfAppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('nature_of_appointment')->insert([
            ['nature_of_appointment' => 'COS'],
            ['nature_of_appointment' => 'Job Order'],
            ['nature_of_appointment' => 'Volunteer'],
            ['nature_of_appointment' => 'Permanent'],
        ]);
    }
}
