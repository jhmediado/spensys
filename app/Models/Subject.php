<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'code', 'description'];

    // public function teachers()
    // {
    //     return $this->belongsToMany(
    //         Employee::class,
    //         'teacher_subject',
    //         'subject_id',
    //         'employee_id'
    //     );
    // }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'teacher_subject');
    }
}
