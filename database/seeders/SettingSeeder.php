<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SettingSeeder extends Seeder
{
    public function run()
    {
        Setting::updateOrCreate(
            ['id' => 1],
            [
                'admission_start' => Carbon::now()->subDays(1),
                'admission_end' => Carbon::now()->addMonths(6),
            ]
        );
    }
}