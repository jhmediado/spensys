<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentParent extends Model
{

    use SoftDeletes;

    protected $fillable = [
        'fa_full_name',
        'fa_contact_num',
        'fa_occupation',
        'ma_maiden_name',
        'ma_contact_number',
        'ma_occupation',
        'guardian',
        'relationship_w_guardian',
        'guardian_contact_num',
        'student_id'
    ];
    
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
