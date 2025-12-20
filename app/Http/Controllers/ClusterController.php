<?php

namespace App\Http\Controllers;

use App\Models\Cluster;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClusterController extends Controller
{
    public function index(Request $request)
    {
        $academicYears = AcademicYear::all();

        // Take from query string (or fallback to first)
        $selectedAcademicYearId = $request->input('academic_year_id', $academicYears->first()->id);

        // Get the selected academic year
        $currentAcademicYear = AcademicYear::find($selectedAcademicYearId);

        // Get clusters for that year
        $clusters = Cluster::withoutGlobalScopes()
            ->where('academic_year_id', $selectedAcademicYearId)
            ->with(['track', 'gradeLevels'])
            ->paginate(10);

        Log::info('Clusters#index called', [
            'selectedAcademicYearId' => $selectedAcademicYearId,
            'currentAcademicYear' => $currentAcademicYear ? $currentAcademicYear->toArray() : null,
            'clusters_count' => $clusters->total(),
            'clusters' => $clusters->items(),
        ]);

        return view('admin.cluster', compact(
            'academicYears',
            'clusters',
            'currentAcademicYear',
            'selectedAcademicYearId'
        ));
    }

    public function create()
    {
        $academicYears = AcademicYear::all();
        $currentAcademicYear = AcademicYear::getCurrentAcademicYear();
        $tracks = \App\Models\Track::all();

        return view('admin.cluster.create', compact('academicYears', 'currentAcademicYear', 'tracks'));
    }

   public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'required|boolean',
            'academic_year_id' => 'required|exists:academic_years,id',
            'track_id' => 'nullable|exists:track,id',
        ]);

        // ✅ CREATE ONE CLUSTER ONLY
        $cluster = Cluster::create([
            'name' => $validated['name'],
            'is_active' => $validated['is_active'],
            'academic_year_id' => $validated['academic_year_id'],
            'track_id' => $validated['track_id'],
        ]);

        // ✅ ATTACH GRADE LEVELS
        $cluster->gradeLevels()->createMany([
            ['grade_level' => 11],
            ['grade_level' => 12],
        ]);

        return redirect()->route('admin.clusters.index')->with([
            'success' => 'Cluster created for Grade 11 and 12 successfully!',
            'toast_type' => 'success',
        ]);
    }

    public function edit(Cluster $cluster)
    {
        $academicYears = AcademicYear::all();
        $tracks = \App\Models\Track::all();

        return view('admin.cluster.edit', compact('cluster', 'academicYears', 'tracks'));
    }

    public function update(Request $request, Cluster $cluster)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'required|boolean',
            'academic_year_id' => 'required|exists:academic_years,id',
            'track_id' => 'nullable|exists:track,id',
        ]);

        $cluster->update($validated);

        // ✅ Green toast
        return redirect()->route('admin.clusters.index')->with([
            'success' => 'Cluster updated successfully!',
            'toast_type' => 'success',
        ]);
    }

    public function destroy(Cluster $cluster)
    {
        $cluster->delete();

        // 🔴 Red toast for delete
        return redirect()->route('admin.clusters.index')->with([
            'success' => 'Cluster deleted successfully!',
            'toast_type' => 'error',
        ]);
    }

    public function toggle(Request $request, Cluster $cluster)
    {
        $validated = $request->validate([
            'is_active' => 'required|boolean'
        ]);

        $cluster->is_active = $validated['is_active'];
        $cluster->save();

        return response()->json([
            'success' => true,
            'is_active' => $cluster->is_active
        ]);
    }
}
