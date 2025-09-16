<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DesignationsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('designations')->insert([
            ['designation_name' => 'ICT Coordinator'],
            ['designation_name' => 'School Paper Adviser'],
            ['designation_name' => 'SELG Adviser'],
            ['designation_name' => 'ELLN Coordinator-Primary'],
            ['designation_name' => 'ELLN Coordinator-Intermediate'],
            ['designation_name' => 'Math Coordinator - Primary'],
            ['designation_name' => 'Math Coordinator - Intermediate'],
        ]);
    }
}
