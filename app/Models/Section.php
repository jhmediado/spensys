<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToAcademicYear;
class Section extends Model
{

    // use BelongsToAcademicYear;
    
    protected $fillable = [
        'name',
        'cluster_id',
        'grade_level',
        'academic_year_id',
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_section_assignments')
            ->withPivot(['academic_year_id', 'semester'])
            ->withTimestamps();
    }

    public function strand()
    {
        return $this->belongsTo(Track::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function cluster()
    {
        return $this->belongsTo(Cluster::class);
    }

    public function studentAssignments()
    {
        return $this->hasMany(StudentSectionAssignment::class);
    }

    public function subjectAssignments()
    {
        return $this->hasMany(StudentSubjectAssignment::class);
    }

    public function adviser()
    {
        return $this->belongsTo(\App\Models\Employee::class, 'adviser_id');
    }

  public function subjects()
{
    return $this->hasMany(SectionSubject::class);
}
}
