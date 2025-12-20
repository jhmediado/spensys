<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SectionSubject extends Model
{
    protected $fillable = [
        'section_id',
        'assigned_subject_id',
        'employee_id',
        'academic_year_id',
        'semester',
        'grade_level',
    ];

    // RELATIONSHIPS

    public function section()
    {
        return $this->belongsTo(Section::class);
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

    // Example: Get underlying subject (morph), delegated through assigned_subjects
    // public function subject()
    // {
    //     return $this->assignedSubject ? $this->assignedSubject->subject() : null;
    // }
    public function subject()
    {
        return $this->belongsTo(AssignedSubject::class, 'assigned_subject_id');
    }

    public function schedules()
    {
        return $this->hasMany(SectionSubjectSchedule::class);
    }

    public function studentAssignments()
    {
        return $this->hasMany(\App\Models\StudentSubjectAssignment::class, 'assigned_subject_id', 'assigned_subject_id')
            ->where('academic_year_id', $this->academic_year_id)
            ->where('semester', $this->semester);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function scopeElectives($query)
    {
        return $query->whereHas('assignedSubject', function ($q) {
            $q->where('subject_type', 'elective');
        });
    }
}
