<?php

namespace App\Http\Controllers;

use App\Models\AssignedSubject;
use App\Models\Track;
use App\Models\Cluster;
use App\Models\AcademicYear;
use App\Models\CoreSubject;
use App\Models\Elective;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;

class AssignedSubjectController extends Controller
{
    private function assignedExists(array $conditions, bool $isElective = false): bool
    {
        return AssignedSubject::where($conditions)->exists();
    }

   public function index(Request $request)
    {
        $query = AssignedSubject::with(['track', 'cluster', 'academicYear', 'subject']);

        // --- Track Filter ---
        if ($request->filled('track_id')) {
            $query->where('track_id', $request->track_id);
        }

        // --- Grade Filter ---
        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->grade_level);
        }

        // --- Academic Year Filter ---
        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        // --- Clusters for current track and academic year ---
        $currentAcademicYear = AcademicYear::getCurrentAcademicYear();
        $academicYearId = $request->filled('academic_year_id')
            ? $request->academic_year_id
            : ($currentAcademicYear ? $currentAcademicYear->id : null);

        $clusters = Cluster::active() // ✅ ONLY ACTIVE CLUSTERS
            ->when($academicYearId, fn($q) => $q->where('academic_year_id', $academicYearId))
            ->when($request->track_id, fn($q) => $q->where('track_id', $request->track_id))
            ->orderBy('name')
            ->get();

        // Default cluster if not selected
        $currentClusterId = $request->input('cluster_id') ?? ($clusters->first()->id ?? null);
        if ($currentClusterId) {
            $query->whereHas('cluster', function ($q) {
                $q->where('is_active', true);
            })->where('cluster_id', $currentClusterId);
        }

        $subjects = $query->paginate($request->input('perpage', 15));

        return view('admin.assignedsubject', [
            'subjects' => $subjects,
            'clusters' => $clusters,
            'currentClusterId' => $currentClusterId,
            'tracks' => Track::all(),
            'academicYears' => AcademicYear::all(),
        ]);
    }

    public function create()
    {
        $tracks = Track::all();
        $clusters = Cluster::all();
        $academicYears = AcademicYear::all();
        $coreSubjects = CoreSubject::all();
        $electives = Elective::all();

        return view('admin.assignedsubject.create', compact('tracks', 'clusters', 'academicYears', 'coreSubjects', 'electives'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'track_id' => 'required|exists:track,id',
            'cluster_id' => 'nullable|exists:cluster,id',
            'subject_type' => 'required|string|in:App\Models\CoreSubject,App\Models\Elective',
            'subject_id' => 'required|integer',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|string|max:8',
            // 👉 Grade level validation
            'grade_level' => 'required|in:11,12', // Only values 11 or 12 allowed
        ], [
            'track_id.required' => 'Please select a track.',
            'track_id.exists' => 'Selected track does not exist.',
            'cluster_id.exists' => 'Selected cluster does not exist.',
            'subject_type.required' => 'Please specify the subject type.',
            'subject_type.in' => 'Subject type must be Core Subject or Elective.',
            'subject_id.required' => 'Please select a subject.',
            'academic_year_id.required' => 'Please select an academic year.',
            'academic_year_id.exists' => 'Selected academic year does not exist.',
            'semester.required' => 'Please select a semester.',
            // 👉 Friendly error
            'grade_level.required' => 'Please select a grade level.',
            'grade_level.in' => 'Grade level must be 11 or 12.',
        ]);

        $isElective = $validated['subject_type'] === \App\Models\Elective::class;

        $conditions = [
            'track_id' => $validated['track_id'],
            'cluster_id' => $validated['cluster_id'],
            'academic_year_id' => $validated['academic_year_id'],
            'grade_level' => $validated['grade_level'],
            'subject_type' => $validated['subject_type'],
            'subject_id' => $validated['subject_id'],
        ];

        if ($this->assignedExists($conditions, $isElective)) {
            return back()
                ->withErrors([
                    'duplicate' => $isElective
                        ? 'This elective is already assigned to this cluster.'
                        : 'This core subject is already assigned for this academic year and grade.'
                ])
                ->withInput();
        }

        AssignedSubject::create($validated);

        return redirect()
            ->back()
            ->with('success', count($ids) . ' assigned subjects deleted.');
    }

    public function show(AssignedSubject $assignedSubject)
    {
        $assignedSubject->load(['track', 'cluster', 'academicYear', 'subject']);
        return view('admin.assignedsubject.show', compact('assignedSubject'));
    }

    public function edit(AssignedSubject $assignedSubject)
    {
        $tracks = Track::all();
        $clusters = Cluster::all();
        $academicYears = AcademicYear::all();
        $coreSubjects = CoreSubject::all();
        $electives = Elective::all();

        return view('assigned-subjects.edit', compact(
            'assignedSubject',
            'tracks',
            'clusters',
            'academicYears',
            'coreSubjects',
            'electives'
        ));
    }

    public function update(Request $request, AssignedSubject $assignedSubject)
    {
        $validated = $request->validate([
            'track_id' => 'required|exists:track,id',
            'cluster_id' => 'nullable|exists:cluster,id',
            'subject_type' => 'required|string|in:App\Models\CoreSubject,App\Models\Elective',
            'subject_id' => 'required|integer',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|string|max:8',
            // 👉 Add grade_level validation
            'grade_level' => 'required|in:11,12',
        ], [
            'track_id.required' => 'Please select a track.',
            'track_id.exists' => 'Selected track does not exist.',
            'cluster_id.exists' => 'Selected cluster does not exist.',
            'subject_type.required' => 'Please specify the subject type.',
            'subject_type.in' => 'Subject type must be Core Subject or Elective.',
            'subject_id.required' => 'Please select a subject.',
            'academic_year_id.required' => 'Please select an academic year.',
            'academic_year_id.exists' => 'Selected academic year does not exist.',
            'semester.required' => 'Please select a semester.',
            // 👉 Friendly error
            'grade_level.required' => 'Please select a grade level.',
            'grade_level.in' => 'Grade level must be 11 or 12.',
        ]);

        $assignedSubject->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Assigned Subject created successfully!');
    }


    public function bulkCreate(Request $request)
    {
        $tracks = Track::orderBy('name')->get(); // ✅ correct
        $academicYears = \App\Models\AcademicYear::all();
        $academic_year_id = $request->query('academic_year_id');
        $track_id = $request->query('track_id');
        $cluster_id = $request->query('cluster_id');
        $grade_level = $request->query('grade_level');

        // Only show clusters that are active for the selected academic year and track
        if ($academic_year_id) {
                $clusters = Cluster::active()
                    ->where('is_active', true) // ✅ ONLY ACTIVE
                    ->when($track_id, fn($q) => $q->where('track_id', $track_id))
                    ->orderBy('name')
                    ->get();
        } else {
            $clusters = collect(); // Empty collection if not set
        }

        // Subject filtering logic (these can be empty if core logic depends on both year+track being selected)
        $coreSubjects = $electives = collect();
        if ($academic_year_id && $track_id) {
            $assignedCoreIds = \App\Models\AssignedSubject::query()
                ->where('track_id', $track_id)
                ->where('cluster_id', $cluster_id)
                ->where('grade_level', $grade_level)
                ->where('subject_type', \App\Models\CoreSubject::class)
                ->pluck('subject_id')
                ->toArray();

            $coreSubjects = \App\Models\CoreSubject::whereNotIn('id', $assignedCoreIds)->get();

            $assignedElectiveIds = \App\Models\AssignedSubject::query()
                ->where('track_id', $track_id)
                ->where('cluster_id', $cluster_id)
                ->where('grade_level', $grade_level)
                ->where('subject_type', \App\Models\Elective::class)
                ->pluck('subject_id')
                ->toArray();

            $electives = \App\Models\Elective::query()
            ->where('cluster_id', $cluster_id) // 🔒 CLUSTER-BOUND
            ->whereNotIn('id', $assignedElectiveIds)
            ->get();
        }

        $tracks = Track::orderBy('name')->get();

        return view('admin.assignedsubject.bulk', compact(
            'tracks',
            'clusters',
            'academicYears',
            'coreSubjects',
            'electives',
            'track_id',
            'cluster_id',
            'grade_level',
            'academic_year_id'
        ));
    }
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('selected_assignments', []);

        if (empty($ids)) {
            return back()->with('success', 'No assignments selected for deletion.');
        }

        AssignedSubject::whereIn('id', $ids)->delete();

        return redirect()->route('assigned-subjects.index')->with('success', count($ids) . ' assigned subjects deleted.');
    }

    public function destroy(AssignedSubject $assignedSubject)
    {
        $assignedSubject->delete();

        return redirect()
            ->back()
            ->with('success', 'Assigned subject unassigned successfully.');
    }

    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'track_id' => 'required|exists:track,id',
            'cluster_id' => 'nullable|exists:cluster,id',
            'academic_year_ids' => 'required|array|min:1',
            'academic_year_ids.*' => 'exists:academic_years,id',
            'semesters' => 'required|array|min:1',
            'semesters.*' => 'in:1,2',
            'core_subject_ids' => 'nullable|array',
            'core_subject_ids.*' => 'exists:core_subjects,id',
            'elective_subject_ids' => 'nullable|array',
            'elective_subject_ids.*' => 'exists:electives,id',
            'grade_level' => 'required|in:11,12',
        ], [
            'grade_level.required' => 'Please select a grade level.',
            'grade_level.in' => 'Grade level must be 11 or 12.',
        ]);

        // Require at least one subject
        if (
            (empty($validated['core_subject_ids']) || count($validated['core_subject_ids']) < 1) &&
            (empty($validated['elective_subject_ids']) || count($validated['elective_subject_ids']) < 1)
        ) {
            return back()->withErrors(['at_least_one_subject' => 'Please select at least one subject.'])->withInput();
        }

        $duplicateSubjects = [];
        $successCount = 0;

        try {
            // ---- Core Subjects ----
            $coreSubjects = \App\Models\CoreSubject::whereIn('id', $validated['core_subject_ids'] ?? [])->get();

                foreach ($coreSubjects as $coreSubject) {
                    foreach ($validated['academic_year_ids'] as $yearId) {
                        foreach ($validated['semesters'] as $semester) {

                            $conditions = [
                                'track_id' => $validated['track_id'],
                                'cluster_id' => $validated['cluster_id'],
                                'academic_year_id' => $yearId,
                                'grade_level' => $validated['grade_level'],
                                'semester' => $semester,
                                'subject_id' => $coreSubject->id,
                                'subject_type' => \App\Models\CoreSubject::class,
                            ];

                            if ($this->assignedExists($conditions)) {
                                $duplicateSubjects[] =
                                    "{$coreSubject->title} (SY {$yearId}, Grade {$validated['grade_level']}, Sem {$semester})";
                                continue;
                            }

                            \App\Models\AssignedSubject::create($conditions);
                            $successCount++;
                        }
                    }
                }

            // ---- Electives ----
            $electives = \App\Models\Elective::whereIn('id', $validated['elective_subject_ids'] ?? [])->get();

            foreach ($electives as $elective) {
                foreach ($validated['academic_year_ids'] as $yearId) {
                    foreach ($validated['semesters'] as $semester) {

                        $conditions = [
                            'track_id' => $validated['track_id'],
                            'cluster_id' => $validated['cluster_id'],
                            'academic_year_id' => $yearId,
                            'grade_level' => $validated['grade_level'],
                            'semester' => $semester,
                            'subject_id' => $elective->id,
                            'subject_type' => \App\Models\Elective::class,
                        ];

                        if ($this->assignedExists($conditions)) {
                            $duplicateSubjects[] =
                                "{$elective->name} (SY {$yearId}, Grade {$validated['grade_level']}, Sem {$semester})";
                            continue;
                        }

                        \App\Models\AssignedSubject::create($conditions);
                        $successCount++;
                    }
                }
            }

        } catch (QueryException $ex) {
            if ($ex->getCode() == 23000) {
                // Handles MySQL duplicate-entry at DB level
                return back()->withErrors([
                    'duplicate_subjects' => 'A subject you tried to assign was already assigned for this cluster/year/grade. Please review your choices.'
                ])->withInput();
            }
            Log::error($ex);
            abort(500, 'Database error.');
        }

        if (!empty($duplicateSubjects)) {
            return back()
                ->withErrors(['duplicate_subjects' => 'The following subjects were already assigned and skipped: ' . implode(', ', $duplicateSubjects)])
                ->withInput();
        }

        return redirect()
        ->back()
        ->with('success', "Successfully assigned $successCount new subject(s). Duplicates were skipped.");
    }
}
