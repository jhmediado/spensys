<?php

namespace App\Http\Controllers;

use App\Models\CoreSubject;
use Illuminate\Http\Request;

class CoreSubjectController extends Controller
{
    public function index()
    {
        $coreSubjects = CoreSubject::orderBy('title')->paginate(10);
        return view('admin.core', compact('coreSubjects'));
    }

    public function create()
    {
        return view('admin.core.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:core_subjects,code|max:255',
            'title' => 'required|max:255',
        ]);

        CoreSubject::create($validated);

        // ✅ Green success toast
        return redirect()->route('core-subjects.index')->with([
            'success' => 'Core Subject created successfully.',
            'toast_type' => 'success',
        ]);
    }

    public function edit(CoreSubject $coreSubject)
    {
        return view('admin.core.edit', compact('coreSubject'));
    }

    public function update(Request $request, CoreSubject $coreSubject)
    {
        $validated = $request->validate([
            'code' => 'required|unique:core_subjects,code,' . $coreSubject->id . '|max:255',
            'title' => 'required|max:255',
        ]);

        $coreSubject->update($validated);

        // ✅ Green success toast
        return redirect()->route('core-subjects.index')->with([
            'success' => 'Core Subject updated successfully.',
            'toast_type' => 'success',
        ]);
    }

    public function destroy(CoreSubject $coreSubject)
    {
        $coreSubject->delete();

        // 🔴 Red toast for delete
        return redirect()->route('core-subjects.index')->with([
            'success' => 'Core Subject deleted successfully.',
            'toast_type' => 'error',
        ]);
    }

    public function toggle(CoreSubject $subject)
    {
        $subject->is_active = !$subject->is_active;
        $subject->save();

        return response()->json([
            'success' => true,
            'is_active' => $subject->is_active,
        ]);
    }
}
