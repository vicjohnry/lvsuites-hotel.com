<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('positions')->insert([
            ['position_name' => 'Teacher 1'],
            ['position_name' => 'Teacher 2'],
            ['position_name' => 'Teacher 3'],
            ['position_name' => 'Master Teacher 1'],
            ['position_name' => 'Master Teacher 3'],
            ['position_name' => 'Principal 1'],
            ['position_name' => 'Principal 2'],
            ['position_name' => 'Admin Aide 1'],
            ['position_name' => 'Admin Officer 1'],
            ['position_name' => 'Admin Officer 2'],
            ['position_name' => 'Project Development Officer 1'],
            ['position_name' => 'Disbursing Officer 1'],
            ['position_name' => 'Disbursing Officer 2'],
            ['position_name' => 'Book Keeper'],
        ]);
    }
}
