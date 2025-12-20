<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'enrollment_number',
        'is_disabled',
        'is_4ps',
        'is_passed',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'LRN',
        'date_of_birth',
        'place_of_birth',
        'sex',
        'religion',
        'contact_number',
        'is_indigenous',
        'ip_ic',
        'house_address',
        'barangay',
        'province',
        'zipcode',
        'is_same_address',
        'strand_id',
        'learners_status',
        'jhs_average',
        'jhs_completion',
        'jhs_school_name',
        'jhs_type',
        'jhs_address',
        'jhs_last_school_year_attended',
        'jhs_school_id',
        'current_grade_level',
        'age',
        'academic_year_id',
        'track_id',
        'cluster_id',
        'city',
        'section_id',
        'profile_photo_url'
    ];


public function currentEnrollment()
    {
        $currentYear = AcademicYear::getCurrentAcademicYear();

        // If there’s a defined current academic year, filter by it
        return $this->hasOne(StudentEnrollment::class)
                    ->where('academic_year_id', $currentYear?->id);
    }
    
public function awards()
{
    return $this->hasMany(StudentAward::class);
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parents()
    {
        return $this->hasOne(StudentParent::class, 'student_id');
    }

    protected static function booted()
    {
        static::created(function ($student) {
            $student->parents()->create([]);
        });
    }

    public function requirements()
    {
        return $this->hasMany(StudentRequirement::class);
    }

    public function track()
    {
        return $this->belongsTo(Track::class);
    }

    public function section()
    {
        return $this->belongsToMany(Section::class, 'student_section_assignments')
            ->withPivot(['academic_year_id', 'semester']) // Access extra pivot columns
            ->withTimestamps();
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function cluster()
    {
        return $this->belongsTo(Cluster::class);
    }

    public function subjectAssignments()
    {
        return $this->hasMany(\App\Models\StudentSubjectAssignment::class, 'student_id');
    }

    public function sectionAssignments()
    {
        return $this->hasMany(\App\Models\StudentSectionAssignment::class, 'student_id', );
    }

    public function studentSubjectAssignments()
    {
        return $this->hasMany(\App\Models\StudentSubjectAssignment::class);
    }

    public function getFullNameAttribute()
    {
        return "{$this->last_name}, {$this->first_name}" .
            ($this->middle_name ? " {$this->middle_name}" : "") .
            ($this->suffix ? " {$this->suffix}" : "");
    }
    public function currentSectionAssignment()
    {
        return $this->hasOne(\App\Models\StudentSectionAssignment::class)->latestOfMany();
    }

    public function sections()
    {
        return $this->belongsToMany(Section::class, 'student_section_assignments')
            ->withPivot(['academic_year_id', 'semester'])
            ->withTimestamps();
    }

    // 🔹 A student has many subject assignments (grades)
    public function subjects()
    {
        return $this->hasMany(StudentSubjectAssignment::class);
    }

    public function enrollments()
    {
        return $this->hasMany(StudentEnrollment::class);
    }
}