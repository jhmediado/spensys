<?php

namespace App\Models;

use App\Models\Traits\BelongsToAcademicYear;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AssignedSubject extends Model
{
    //  use BelongsToAcademicYear;
    protected $fillable = [
        'track_id',
        'cluster_id',
        'subject_id',
        'subject_type',
        'academic_year_id',
        'semester',
        'grade_level',
    ];

    public function track()
    {
        return $this->belongsTo(Track::class);
    }

    public function cluster()
    {
        return $this->belongsTo(Cluster::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function teachers()
    {
        return $this->belongsToMany(Employee::class, 'teacher_subject', 'assigned_subject_id', 'employee_id');
    }

    public function studentSubjectAssignments()
    {
        return $this->hasMany(StudentSubjectAssignment::class);
    }

    public function schedules()
    {
        return $this->hasMany(SectionSubjectSchedule::class);
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function employee()
    {
        return $this->belongsTo(\App\Models\Employee::class, 'employee_id');
    }

    public function sectionSubject()
    {
        return $this->hasOne(SectionSubject::class, 'assigned_subject_id');
    }

    public static function alreadyAssigned(array $data): bool
    {
        return self::where($data)->exists();
    }
}
