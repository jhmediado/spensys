<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSubjectAssignment extends Model
{
    protected $fillable = [
        'student_id',
        'assigned_subject_id',
        'employee_id',
        'academic_year_id',
        'semester',
        'grade_level',
        'q1',
        'q2',
        'q3',
        'q4',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function assignedSubject()
    {
        return $this->belongsTo(AssignedSubject::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function subject()
    {
        return $this->belongsTo(\App\Models\AssignedSubject::class, 'assigned_subject_id');
    }

    public function employee()
    {
        return $this->belongsTo(\App\Models\Employee::class);
    }

    public function section()
    {
        return $this->belongsToMany(Section::class, 'student_section_assignments', 'student_id', 'section_id')
            ->withPivot(['academic_year_id', 'semester'])
            ->withTimestamps();
    }
}
