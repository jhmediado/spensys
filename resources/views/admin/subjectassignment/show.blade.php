@extends('layouts.app')

@section('content')
    <div class="max-w-auto mx-auto py-8 px-4">

        {{-- Page Title --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Sections</h2>
        </div>

        {{-- 🔴 Error & Success Messages --}}
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded shadow-sm text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded shadow-sm text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- 🔎 Filters --}}
        <form method="GET" action="{{ route('sectionsubjectassign.sectionsubjectassign.sections.index') }}"
            class="flex flex-wrap items-center gap-3 bg-gray-50 border border-gray-200 rounded-lg p-4 shadow-sm mb-6">

            {{-- Grade Level Filter --}}
            <div class="flex items-center gap-2">
                <label for="grade_level" class="text-gray-700 font-medium text-sm">Grade Level:</label>
                <select name="grade_level" id="grade_level"
                    class="border border-gray-300 rounded px-2 py-1.5 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">All</option>
                    @foreach(range(11, 12) as $level)
                        <option value="{{ $level }}" {{ request('grade_level') == $level ? 'selected' : '' }}>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Academic Year Filter --}}
            <div class="flex items-center gap-2">
                <label for="academic_year_id" class="text-gray-700 font-medium text-sm">Academic Year:</label>
                <select name="academic_year_id" id="academic_year_id"
                    class="border border-gray-300 rounded px-2 py-1.5 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">All</option>
                    @foreach(App\Models\AcademicYear::orderByDesc('id')->get() as $year)
                        <option value="{{ $year->id }}" {{ request('academic_year_id') == $year->id ? 'selected' : '' }}>
                            {{ $year->year_label }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Buttons --}}
            <div class="flex items-center gap-2 mt-2 sm:mt-0">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 text-sm rounded shadow transition">
                    Filter
                </button>
                <a href="{{ route('sectionsubjectassign.sectionsubjectassign.sections.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 text-sm rounded shadow transition">
                    Reset
                </a>
            </div>
        </form>

        {{-- 📋 Sections Table --}}
        <div class="overflow-x-auto bg-white border border-gray-200 rounded-lg shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50 text-xs font-semibold uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Section Name</th>
                        {{-- <th class="px-4 py-3 text-left">Cluster</th> --}}
                        <th class="px-4 py-3 text-left">Grade Level</th>
                        <th class="px-4 py-3 text-left">Academic Year</th>
                        <th class="px-4 py-3 text-center w-[180px]">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                    @forelse ($sections as $section)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-4 py-3 font-semibold">{{ $section->name }}</td>
                                        {{-- <td class="px-4 py-3">{{ $section->cluster->name ?? '—' }}</td> --}}
                                        <td class="px-4 py-3">{{ $section->grade_level }}</td>
                                        <td class="px-4 py-3">{{ $section->academicYear->year_label ?? '—' }}</td>
                                        <td class="px-4 py-3 text-center">
                                            <a href="{{ route('sectionsubjectassign.sectionsubjectassign.sections.show', [
                            'section' => $section->id,
                            'academic_year_id' => request('academic_year_id')
                        ]) }}" class="inline-flex items-center justify-center gap-1 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded shadow-sm transition">
                                                View Assignments
                                            </a>
                                        </td>
                                        <td class="px-4 py-3">
  

  

</td>
                                    </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-400 text-sm">
                                No sections found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection