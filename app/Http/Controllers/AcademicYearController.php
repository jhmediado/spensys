<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AcademicYear;
use Illuminate\Support\Carbon;

class AcademicYearController extends Controller
{
    public function index()
    {
        $years = AcademicYear::orderByDesc('id')->get();
        return view('admin.academicyear', compact('years'));
    }

    public function store(Request $request)
    {
        $today = Carbon::today()->toDateString();

        $data = $request->validate([
            'year_label' => [
                'required',
                'string',
                'unique:academic_years,year_label',
                'regex:/^[0-9]{4}-[0-9]{4}$/',
            ],
            'sem1_start_date' => ['required', 'date', 'after_or_equal:' . $today],
            'sem1_end_date'   => ['required', 'date', 'after:sem1_start_date'],
            'sem2_start_date' => ['required', 'date', 'after:sem1_end_date', 'after_or_equal:' . $today],
            'sem2_end_date'   => ['required', 'date', 'after:sem2_start_date'],
        ], [
            'year_label.regex' => 'Year label must be in the format YYYY-YYYY, e.g. 2024-2025.',
            'sem1_start_date.after_or_equal' => 'Semester 1 start date cannot be in the past.',
            'sem2_start_date.after_or_equal' => 'Semester 2 start date cannot be in the past.',
        ]);

        // Semester 1 duration check
        if (Carbon::parse($data['sem1_start_date'])->diffInDays(Carbon::parse($data['sem1_end_date'])) < 90) {
            return back()->withErrors(['sem1_end_date' => 'Semester 1 must be at least 3 months (90 days) long.'])->withInput();
        }
        // Semester 2 duration check
        if (Carbon::parse($data['sem2_start_date'])->diffInDays(Carbon::parse($data['sem2_end_date'])) < 90) {
            return back()->withErrors(['sem2_end_date' => 'Semester 2 must be at least 3 months (90 days) long.'])->withInput();
        }

        // No overlapping dates with any other academic year
        if ($this->datesConflict($data['sem1_start_date'], $data['sem1_end_date'], $data['sem2_start_date'], $data['sem2_end_date'])) {
            return back()->withErrors(['year_label' => 'Semester dates must not overlap with those of any other academic year.'])->withInput();
        }

        AcademicYear::create($data);
        return redirect()->back()->with('success', 'Academic year added.');
    }

    public function update(Request $request, AcademicYear $academic_year)
    {
        $today = Carbon::today()->toDateString();


        if ($today > $academic_year->sem2_end_date) {
            return back()->withErrors(['year_label' => 'Cannot edit a past academic year.'])->withInput();
        }
        $data = $request->validate([
            'year_label' => [
                'required',
                'string',
                'unique:academic_years,year_label,' . $academic_year->id,
                'regex:/^[0-9]{4}-[0-9]{4}$/',
            ],
            'sem1_start_date' => ['required', 'date', 'after_or_equal:' . $today],
            'sem1_end_date'   => ['required', 'date', 'after:sem1_start_date'],
            'sem2_start_date' => ['required', 'date', 'after:sem1_end_date', 'after_or_equal:' . $today],
            'sem2_end_date'   => ['required', 'date', 'after:sem2_start_date'],
        ], [
            'year_label.regex' => 'Year label must be in the format YYYY-YYYY, e.g. 2024-2025.',
            'sem1_start_date.after_or_equal' => 'Semester 1 start date cannot be in the past.',
            'sem2_start_date.after_or_equal' => 'Semester 2 start date cannot be in the past.',
        ]);

        // Semester 1 duration check
        if (Carbon::parse($data['sem1_start_date'])->diffInDays(Carbon::parse($data['sem1_end_date'])) < 90) {
            return back()->withErrors(['sem1_end_date' => 'Semester 1 must be at least 3 months (90 days) long.'])->withInput();
        }
        // Semester 2 duration check
        if (Carbon::parse($data['sem2_start_date'])->diffInDays(Carbon::parse($data['sem2_end_date'])) < 90) {
            return back()->withErrors(['sem2_end_date' => 'Semester 2 must be at least 3 months (90 days) long.'])->withInput();
        }

        // No overlapping dates with any other academic year except the current one
        if ($this->datesConflict(
            $data['sem1_start_date'],
            $data['sem1_end_date'],
            $data['sem2_start_date'],
            $data['sem2_end_date'],
            $academic_year->id
        )) {
            return back()->withErrors(['year_label' => 'Semester dates must not overlap with those of any other academic year.'])->withInput();
        }

        $academic_year->update($data);
        return redirect()->back()->with('success', 'Academic year updated.');
    }

    public function destroy(AcademicYear $academic_year)
    {
        $today = now()->toDateString();

        $isOngoing =
            ($today >= $academic_year->sem1_start_date && $today <= $academic_year->sem1_end_date) ||
            ($today >= $academic_year->sem2_start_date && $today <= $academic_year->sem2_end_date);

        $isPast =
            $today > $academic_year->sem2_end_date; // Year is past if today is after the last semester's end

        if ($isOngoing) {
            return redirect()->back()->with('error', 'Cannot delete an ongoing academic year.');
        }

        if ($isPast) {
            return redirect()->back()->with('error', 'Cannot delete a past academic year.');
        }

        $academic_year->delete();
        return redirect()->back()->with('success', 'Academic year deleted.');
    }

    /**
     * Returns true if the given semester date ranges overlap any in other academic years.
     * @param  string  $sem1_start
     * @param  string  $sem1_end
     * @param  string  $sem2_start
     * @param  string  $sem2_end
     * @param  int|null  $excludeId
     * @return bool
     */
    private function datesConflict($sem1_start, $sem1_end, $sem2_start, $sem2_end, $excludeId = null)
    {
        $query = AcademicYear::query();
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        // Check both input semesters against ALL stored semesters (sem1 and sem2 of each record)
        return $query->where(function ($q) use ($sem1_start, $sem1_end, $sem2_start, $sem2_end) {
            // Compare input sem1
            $q->where(function ($sub) use ($sem1_start, $sem1_end) {
                $sub->where(function ($x) use ($sem1_start, $sem1_end) {
                    $x->where(function ($a) use ($sem1_start, $sem1_end) {
                        $a->whereBetween('sem1_start_date', [$sem1_start, $sem1_end])
                            ->orWhereBetween('sem1_end_date', [$sem1_start, $sem1_end])
                            ->orWhere(function ($z) use ($sem1_start, $sem1_end) {
                                $z->where('sem1_start_date', '<', $sem1_start)
                                    ->where('sem1_end_date', '>', $sem1_end);
                            });
                    })
                        ->orWhere(function ($a) use ($sem1_start, $sem1_end) {
                            $a->whereBetween('sem2_start_date', [$sem1_start, $sem1_end])
                                ->orWhereBetween('sem2_end_date', [$sem1_start, $sem1_end])
                                ->orWhere(function ($z) use ($sem1_start, $sem1_end) {
                                    $z->where('sem2_start_date', '<', $sem1_start)
                                        ->where('sem2_end_date', '>', $sem1_end);
                                });
                        });
                });
            })
                // Compare input sem2
                ->orWhere(function ($sub) use ($sem2_start, $sem2_end) {
                    $sub->where(function ($x) use ($sem2_start, $sem2_end) {
                        $x->where(function ($a) use ($sem2_start, $sem2_end) {
                            $a->whereBetween('sem1_start_date', [$sem2_start, $sem2_end])
                                ->orWhereBetween('sem1_end_date', [$sem2_start, $sem2_end])
                                ->orWhere(function ($z) use ($sem2_start, $sem2_end) {
                                    $z->where('sem1_start_date', '<', $sem2_start)
                                        ->where('sem1_end_date', '>', $sem2_end);
                                });
                        })
                            ->orWhere(function ($a) use ($sem2_start, $sem2_end) {
                                $a->whereBetween('sem2_start_date', [$sem2_start, $sem2_end])
                                    ->orWhereBetween('sem2_end_date', [$sem2_start, $sem2_end])
                                    ->orWhere(function ($z) use ($sem2_start, $sem2_end) {
                                        $z->where('sem2_start_date', '<', $sem2_start)
                                            ->where('sem2_end_date', '>', $sem2_end);
                                    });
                            });
                    });
                });
        })->exists();
    }
}
