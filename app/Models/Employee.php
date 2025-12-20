<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    // use SoftDeletes;

    public $fillable = [
        'employee_code',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'specialization',
        'cluster_id',
        'user_id', // Assuming this is the foreign key for the user
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'teacher_subject')
            ->withPivot('id');
    }

    public function assignedSubjects()
    {
        return $this->belongsToMany(AssignedSubject::class, 'teacher_subject', 'employee_id', 'assigned_subject_id');
    }

    public function studentSubjectAssignments()
    {
        return $this->hasMany(StudentSubjectAssignment::class, 'teacher_id');
    }

    public function advisedSections()
    {
        return $this->hasMany(\App\Models\Section::class, 'adviser_id');
    }
    public function sectionSubjects()
    {
        return $this->hasMany(SectionSubject::class, 'employee_id');
    }

    public function scopeTeachers($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->where('role_id', 2);
        });
    }


    public function advisorySections()
    {
        return $this->hasMany(\App\Models\Section::class, 'adviser_id');
    }

    public function cluster()
    {
        return $this->belongsTo(Cluster::class);
    }

    public function getTotalLoadAttribute()
    {
        // 1 per subject assignment
        $subjectLoad = $this->sectionSubjects()->count();

        // 1 per advisory class
        $advisoryLoad = $this->advisorySections()->count();

        return $subjectLoad + $advisoryLoad;
    }
}
