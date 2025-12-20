@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 py-4 sm:py-8">
    <!-- Header -->
    <div class="mb-4 sm:mb-6">
        <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900 mb-2">My Subjects</h1>
        <p class="text-gray-600 text-sm sm:text-base">Academic Year: <span class="font-semibold">{{ $academicYearLabel }}</span></p>
    </div>

    @if (!empty($sectionAssignments) && $sectionAssignments->count())
        <!-- Section assignments panel -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6">
            <h3 class="text-base sm:text-lg font-bold text-gray-800 mb-3 sm:mb-4">My Section Assignments</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                @foreach ($sectionAssignments as $sem => $sectionAssignment)
                    <div class="bg-blue-50 rounded-lg p-3 sm:p-4 border border-blue-200">
                        <div class="text-xs sm:text-sm font-medium text-blue-600">{{ ucfirst($sem) }} Semester</div>
                        <div class="text-base sm:text-lg font-bold text-blue-900">{{ $sectionAssignment->section->name ?? '-' }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
        <div x-data="{ search: '' }">
            <!-- Search input -->
            <div class="mb-3 sm:mb-4">
                <input type="text"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Search Subject, Teacher, or Semester" x-model="search">
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-2 sm:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                            <th class="px-2 sm:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Teacher</th>
                            <th class="px-2 sm:px-6 py-2 sm:py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">Semester</th>
                            <th class="px-2 sm:px-6 py-2 sm:py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell">Grade Level</th>
                            <th class="px-2 sm:px-6 py-2 sm:py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Grades</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($subjects as $assignment)
                            @php
                                // Build all searchable strings (to lower, trimmed)
                                $subjectName = strtolower(
                                    $assignment->assignedSubject->subject->name ??
                                    ($assignment->assignedSubject->subject->title ?? ''),
                                );
                                $teacherName = strtolower(optional($assignment->employee)->first_name ?? '');
                                $semesterStr = strtolower($assignment->semester);
                            @endphp
                            <tr x-show="
                                                                            !search ||
                                                                            '{{ $subjectName }}'.includes(search.toLowerCase()) ||
                                                                            '{{ $teacherName }}'.includes(search.toLowerCase()) ||
                                                                            '{{ $semesterStr }}'.includes(search.toLowerCase())
                                                                        " class="hover:bg-gray-50">
                                <!-- Subject (with badge) -->
                                <td class="px-2 sm:px-6 py-3 sm:py-4">
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2">
                                        <div class="text-xs sm:text-sm font-medium text-gray-900 truncate">
                                            {{ $assignment->assignedSubject->subject->name ?? ($assignment->assignedSubject->subject->title ?? '-') }}
                                        </div>
                                        @php
                                            $type = strtolower($assignment->assignedSubject->subject_type ?? '');
                                            $isCore = $type === 'app\models\coresubject' || $type === 'core';
                                            $badgeClass = $isCore
                                                ? 'bg-blue-100 text-blue-800'
                                                : 'bg-green-100 text-green-800';
                                            $typeLabel = $isCore ? 'Core' : 'Elective';
                                        @endphp
                                        @if ($type)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">
                                                {{ $typeLabel }}
                                            </span>
                                        @endif
                                        <!-- Mobile: Show teacher and semester -->
                                        <div class="md:hidden text-xs text-gray-500 mt-1">
                                            @php
                                               $teacher = $assignment->assignedSubject->sectionSubject->employee ?? null;
                                            @endphp
                                            @if ($teacher)
                                                <div>{{ trim($teacher->first_name . ' ' . $teacher->last_name) }}</div>
                                            @endif
                                            <div class="sm:hidden">{{ ucfirst($assignment->semester) }} Semester</div>
                                        </div>
                                    </div>
                                </td>
                                    <!-- Section -->
                                    {{-- <td class="px-4 py-3 text-gray-700 font-semibold">
                                        @php
                                        $semesterKey = strtolower(trim($assignment->semester));
                                        $sectionAssignment = $sectionAssignments[$semesterKey] ?? null;
                                        @endphp
                                        {{ $sectionAssignment?->section?->name ?? '-' }}
                                    </td> --}}
                                    <!-- Teacher -->
                                    <td class="px-2 sm:px-6 py-3 sm:py-4 text-gray-800 hidden md:table-cell">
                                        @php
                                           $teacher = $assignment->assignedSubject->sectionSubject->employee ?? null;
                                        @endphp
                                        @if ($teacher)
                                            <div class="text-xs sm:text-sm truncate">
                                                {{ trim(
                                                    $teacher->first_name .
                                                    ' ' .
                                                    ($teacher->middle_name ? $teacher->middle_name . ' ' : '') .
                                                    $teacher->last_name .
                                                    ($teacher->suffix ? ', ' . $teacher->suffix : '')
                                                ) }}
                                            </div>
                                        @else
                                            <span class="italic text-gray-400 text-xs sm:text-sm">Unassigned</span>
                                        @endif
                                    </td>
                                    <!-- Semester -->
                                    <td class="px-2 sm:px-6 py-3 sm:py-4 font-medium text-gray-800 capitalize hidden sm:table-cell">
                                        <span class="text-xs sm:text-sm">{{ ucfirst($assignment->semester) }}</span>
                                    </td>
                                    <!-- Grade Level -->
                                    <td class="px-2 sm:px-6 py-3 sm:py-4 text-center font-semibold text-gray-700 hidden lg:table-cell">
                                        <span class="text-xs sm:text-sm">{{ $assignment->grade_level }}</span>
                                    </td>
                                    <!-- Quarterly Grades -->
                                    <td class="px-2 sm:px-6 py-3 sm:py-4 text-center">
                                        <div class="flex flex-col sm:flex-row flex-wrap gap-1 sm:gap-2 justify-center">
                                            @php
                                                $sem = 0;
                                                if (preg_match('/(\d+)/', $assignment->semester, $matches)) {
                                                    $sem = intval($matches[1]);
                                                }
                                            @endphp
                                            @if ($sem === 1)
                                                <span class="px-1.5 sm:px-2 py-0.5 sm:py-1 bg-gray-100 rounded text-xs font-medium">Q1: {{ $assignment->q1 ?? '-' }}</span>
                                                <span class="px-1.5 sm:px-2 py-0.5 sm:py-1 bg-gray-100 rounded text-xs font-medium">Q2: {{ $assignment->q2 ?? '-' }}</span>
                                            @elseif ($sem === 2)
                                                <span class="px-1.5 sm:px-2 py-0.5 sm:py-1 bg-gray-100 rounded text-xs font-medium">Q3: {{ $assignment->q3 ?? '-' }}</span>
                                                <span class="px-1.5 sm:px-2 py-0.5 sm:py-1 bg-gray-100 rounded text-xs font-medium">Q4: {{ $assignment->q4 ?? '-' }}</span>
                                            @else
                                                <span class="px-1.5 sm:px-2 py-0.5 sm:py-1 bg-gray-100 rounded text-xs font-medium">-</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-8 sm:py-12 text-gray-400 text-sm">
                                        No subjects found for this academic year.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection