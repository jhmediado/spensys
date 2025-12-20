<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherSubjects extends Model
{

    protected $table = 'teacher_subject';
    protected $fillable = [
        'employee_id',
        'subject_id',
        'academic_year_id',
        'semester'
    ];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
