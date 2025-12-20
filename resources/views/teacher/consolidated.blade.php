@extends('layouts.app')

@section('content')
    <div class="px-6 py-4 border-b border-gray-200 bg-white flex justify-between items-center">
        <h1 class="text-xl font-semibold text-gray-700">
            📊 Consolidated Grades –
            @if($quarter)
                Quarter {{ $quarter }}
            @elseif($semester)
                {{ $semester == 1 ? '1st Semester' : '2nd Semester' }}
            @endif
        </h1>
        <div>
            <a href="{{ route('teacher.consolidated-grades.print', request()->all()) }}" target="_blank"
                class="bg-purple-600 text-white px-4 py-2 rounded shadow hover:bg-purple-700 ml-2">
                👁 Print Preview
            </a>
            <a href="{{ route('teacher.consolidated-grades.pdf', request()->all()) }}"
                class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 ml-2">
                📄 Export PDF
            </a>
        </div>
    </div>

    <div class="p-6 min-h-screen">
        <div class="bg-white shadow-md rounded-lg p-4 overflow-x-auto">

            {{-- Section Info --}}
            <div class="mb-4 text-sm text-gray-600">
                <p><strong>Section:</strong> {{ $section->name }} (Grade {{ $section->grade_level }})</p>
                <p>
                    <strong>Adviser:</strong>
                    @if($section->adviser)
                        {{ $section->adviser->first_name }}
                        {{ $section->adviser->middle_name ? $section->adviser->middle_name . ' ' : '' }}
                        {{ $section->adviser->last_name }}
                        {{ $section->adviser->suffix ?? '' }}
                    @else
                        N/A
                    @endif
                </p>
            </div>

            {{-- FILTER LINKS --}}
            <div class="flex flex-wrap gap-2 mb-4">
                {{-- Quarter Buttons
                @foreach([1, 2, 3, 4] as $q)
                    <a href="{{ route('teacher.consolidated-grades', ['quarter' => $q]) }}" class="px-3 py-1 rounded text-sm font-medium 
                                      {{ $quarter == $q ? 'bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300' }}">
                        Quarter {{ $q }}
                    </a>
                @endforeach --}}

                {{-- Semester Buttons --}}
                @foreach([1, 2] as $sem)
                    <a href="{{ route('teacher.consolidated-grades', ['semester' => $sem]) }}" class="px-3 py-1 rounded text-sm font-medium 
                                      {{ $semester == $sem ? 'bg-green-600 text-white' : 'bg-gray-200 hover:bg-gray-300' }}">
                        {{ $sem == 1 ? '1st Semester' : '2nd Semester' }}
                    </a>
                @endforeach
            </div>

            {{-- ========================= --}}
            {{-- GLOBAL CLASS-BASED AVERAGE + RANKS --}}
            {{-- ========================= --}}
            @php
                // Compute class-wide averages
                $allAverages = [];
                foreach ($students as $st) {
                    $grades = [];
                    foreach ($subjects as $subject) {
                        $assign = $st->subjects->firstWhere('assigned_subject_id', $subject->id);

                        if ($quarter && in_array($quarter, [1, 2, 3, 4])) {
                            $g = $assign ? $assign->{'q' . $quarter} : null;
                        } elseif ($semester && in_array($semester, [1, 2])) {
                            if ($semester == 1) {
                                $q1 = $assign ? $assign->q1 : null;
                                $q2 = $assign ? $assign->q2 : null;
                                $g = ($q1 !== null && $q2 !== null) ? round(($q1 + $q2) / 2, 2) : null;
                            } else {
                                $q3 = $assign ? $assign->q3 : null;
                                $q4 = $assign ? $assign->q4 : null;
                                $g = ($q3 !== null && $q4 !== null) ? round(($q3 + $q4) / 2, 2) : null;
                            }
                        } else {
                            $g = null;
                        }

                        if ($g)
                            $grades[] = $g;
                    }

                    $avg = count($grades) ? round(array_sum($grades) / count($grades), 2) : null;
                    $allAverages[$st->id] = $avg;
                }

                // Rank students globally
                $sorted = collect($allAverages)->filter()->sortDesc();
                $ranks = [];
                $rank = 0;
                $prevScore = null;
                $position = 0;
                foreach ($sorted as $id => $score) {
                    $position++;
                    if ($score !== $prevScore) {
                        $rank = $position;
                    }
                    $ranks[$id] = $rank;
                    $prevScore = $score;
                }
            @endphp

            {{-- SEX GROUPING (male/female display only) --}}
            @foreach (['Male', 'Female'] as $sex)
                @php
                    $filteredStudents = $students
                        ->where('sex', $sex)
                        ->sortBy(fn($s) => $s->last_name . ' ' . $s->first_name);
                @endphp

                @if($filteredStudents->count())
                    <h2 class="text-lg font-semibold text-gray-800 mt-6 mb-2">
                        {{ $sex === 'Male' ? '👦 Male Students' : '👧 Female Students' }}
                    </h2>

                    <table class="min-w-full divide-y divide-gray-300 text-sm border border-gray-300 mb-6">
                        <thead class="bg-gray-100 sticky top-0">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Student
                                </th>
                                @foreach($subjects as $subject)
                                    <th
                                        class="px-3 py-2 text-center text-xs font-semibold text-gray-800 uppercase tracking-wider bg-gray-50">
                                        📘 {{ $subject->subject->name ?? $subject->subject->title }}
                                    </th>
                                @endforeach
                                <th
                                    class="px-3 py-2 text-center text-xs font-semibold text-blue-700 uppercase tracking-wider bg-blue-50">
                                    @if($quarter)
                                        Quarter {{ $quarter }} Average
                                    @elseif($semester)
                                        {{ $semester == 1 ? '1st Semester Average' : '2nd Semester Average' }}
                                    @endif
                                </th>
                                <th
                                    class="px-3 py-2 text-center text-xs font-semibold text-purple-700 uppercase tracking-wider bg-purple-50">
                                    Rank
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($filteredStudents as $student)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-3 py-2 whitespace-nowrap font-medium text-gray-700">
                                        {{ $student->last_name }}, {{ $student->first_name }}
                                    </td>

                                    {{-- SUBJECT GRADES --}}
                                    @foreach($subjects as $subject)
                                        @php
                                            $assign = $student->subjects->firstWhere('assigned_subject_id', $subject->id);

                                            if ($quarter && in_array($quarter, [1, 2, 3, 4])) {
                                                $grade = $assign ? $assign->{'q' . $quarter} : null;
                                            } elseif ($semester && in_array($semester, [1, 2])) {
                                                if ($semester == 1) {
                                                    $q1 = $assign ? $assign->q1 : null;
                                                    $q2 = $assign ? $assign->q2 : null;
                                                    $grade = ($q1 !== null && $q2 !== null) ? round(($q1 + $q2) / 2, 2) : null;
                                                } else {
                                                    $q3 = $assign ? $assign->q3 : null;
                                                    $q4 = $assign ? $assign->q4 : null;
                                                    $grade = ($q3 !== null && $q4 !== null) ? round(($q3 + $q4) / 2, 2) : null;
                                                }
                                            } else {
                                                $grade = null;
                                            }
                                        @endphp
                                        <td class="px-3 py-2 text-center">
                                            <span class="inline-block px-2 py-1 rounded text-xs font-semibold
                                                                    {{ $grade >= 90 ? 'bg-green-100 text-green-700' :
                                        ($grade >= 75 ? 'bg-yellow-100 text-yellow-700' :
                                            ($grade !== null ? 'bg-red-100 text-red-700' : '')) }}">
                                                {{ $grade ?? '-' }}
                                            </span>
                                        </td>
                                    @endforeach

                                    {{-- AVG --}}
                                    <td class="px-3 py-2 text-center font-bold">
                                        <span
                                            class="px-2 py-1 rounded text-xs
                                                            {{ $allAverages[$student->id] >= 90 ? 'bg-green-100 text-green-700'
                                : ($allAverages[$student->id] >= 75 ? 'bg-yellow-100 text-yellow-700'
                                    : ($allAverages[$student->id] !== null ? 'bg-red-100 text-red-700' : '')) }}">
                                            {{ $allAverages[$student->id] ?? '-' }}
                                        </span>
                                    </td>

                                    {{-- RANK (global from $ranks) --}}
                                    <td class="px-3 py-2 text-center font-bold text-purple-700">
                                        {{ $ranks[$student->id] ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            @endforeach

            {{-- ========================= --}}
            {{-- Global Class Average Row --}}
            {{-- ========================= --}}
            <div class="mt-6">
                <table class="min-w-full text-sm border border-gray-300">
                    <tr class="bg-gray-100 font-semibold">
                        <td class="px-3 py-2">Whole Class Average</td>
                        @foreach($subjects as $subject)
                            @php
                                $subjectGrades = $students->map(function ($student) use ($subject, $quarter, $semester) {
                                    $assign = $student->subjects->firstWhere('assigned_subject_id', $subject->id);
                                    if ($quarter && in_array($quarter, [1, 2, 3, 4])) {
                                        return $assign ? $assign->{'q' . $quarter} : null;
                                    } elseif ($semester && in_array($semester, [1, 2])) {
                                        if ($semester == 1) {
                                            $q1 = $assign ? $assign->q1 : null;
                                            $q2 = $assign ? $assign->q2 : null;
                                            return ($q1 !== null && $q2 !== null) ? round(($q1 + $q2) / 2, 2) : null;
                                        } else {
                                            $q3 = $assign ? $assign->q3 : null;
                                            $q4 = $assign ? $assign->q4 : null;
                                            return ($q3 !== null && $q4 !== null) ? round(($q3 + $q4) / 2, 2) : null;
                                        }
                                    }
                                    return null;
                                })->filter()->toArray();

                                $subjectAvg = count($subjectGrades) ? round(array_sum($subjectGrades) / count($subjectGrades), 2) : null;
                            @endphp
                            <td class="px-3 py-2 text-center">{{ $subjectAvg ?? '-' }}</td>
                        @endforeach

                        {{-- Overall Average --}}
                        @php
                            $overallClassAvg = count(array_filter($allAverages))
                                ? round(array_sum(array_filter($allAverages)) / count(array_filter($allAverages)), 2)
                                : null;
                        @endphp
                        <td class="px-3 py-2 text-center font-bold text-blue-700">
                            {{ $overallClassAvg ?? '-' }}
                        </td>
                        <td class="px-3 py-2 text-center">-</td>
                    </tr>
                </table>
            </div>

        </div>
    </div>
@endsection