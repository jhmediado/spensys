<?php

return [
    'core_year' => '160',
    'core_sem' => '80',
    'academic_electives' => '80',
    'grade_11_techpro_electives_sem' => '160',
    'grade_11_techpro_electives_year' => '320',
    'grade_12_techpro_electives_year' => '320',
    'grade_12_techpro_electives_sem' => '160',
    'core_hours_per_day' => '1',

];



/*
Academic Grade 11 Weekly Load Calculation
5 Core Subjects × 160 hrs = 800 hrs
$coreSubjectHoursPerWeek = (5 * 160) / 40; // 800 / 40 = 20 hrs/week

Electives: recommended to take 4 or 5 in G11 to distribute load
$electivesTaken = 4; // or 5
$academicElectiveHoursPerWeek = ($electivesTaken * 80) / 20; // 80 hrs/subject ÷ 20 weeks = 4 hrs/week per subject

Total Weekly Load
$totalWeeklyHours = $coreSubjectHoursPerWeek + $academicElectiveHoursPerWeek; // e.g. 20 + 16 = 36 hrs/week

Validation
if ($totalWeeklyHours > 30) {
    throw new Exception("Grade 11 Academic: Overload. Spread electives across semesters.");
}

Academic Grade 12 Weekly Load Calculation
No more core subjects in Grade 12
$coreSubjectHoursPerWeek = 0;

Remaining electives (e.g., if 5 taken in G11, 4 remaining in G12)
$electivesTaken = 5; // adjust based on remaining electives
$academicElectiveHoursPerWeek = ($electivesTaken * 80) / 20; // 4 hrs/week per elective

Optional: Field Experience (e.g., 160 hrs or 320 hrs)
$fieldExperienceHours = 160; // or 320
$fieldExperienceWeeks = 10; // if done in one quarter
$fieldExperienceHoursPerWeek = $fieldExperienceHours / $fieldExperienceWeeks;

Total
$totalWeeklyHours = $academicElectiveHoursPerWeek + $fieldExperienceHoursPerWeek;

Validation
if ($totalWeeklyHours > 30) {
    throw new Exception("Grade 12 Academic: Overload. Adjust electives or Field Experience.");
}


TechPro Grade 11 Weekly Load Calculation
Core Subjects
$coreSubjectHoursPerWeek = (5 * 160) / 40; // 20 hrs/week

Electives: Usually 1 TechPro elective in G11
$techProElectivesTaken = 1;
$techProElectiveHoursPerWeek = (320 * $techProElectivesTaken) / 40; // 8 hrs/week

Total
$totalWeeklyHours = $coreSubjectHoursPerWeek + $techProElectiveHoursPerWeek; // 20 + 8 = 28 hrs/week

Validation
if ($totalWeeklyHours > 30) {
    throw new Exception("Grade 11 TechPro: Overload. Do not load more than 1 elective.");
}

TechPro Grade 12 Weekly Load Calculation
Core already completed
$coreSubjectHoursPerWeek = 0;

1 remaining TechPro elective
$techProElectivesTaken = 1;
$techProElectiveHoursPerWeek = (320 * $techProElectivesTaken) / 20; // = 16 hrs/week (if done in 1 sem)

Work Immersion: required 320–640 hrs
$immersionHours = 320; // minimum
$immersionWeeks = 8; // spread or full-time
$immersionHoursPerWeek = $immersionHours / $immersionWeeks;

Total
$totalWeeklyHours = $techProElectiveHoursPerWeek + $immersionHoursPerWeek;

Validation
if ($immersionHoursPerWeek >= 40) {
    Full-time immersion: skip other subjects during this period
    $totalWeeklyHours = $immersionHoursPerWeek;
} elseif ($totalWeeklyHours > 30) {
    throw new Exception("Grade 12 TechPro: Overload. Adjust elective or immersion schedule.");
}

*/
