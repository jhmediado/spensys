<?php

namespace App\Helpers;

use App\Models\AcademicYear;

class Academic
{
    public static function current(): ?AcademicYear
    {
        return AcademicYear::current();
    }

    public static function id(): ?int
    {
        return AcademicYear::current()?->id;
    }
}