<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $currentAcademicYearId = \App\Models\AcademicYear::where('is_active', 1)->value('id');

        return DB::table('student_enrollments as se')
            ->join('students as s', 's.id', '=', 'se.student_id')
            ->leftJoin('track as t', 't.id', '=', 'se.track_id')
            ->leftJoin('cluster as c', 'c.id', '=', 'se.cluster_id')
            ->leftJoin('student_section_assignments as ssa', function ($join) use ($currentAcademicYearId) {
                $join->on('ssa.student_enrollment_id', '=', 'se.id')
                    ->where('ssa.academic_year_id', '=', $currentAcademicYearId);
            })
            ->leftJoin('sections as sec', 'ssa.section_id', '=', 'sec.id')
            ->where('se.academic_year_id', $currentAcademicYearId)
            ->where('se.is_enrolled', 1)
            ->select(
                's.LRN',
                DB::raw("CONCAT(s.last_name, ', ', s.first_name, ' ', COALESCE(s.middle_name, '')) as full_name"),
                'se.grade_level',
                't.name as track',
                'c.name as strand',
                'sec.name as section'
            )
            ->orderBy('se.grade_level')
            ->orderBy('t.name')
            ->orderBy('c.name')
            ->orderBy('sec.name')
            ->get();
    }

    public function headings(): array
    {
        return ['LRN', 'Full Name', 'Grade Level', 'Track', 'Strand', 'Section'];
    }
}