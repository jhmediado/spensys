<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSectionAssignment extends Model
{
    protected $fillable = [
        'student_id',
        'section_id',
        'academic_year_id',
        'semester',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }
}
