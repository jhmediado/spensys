@extends('layouts.app')

@section('content')
<div class="w-full space-y-2">

    <!-- Dashboard Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="bg-white/20 p-2 rounded-lg">
                    <i class="bi bi-person-workspace text-white"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white">Teacher–Subject Assignment</h1>
                    <p class="text-blue-100 text-xs">Assign subjects to teachers by track, cluster, grade level, and semester.</p>
                </div>
            </div>
            <div class="text-right text-white">
                <p class="text-xs opacity-90">{{ now()->format('M j, Y') }}</p>
                <p class="text-xs opacity-75">{{ now()->format('g:i A') }}</p>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-3 border border-blue-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-blue-600">Total Teachers</p>
                        <p class="text-xl font-bold text-blue-900">{{ count($teachers) }}</p>
                    </div>
                    <div class="bg-blue-500 p-1.5 rounded">
                        <i class="bi bi-people text-white text-sm"></i>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-3 border border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-green-600">Section-Subjects</p>
                        <p class="text-xl font-bold text-green-900">{{ count($assignments) }}</p>
                    </div>
                    <div class="bg-green-500 p-1.5 rounded">
                        <i class="bi bi-book text-white text-sm"></i>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-3 border border-purple-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-purple-600">Available Subjects</p>
                        <p class="text-xl font-bold text-purple-900">{{ count($assignedSubjects) }}</p>
                    </div>
                    <div class="bg-purple-500 p-1.5 rounded">
                        <i class="bi bi-journal-text text-white text-sm"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 rounded-lg px-4 py-3 mb-4 border border-green-200 shadow-sm" role="alert">
            <div class="flex items-center">
                <i class="bi bi-check-circle-fill mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- Assignment Form -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="bg-blue-100 p-2 rounded-lg">
                <i class="bi bi-plus-circle text-blue-600"></i>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">New Assignment</h2>
                <p class="text-gray-600 text-sm">Assign a teacher to a specific subject</p>
            </div>
        </div>

        <form action="{{ route('teacher-subject-assignments.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2" for="employee">
                        <i class="bi bi-person mr-1"></i>Teacher <span class="text-red-500">*</span>
                    </label>
                    <select name="employee_id" id="employee"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                        required>
                        <option value="">Select Teacher</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ old('employee_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->first_name }} {{ $teacher->last_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('employee_id')
                        <span class="text-red-600 text-sm flex items-center mt-1">
                            <i class="bi bi-exclamation-circle mr-1"></i>{{ $message }}
                        </span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2" for="assigned_subject">
                        <i class="bi bi-book mr-1"></i>Assigned Subject <span class="text-red-500">*</span>
                    </label>
                    <select name="assigned_subject_id" id="assigned_subject"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                        required>
                        <option value="">Select Subject</option>
                        @foreach ($groupedSubjects as $cluster => $types)
                            @foreach ($types as $type => $grades)
                                @foreach ($grades as $grade => $sems)
                                    @foreach ($sems as $sem => $subjects)
                                        <optgroup
                                            label="Cluster: {{ $cluster }} | Type: {{ $type }} | Grade: {{ $grade }} | Sem: {{ $sem }}">
                                            @foreach ($subjects as $subject)
                                                @php
                                                    $model = $subject->subject;
                                                    $displayName = $model
                                                        ? $model->title ?? ($model->name ?? '[No subject title]')
                                                        : '[Subject missing]';
                                                @endphp
                                                <option value="{{ $subject->id }}"
                                                    {{ old('assigned_subject_id') == $subject->id ? 'selected' : '' }}>
                                                    {{ $displayName }}
                                                    @if ($subject->track)
                                                        | Track: {{ $subject->track->name }}
                                                    @endif
                                                    | Year: {{ $subject->academicYear->year_label ?? '?' }}
                                                    | Grade: {{ $subject->grade_level ?? '?' }}
                                                    | Sem: {{ $subject->semester ?? '?' }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                @endforeach
                            @endforeach
                        @endforeach
                    </select>
                    @error('assigned_subject_id')
                        <span class="text-red-600 text-sm flex items-center mt-1">
                            <i class="bi bi-exclamation-circle mr-1"></i>{{ $message }}
                        </span>
                    @enderror
                </div>
            </div>


            

            <div class="flex justify-end pt-4 border-t border-gray-200">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-3 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center gap-2"
                    @if (count($teachers) === 0 || count($assignedSubjects) === 0) disabled class="bg-gray-300 cursor-not-allowed" @endif>
                    <i class="bi bi-check-circle"></i>
                    Assign Teacher
                </button>
            </div>
        </form>
    </div>

    <!-- Existing Assignments -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="bg-gray-50 p-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="bg-gray-600 p-2 rounded-lg">
                        <i class="bi bi-list-ul text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Current Assignments</h3>
                        <p class="text-gray-600 text-sm">View all teacher-subject assignments</p>
                    </div>
                </div>
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ count($assignments) }} Total
                </span>
            </div>
        </div>
        
        @if (count($assignments))
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="bi bi-hash text-sm"></i>
                                    <span>#</span>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="bi bi-person text-sm"></i>
                                    <span>Teacher</span>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="bi bi-mortarboard text-sm"></i>
                                    <span>Load</span>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-center font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center justify-center gap-2">
                                    <i class="bi bi-gear text-sm"></i>
                                    <span>Actions</span>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($assignments as $i => $row)
                            <tr class="hover:bg-blue-50 transition-all duration-200">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $i + 1 }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                            {{ substr($row->first_name, 0, 1) }}{{ substr($row->last_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900">
                                                {{ $row->first_name }} {{ $row->last_name }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                Employee Code: {{ $row->employee_code ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                                        {{ $row->total_load ?? 0 }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button class="bg-blue-600 text-white px-3 py-1 rounded-lg text-sm font-medium hover:bg-blue-700 transition-all duration-200 flex items-center gap-1">
                                            <i class="bi bi-plus-circle text-xs"></i>
                                            Assign
                                        </button>
                                        <button class="bg-gray-600 text-white px-3 py-1 rounded-lg text-sm font-medium hover:bg-gray-700 transition-all duration-200 flex items-center gap-1">
                                            <i class="bi bi-eye text-xs"></i>
                                            Details
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-inbox text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No Assignments Yet</h3>
                <p class="text-gray-600 mb-4">Start by assigning teachers to subjects using the form above.</p>
            </div>
        @endif
    </div>

    <!-- Search Functionality -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <div class="flex items-center gap-3 mb-4">
            <div class="bg-purple-100 p-2 rounded-lg">
                <i class="bi bi-search text-purple-600"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-900">Search Teachers</h3>
                <p class="text-gray-600 text-sm">Find teachers by name or employee code</p>
            </div>
        </div>
        
        <div class="relative">
            <input type="text" placeholder="Search teacher..." 
                class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 placeholder-gray-400">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="bi bi-search text-gray-400"></i>
            </div>
        </div>
    </div>

</div>
@endsection
