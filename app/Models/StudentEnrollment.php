<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentEnrollment extends Model
{
    use HasFactory;

    // 🔹 Make sure the correct table is set
    protected $table = 'student_enrollments';

    // 🔹 Allow mass assignment for these fields
    protected $fillable = [
        'student_id',
        'academic_year_id',
        'grade_level',
        'track_id',
        'cluster_id',
        'enrollment_number',
        'learner_status',
        'is_enrolled',
        'rank',
    ];

    // 🔹 Define relationships if needed
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function track()
    {
        return $this->belongsTo(Track::class);
    }

    public function cluster()
    {
        return $this->belongsTo(Cluster::class);
    }

    // public function enrollment()
    // {
    //     return $this->hasMany(StudentEnrollment::class);
    // }

    public function studentSubjectAssignments()
    {
        return $this->hasMany(StudentSubjectAssignment::class);
    }
}
