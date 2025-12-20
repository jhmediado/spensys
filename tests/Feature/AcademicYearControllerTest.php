<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\AcademicYear;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Support\Carbon;

class AcademicYearControllerTest extends TestCase
{
    use RefreshDatabase, WithoutMiddleware;


    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
    }
    // Helper for generating valid data
    private function validData($overrides = [])
    {
        $start = Carbon::now()->addMonths(6)->startOfMonth();
        $sem1_end = $start->copy()->addMonths(3);
        $sem2_start = $sem1_end->copy()->addDay();
        $sem2_end = $sem2_start->copy()->addMonths(3);

        return array_merge([
            'year_label'        => '2024-2025',
            'sem1_start_date'   => $start->toDateString(),
            'sem1_end_date'     => $sem1_end->toDateString(),
            'sem2_start_date'   => $sem2_start->toDateString(),
            'sem2_end_date'     => $sem2_end->toDateString(),
        ], $overrides);
    }

    /** @test */
    public function it_creates_an_academic_year_with_valid_data()
    {
        $response = $this->post(route('admin.academicyear.store'), $this->validData());
        $response->assertStatus(302); // Redirect on success
        $this->assertDatabaseHas('academic_years', [
            'year_label' => '2024-2025'
        ]);
    }

    /** @test */
    public function year_label_must_be_unique()
    {
        AcademicYear::create($this->validData());
        $response = $this->post(route('admin.academicyear.store'), $this->validData());

        $response->assertSessionHasErrors('year_label');
    }

    /** @test */
    public function year_label_format_is_enforced()
    {
        $badFormat = $this->validData(['year_label' => '2024/2025']);
        $response = $this->post(route('admin.academicyear.store'), $badFormat);
        $response->assertSessionHasErrors('year_label');
    }

    /** @test */
    public function semesters_cannot_be_less_than_90_days()
    {
        // Make sem1 only 20 days long
        $shortSem1 = $this->validData([
            'sem1_end_date' => Carbon::parse($this->validData()['sem1_start_date'])->addDays(19)->toDateString(),
        ]);
        $response = $this->post(route('admin.academicyear.store'), $shortSem1);
        $response->assertSessionHasErrors('sem1_end_date');

        // Make sem2 only 10 days long
        $shortSem2 = $this->validData([
            'sem2_end_date' => Carbon::parse($this->validData()['sem2_start_date'])->addDays(9)->toDateString(),
        ]);
        $response = $this->post(route('admin.academicyear.store'), $shortSem2);
        $response->assertSessionHasErrors('sem2_end_date');
    }

    /** @test */
    public function semester1_must_not_be_in_the_past()
    {
        $yesterday = Carbon::yesterday()->toDateString();
        $future = Carbon::now()->addMonths(1)->toDateString();

        $bad = $this->validData([
            'sem1_start_date' => $yesterday,
            'sem1_end_date' => $future,
            'sem2_start_date' => Carbon::parse($future)->addDay()->toDateString(),
            'sem2_end_date' => Carbon::parse($future)->addMonths(3)->toDateString(),
        ]);
        $response = $this->post(route('admin.academicyear.store'), $bad);
        $response->assertSessionHasErrors('sem1_start_date');
    }

    /** @test */
    public function semester_dates_must_not_overlap_existing_years()
    {
        $first = $this->validData([
            'year_label' => '2024-2025',
        ]);
        AcademicYear::create($first);

        // Try to create a new year with sem1_start_date during existing sem2
        $overlapData = $this->validData([
            'year_label' => '2025-2026',
            'sem1_start_date' => $first['sem2_start_date'],
            'sem1_end_date' => Carbon::parse($first['sem2_start_date'])->addMonths(3)->toDateString(),
            'sem2_start_date' => Carbon::parse($first['sem2_start_date'])->addMonths(3)->addDay()->toDateString(),
            'sem2_end_date' => Carbon::parse($first['sem2_start_date'])->addMonths(6)->toDateString(),
        ]);

        $response = $this->post(route('admin.academicyear.store'), $overlapData);
        $response->assertSessionHasErrors('year_label');
    }
}
