<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SectionSubjectSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_subject_id',
        'day_of_week',
        'start_time',
        'end_time'

    ];

    // Relationship: This schedule belongs to an AssignedSubject
    public function assignedSubject()
    {
        return $this->belongsTo(AssignedSubject::class);
    }

    public function sectionSubject()
    {
        return $this->belongsTo(SectionSubject::class);
    }
}
