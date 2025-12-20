<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AcademicYear;

class CoreSubject extends Model
{
    protected $fillable = [
        'code',
        'title',
        'title_fil',
    ];

    public function assignedSubjects()
    {
        return $this->morphMany(AssignedSubject::class, 'subject');
    }

    protected static function booted()
    {
        static::deleting(function ($coreSubject) {
            $currentYear = AcademicYear::getCurrentAcademicYear();
            if ($currentYear) {
                \App\Models\AssignedSubject::where('subject_type', self::class)
                    ->where('subject_id', $coreSubject->id)
                    ->where('academic_year_id', $currentYear->id)
                    ->delete();
            }
        });
    }
}
