<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Cluster;
use App\Models\Elective;
use App\Models\Track;
use Illuminate\Http\Request;

class ElectiveController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $trackId = $request->input('track_id');
        $clusterId = $request->input('cluster_id');
        $yearId = $request->input('academic_year_id');

        $tracks = Track::orderBy('name')->get();
        $clusters = Cluster::orderBy('name')
            ->when($trackId, fn ($q) => $q->where('track_id', $trackId))
            ->get();
        $academicYears = AcademicYear::orderBy('year_label')->get();

        // --- Filters ---
        $query = Elective::with(['track', 'cluster', 'academicYear', 'prerequisites'])
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->when($trackId, fn ($q) => $q->where('track_id', $trackId))
            ->when($clusterId, fn ($q) => $q->where('cluster_id', $clusterId))
            ->when($yearId, fn ($q) => $q->where('academic_year_id', $yearId));

        $allElectives = $query->get();
        \Log::info('Fetched electives after filtering: '.$allElectives->count());

        $sortedElectives = $allElectives
            ->sortBy('name')
            ->values();

        // --- Pagination (same logic) ---
        $perPage = 10;
        $page = $request->input('page', 1);
        $sliced = $sortedElectives->forPage($page, $perPage);

        $electives = new \Illuminate\Pagination\LengthAwarePaginator(
            $sliced,
            $sortedElectives->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        // --- Pass filter data ---
        $tracks = \App\Models\Track::orderBy('name')->get();
        $clusters = \App\Models\Cluster::orderBy('name')
            ->when($trackId, fn ($q) => $q->where('track_id', $trackId))
            ->get();
        $academicYears = \App\Models\AcademicYear::orderBy('year_label')->get();

        return view('admin.elective', compact(
            'electives',
            'search',
            'tracks',
            'clusters',
            'academicYears',
            'trackId',
            'clusterId',
            'yearId'
        ));
    }

    public function create()
    {
        $tracks = \App\Models\Track::orderBy('name')->get();
        $clusters = \App\Models\Cluster::orderBy('name')->get();
        $academicYears = \App\Models\AcademicYear::orderBy('year_label')->get();
        // Get basic data for all electives (for filtering)
        $electives = \App\Models\Elective::select('id', 'name', 'track_id', 'cluster_id')->orderBy('name')->get();

        return view('admin.elective.create', compact(
            'tracks',
            'clusters',
            'academicYears',
            'electives'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'track_id' => 'required|exists:tracks,id',
            'cluster_id' => 'required|exists:clusters,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'name' => 'required|string|max:255',
        ]);

        $elective = Elective::create($validated);
        $elective->prerequisites()->sync($request->input('prerequisites', []));

        return redirect()->route('electives.index')->with('success', 'Elective created successfully!');
    }

    public function show(Elective $elective)
    {
        return view('electives.show', compact('elective'));
    }

    public function edit(Elective $elective)
    {
        return view('admin.elective.edit', [
            'elective' => $elective,
            'tracks' => Track::all(),
            'clusters' => Cluster::all(),
            'academicYears' => AcademicYear::all(),
            'electives' => Elective::where('id', '!=', $elective->id)->get(), // Don't list self as prerequisite
        ]);
    }

    public function update(Request $request, Elective $elective)
    {
        $validated = $request->validate([
            'track_id' => 'required|exists:tracks,id',
            'cluster_id' => 'required|exists:clusters,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'name' => 'required|string|max:255',
        ]);

        $elective->update($validated);
        $elective->prerequisites()->sync($request->input('prerequisites', []));

        return redirect()->route('electives.index')->with('success', 'Elective updated!');
    }

    public function destroy(Elective $elective)
    {
        $elective->delete();

        return redirect()->route('electives.index')->with('success', 'Elective deleted!');
    }

    public function toggle(Elective $elective)
    {
        $elective->is_active = !$elective->is_active;
        $elective->save();

        return response()->json([
            'success' => true,
            'is_active' => $elective->is_active,
        ]);
    }

}
