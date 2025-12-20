<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FailedStudentsExport implements FromCollection, WithHeadings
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
            'enrollment_number',
            'lrn',
            'first_name',
            'middle_name',
            'last_name',
            'suffix',
            'email',
            'strand',
            'errors',
             

            // Add more columns here if your import includes more fields in each row
        ];
    }
}
