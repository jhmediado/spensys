<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class Track extends Model
{
    use HasFactory;

    protected $table = 'track';

    protected $fillable = [
        'name',
    ];


    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    public function electives()
    {
        return $this->hasMany(Elective::class);
    }

    public function assignedSubjects()
    {
        return $this->hasMany(AssignedSubject::class);
    }

    public function clusters()
    {
        return $this->hasMany(Cluster::class);
    }


}
