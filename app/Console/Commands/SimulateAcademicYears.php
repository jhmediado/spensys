<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use App\Models\AcademicYear;

class SimulateAcademicYears extends Command
{
    // Command name + an optional date argument
    protected $signature = 'simulate:academic-years {--date=}';

    protected $description = 'Simulate academic year transitions at a given date';

    public function handle()
    {
        // Use provided date or current date
        $date = $this->option('date')
            ? Carbon::parse($this->option('date'))
            : Carbon::now();

        // Simulate "now" using Carbon
        Carbon::setTestNow($date);

        $this->info("📅 Simulation Date: " . $date->toDateString());

        $currentYear = AcademicYear::current();
        $activeQuarter = $currentYear ? $currentYear->getActiveQuarter() : null;

        $this->line("Academic Year: " . ($currentYear->year_label ?? 'None active'));
        $this->line("Active Quarter: " . ($activeQuarter ?? 'None active'));
        $this->line("Should Trigger Archiving? " . (AcademicYear::shouldTriggerArchiving($date) ? '✅ Yes' : '❌ No'));

        return 0;
    }
}