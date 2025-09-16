<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesSeeder extends Seeder
{
    public function run()
    {
        // List of categories to insert into the database
        $categories = [
            'Appointment Form',
            'Assumption to Duty',
            'Oath of Office',
            'Personal Data Sheet',
            'Position Description Form',
            'Eligibilities',
            'Designation Orders',
            'Appointment (Form 33)',
            'CSC Eligibility',
            'Certificate of Eligibility',
            'Designation Orders, if applicable',
            'Statement of Assets, Liabilities and Net worth',
            'Notices of Salary Adjustments/Step Increments',
            'Medical Certificate (CSC Form 211)',
            'NBI Clearance',
            'School Diplomas and Transcript of Records',
            'Marriage Contract/Certificate',
            'Certificate of Leave Balances (for transferees)',
            'Clearance from Property and Money Accountabilities (for Transferees)',
            'Commendations, Certificates of Achievement, Awards, etc.',
            'Disciplinary Action Documents (if any)',
            'Contract of Service (if applicable)',
            'SPECIAL ORDER FOR TRANSFER/RESIGN/AWOL/DECEASED',
            'APPROVED RETIREMENT',
            'APPROVED CLEARANCE',
            'SERVICE RECORD',
        ];

        // Insert each category into the database
        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'name' => $category
            ]);
        }
    }
}
