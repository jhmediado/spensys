<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    public function index()
    {
        $academictrack = Track::orderBy('name')->get();
        return view('admin.track', compact('academictrack'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tracks,name'
        ]);

        Track::create([
            'name' => $request->name
        ]);

        return redirect()
            ->route('admin.tracks.index')
            ->with('success', 'Track created successfully!');
    }

    public function update(Request $request, Track $track)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tracks,name,' . $track->id
        ]);

        $track->update([
            'name' => $request->name
        ]);

        return redirect()
            ->route('admin.tracks.index')
            ->with('success', 'Track updated successfully!');
    }

    public function destroy(Track $track)
    {
        $track->delete();

        return redirect()
            ->route('admin.tracks.index')
            ->with('success', 'Track deleted successfully!');
    }
}
