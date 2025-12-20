<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Elective extends Model
{
    protected $fillable = [
        'name',
        'track_id',
        'cluster_id', // Foreign key to Track
        'academic_year_id',
        'pre_requisite', // Optional, can be null if no pre-requisite
    ];

    public function track()
    {
        return $this->belongsTo(Track::class);
    }

    public function cluster()
    {
        return $this->belongsTo(Cluster::class);
    }


    public function prerequisites()
    {
        return $this->belongsToMany(
            Elective::class,
            'elective_prerequisite',
            'elective_id',
            'prerequisite_id'
        );
    }

    public function assignedSubjects()
    {
        return $this->morphMany(AssignedSubject::class, 'subject');
    }

    public function academicYear(){
        return $this->belongsTo(AcademicYear::class);
    }

    

    public function isPrerequisiteFor()
    {
        return $this->belongsToMany(
            Elective::class,
            'elective_prerequisite',
            'prerequisite_id',
            'elective_id'
        );
    }
}
