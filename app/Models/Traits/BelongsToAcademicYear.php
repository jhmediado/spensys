<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use App\Helpers\Academic;

trait BelongsToAcademicYear
{
    public static function bootBelongsToAcademicYear()
    {
        // Auto-assign academic_year_id when creating
        static::creating(function ($model) {
            if (!$model->academic_year_id && Academic::id()) {
                $model->academic_year_id = Academic::id();
            }
        });

        // Always scope queries to the current academic year
        static::addGlobalScope('academic_year', function (Builder $builder) {
            if ($yearId = Academic::id()) {
                $builder->where(
                    $builder->getModel()->getTable() . '.academic_year_id',
                    $yearId
                );
            }
        });
    }

    public function academicYear()
    {
        return $this->belongsTo(\App\Models\AcademicYear::class);
    }
}