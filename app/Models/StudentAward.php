<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAward extends Model
{
    protected $fillable = [
        'student_id', 'academic_year_id', 'title', 'description', 'type'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
