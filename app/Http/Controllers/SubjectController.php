<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::orderBy('name')->get();
        // Or use paginate if you prefer:
        // $subjects = Subject::orderBy('name')->paginate(10);

        return view('admin.subject', compact('subjects'));
    }

    public function create()
    {
        return view('admin.subjects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|min:2|max:100',
            'code'        => 'required|string|max:20|regex:/^[A-Za-z0-9_-]+$/|unique:subjects,code',
            'description' => 'nullable|string|max:500',
        ]);

        Subject::create($validated);
        return redirect()->route('admin.subjects.index')->with('success', 'Subject created successfully!');
    }


    public function edit(Subject $subject)
    {
        return view('admin.subjects.edit', compact('subject'));
    }


    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name'        => 'required|string|min:2|max:100',
            'code'        => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Za-z0-9_-]+$/',
                Rule::unique('subjects', 'code')->ignore($subject->id),
            ],
            'description' => 'nullable|string|max:500',
        ]);

        $subject->update($validated);
        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated successfully!');
    }

    public function destroy(Subject $subject)
    {
        try {
            $subject->delete();
            return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete subject.']);
        }
    }

    public function downloadPdf()
    {
        $subjects = Subject::orderBy('name')->get();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.subjects.pdf', compact('subjects'))
                ->setPaper('a4', 'portrait');
        
        return $pdf->download('subjects_list_'.now()->format('Y_m_d_His').'.pdf');
    }
}
