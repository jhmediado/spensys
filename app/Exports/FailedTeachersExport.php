<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FailedTeachersExport implements FromCollection, WithHeadings
{
    protected $failedRows;

    public function __construct($failedRows)
    {
        $this->failedRows = $failedRows;
    }

    public function collection()
    {
        return collect($this->failedRows);
    }

    public function headings(): array
    {
        return [
            'employee_code',
            'first_name',
            'middle_name',
            'last_name',
            'suffix',
            'email',
            'errors'
            // Add more columns here if needed
        ];
    }
}
