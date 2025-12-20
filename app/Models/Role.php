<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model


{
    use SoftDeletes;

     protected $fillable = [
        'name',
        'guard_name',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
