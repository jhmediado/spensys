<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Traits\BelongsToAcademicYear;

class Cluster extends Model
{
    use BelongsToAcademicYear;
    protected $table = 'cluster';

    protected $fillable = [
        'name',
        'is_active',
        'academic_year_id',
        'track_id',
    ];

    public function electives()
    {
        return $this->hasMany(Elective::class);
    }

 public function students()
{
    return $this->hasManyThrough(
        \App\Models\Student::class,
        \App\Models\StudentEnrollment::class,
        'cluster_id',   // FK on student_enrollments
        'id',           // FK on students
        'id',           // Local key on clusters
        'student_id'    // Local key on student_enrollments
    );
}

    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    public function assignedSubjects()
    {
        return $this->hasMany(AssignedSubject::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
    public function track()
    {
        return $this->belongsTo(Track::class);
    }

    public function scopeActiveForAcademicYear(Builder $query, $academicYearId)
    {
        return $query
            // ->where('is_active', true)
            ->where('academic_year_id', $academicYearId);
    }
    public function studentEnrollments()
    {
        return $this->hasMany(StudentEnrollment::class, 'cluster_id');
    }
    public function gradeLevels()
    {
        return $this->hasMany(ClusterGradeLevel::class);
    }

    // helper
    public function hasGrade(int $grade): bool
    {
        return $this->gradeLevels->contains('grade_level', $grade);
    }
    
    //helper for active cluster
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }   
}
