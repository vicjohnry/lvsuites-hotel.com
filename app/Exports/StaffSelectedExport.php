<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StaffSelectedExport implements FromCollection, WithHeadings
{
    protected $fields;

    public function __construct(array $fields)
    {
        $this->fields = $fields;
    }

    /**
     * Return the collection of staff data to export.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Get the selected fields dynamically
        $staffQuery = User::query()->select($this->fields)
            ->whereHas('role', function ($query) {
                $query->where('role_name', 'staff');
            });

        return $staffQuery->get();
    }

    /**
     * Define the headings for the Excel export based on selected fields.
     *
     * @return array
     */
    public function headings(): array
    {
        $fieldHeadings = [
            'first_name' => 'First Name',
            'middle_name' => 'Middle Name',
            'last_name' => 'Last Name',
            'position' => 'Position',
            'contact_no' => 'Contact Number',
            'deped' => 'DepEd',
            'email' => 'Email',
            'sex' => 'Sex',
            'marital_status' => 'Marital Status',
            'religion' => 'Religion',
            'prc_number' => 'PRC Number',
            'prc_specialization' => 'PRC Specialization',
            'degree_finish' => 'Degree Finished',
            'employee_no' => 'Employee Number',
            'designation' => 'Designation',
            'fund_source' => 'Fund Source',
            'nature_of_appointment' => 'Nature of Appointment',
            'first_day_service' => 'First Day of Service',
            'original_station' => 'Original Station'
        ];

        // Filter and return the selected headings
        return array_intersect_key($fieldHeadings, array_flip($this->fields));
    }
}
