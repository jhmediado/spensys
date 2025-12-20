<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClusterGradeLevel extends Model
{
    protected $fillable = ['cluster_id', 'grade_level'];

    public function cluster()
    {
        return $this->belongsTo(Cluster::class);
    }
}
