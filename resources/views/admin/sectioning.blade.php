@extends('layouts.app')

@section('title', 'Auto Section Grade ' . $gradeLevel)

@section('content')
<div class="w-full space-y-2">

<!-- Page Header -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-3 sm:p-4">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0">
    <div class="flex items-center gap-2 sm:gap-3">
      <div class="bg-white/20 p-1.5 sm:p-2 rounded-lg">
        <i class="bi bi-diagram-3 text-white text-sm sm:text-base"></i>
      </div>
      <div>
        <h1 class="text-base sm:text-lg font-bold text-white">Auto Section Grade {{ $gradeLevel }}</h1>
        <p class="text-blue-100 text-xs">Organize students into sections automatically</p>
      </div>
    </div>
  </div>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">

        {{-- Academic Year Exists? --}}
        @if ($academicYears->isEmpty())
            <div
                class="bg-red-50 border-l-4 border-red-400 text-red-800 p-6 rounded max-w-lg mx-auto text-center text-lg font-semibold my-6">
                No academic years found. Please create an academic year first.
            </div>
        @else
            <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-2">

                <!-- Academic Year Dropdown -->
                <form method="GET" action="{{ route('admin.sectioning.grade.view', $gradeLevel) }}"
                      class="flex items-center gap-2">
                    <label for="academic_year_id" class="font-semibold text-gray-700">Academic Year:</label>
                    <select name="academic_year_id" id="academic_year_id"
                            class="rounded-lg border-gray-300 py-2 px-3"
                            onchange="this.form.submit()">
                        @foreach ($academicYears as $year)
                            <option value="{{ $year->id }}" {{ $selectedAcademicYear->id == $year->id ? 'selected' : '' }}>
                                {{ $year->year_label }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <div class="flex gap-2">
                    <!-- Auto-Section Button -->
                    <form method="POST" action="{{ route('admin.sectioning.auto_section', $gradeLevel) }}" class="mt-2 sm:mt-0">
                        @csrf
                        <input type="hidden" name="academic_year_id" value="{{ $selectedAcademicYear->id }}">
                        <button type="submit"
                                @if ($selectedAcademicYear->id != $currentAcademicYear->id) disabled @endif
                                title="@if ($selectedAcademicYear->id != $currentAcademicYear->id) Only allowed for the current academic year @endif"
                                class="flex items-center gap-2 bg-blue-600 text-white font-semibold px-6 py-2 rounded hover:bg-blue-700 transition focus:outline-none focus:ring-2 focus:ring-blue-400 disabled:bg-gray-400 disabled:cursor-not-allowed">
                            <i class="bi bi-magic"></i>
                            Auto Section Grade {{ $gradeLevel }}
                        </button>
                    </form>
                    
                    <!-- Manual Section Button -->
                    <button onclick="openManualSectionModal()"
                            class="flex items-center gap-2 bg-green-600 text-white font-semibold px-6 py-2 rounded hover:bg-green-700 transition focus:outline-none focus:ring-2 focus:ring-green-400 mt-2 sm:mt-0">
                        <i class="bi bi-person-plus"></i>
                        Manual Assign
                    </button>
                </div>

                <!-- Auto-Section Button for BOTH 11 & 12 -->
                {{-- <form method="GET" action="{{ route('admin.sectioning.auto_section_all') }}" class="mt-2 sm:mt-0">
                    @csrf
                    <input type="hidden" name="academic_year_id" value="{{ $selectedAcademicYear->id }}">
                    <button type="submit"
                            @if ($selectedAcademicYear->id != $currentAcademicYear->id) disabled @endif
                            title="@if ($selectedAcademicYear->id != $currentAcademicYear->id) Only allowed for the current academic year @endif"
                            class="flex items-center gap-2 bg-green-600 text-white font-semibold px-6 py-2 rounded hover:bg-green-700 transition focus:outline-none focus:ring-2 focus:ring-green-400 disabled:bg-gray-400 disabled:cursor-not-allowed">
                        <svg fill="none" viewBox="0 0 24 24" class="w-4 h-4" stroke="currentColor">
                            <path stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Auto Section All (Grades 11 & 12)
                    </button>
                </form> --}}

            </div>

            <!-- {{-- Flash Message --}} -->
            <!-- @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded shadow">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-800 rounded shadow">
                    {{ session('error') }}
                </div>
            @endif -->

            
            <div class="space-y-6">
                @forelse ($clusters as $key => $cluster)
                    <div x-data="{ 
                        open: false, 
                        filter: '', 
                        clearFilter() { this.filter = '' }, 
                        get matchCount() {
                            let count = 0;
                            $el.querySelectorAll('.student-row').forEach(row => {
                                if (!this.filter || row.innerText.toLowerCase().includes(this.filter.toLowerCase())) count++;
                            });
                            return count;
                        }
                    }"
                         class="rounded-lg bg-blue-50/25 border border-blue-100 mb-4">

                        <!-- Collapsible Cluster Card -->
                        <button @click="open = !open"
                                class="w-full flex items-center bg-blue-100/90 hover:bg-blue-200 rounded-t-lg px-6 py-4 shadow-sm border-b border-blue-100 transition">
                            <span class="flex-1 font-semibold text-blue-700 text-left">
                                Cluster: {{ $cluster->name ?? $cluster->id }}
                            </span>

                            <span :class="{ 'rotate-180': open }" class="ml-auto transition-transform">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 9l-7 7-7-7"/>
                                </svg>
                            </span>
                        </button>

                        <!-- Cluster Details/Section List -->
                        <div x-show="open" x-transition class="p-0 bg-white rounded-b-lg">
                            <div class="flex flex-col md:flex-row md:items-center gap-2 p-4">
                                <input
                                    class="w-full md:w-64 px-3 py-2 border border-blue-200 rounded focus:ring-2 focus:ring-blue-200 focus:outline-none text-sm"
                                    x-model="filter" type="text" placeholder="Search students in cluster...">
                                <template x-if="filter">
                                    <button type="button" @click="clearFilter"
                                            class="text-xs text-blue-500 hover:text-blue-700 px-2 py-1">Clear
                                    </button>
                                </template>
                                <span class="text-xs text-gray-500 ml-auto"
                                      x-text="matchCount + ' match' + (matchCount === 1 ? '' : 'es')"></span>
                            </div>

                 @php
    // Get all students assigned to sections for this cluster and academic year
    $sectionAssignments = \App\Models\StudentSectionAssignment::where('academic_year_id', $selectedAcademicYear->id)
        ->whereHas('section', function($q) use ($gradeLevel) {
            $q->where('grade_level', $gradeLevel);
        })
        ->whereHas('student.enrollments', function($q) use ($cluster, $selectedAcademicYear) {
            $q->where('cluster_id', $cluster->id)
              ->where('academic_year_id', $selectedAcademicYear->id);
        })
        ->with(['student', 'section'])
        ->get()
        ->unique(function($assignment) {
            return $assignment->student_id . '-' . $assignment->section_id;
        });

    // Group by section name
    $groupedBySection = $sectionAssignments
        ->groupBy(function ($assignment) {
            return $assignment->section ? $assignment->section->name : 'Unassigned';
        })
        ->map(function($assignments) {
            return $assignments->pluck('student')->unique('id');
        })
        ->sortKeys();
@endphp

                            <div class="space-y-6 px-2 pb-4">
                                @forelse ($groupedBySection as $sectionName => $studentsInSection)
                                    @php
                                        // Get section object from the first student's assignment
                                        $firstStudent = $studentsInSection->first();
                                        $sectionObj = null;
                                        if ($firstStudent) {
                                            $assignment = \App\Models\StudentSectionAssignment::where('student_id', $firstStudent->id)
                                                ->where('academic_year_id', $selectedAcademicYear->id)
                                                ->with('section')
                                                ->first();
                                            $sectionObj = $assignment?->section;
                                        }
                                    @endphp

                                    <div class="bg-white border border-blue-100 rounded shadow-md p-0">
                                        <div class="flex items-center bg-blue-50/50 px-4 py-2 rounded-t"
                                             x-data="{ editing: false, value: '{{ $sectionName }}', original: '{{ $sectionName }}' }">

                                            {{-- Section Name --}}
                                            <h3 class="flex-1 text-blue-900 font-bold tracking-wide uppercase text-base">
                                                <span x-show="!editing">Section: <span x-text="value"></span></span>

                                                @if ($sectionObj)
                                                    <form x-show="editing" method="POST"
                                                          action="{{ route('admin.sectioning.update_section_name', $sectionObj->id) }}"
                                                          @submit="return confirm('Are you sure you want to change the section name?')">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="text" name="name" x-model="value"
                                                               class="border px-2 py-1 rounded text-sm"
                                                               @keydown.enter.prevent="$el.form.submit()">
                                                        <button type="submit"
                                                                x-show="value !== original && value.trim() !== ''"
                                                                class="bg-green-500 text-white px-3 py-1 rounded ml-2 hover:bg-green-600 transition">
                                                            Save
                                                        </button>
                                                        <button type="button"
                                                                @click="editing = false; value = original"
                                                                class="bg-gray-300 text-gray-800 px-3 py-1 rounded ml-1 hover:bg-gray-400 transition">
                                                            Cancel
                                                        </button>
                                                    </form>
                                                @endif
                                            </h3>

                                            <!-- Edit Button only if we have a section -->
                                            @if ($sectionObj)
                                                <button x-show="!editing"
                                                        @click="editing = true"
                                                        class="bg-yellow-400 text-gray-900 text-sm px-3 py-1 rounded hover:bg-yellow-500 transition">
                                                    Edit
                                                </button>
                                            @endif

                                            {{-- Adviser Button --}}
                                            @php
                                                $currentAdviser = $sectionObj?->adviser;
                                                $availableTeachers = $allTeachers->filter(function ($teacher) use ($adviserIds, $currentAdviser) {
                                                    return $teacher->id == $currentAdviser?->id || !in_array($teacher->id, $adviserIds);
                                                });
                                            @endphp
                                            <button onclick="openAdviserModal({{ $sectionObj?->id ?? 0 }})"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-sm transition-colors ml-4">
                                                <i class="bi bi-person-plus"></i>
                                                {{ $currentAdviser ? $currentAdviser->last_name . ', ' . $currentAdviser->first_name : 'Assign Adviser' }}
                                            </button>
                                            
                                            {{-- Adviser Modal --}}
                                            <div id="adviser-modal-{{ $sectionObj?->id ?? 0 }}"
                                                class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                                                <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
                                                    <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-3 rounded-t-lg">
                                                        <div class="flex items-center justify-between">
                                                            <div class="flex items-center gap-2">
                                                                <i class="bi bi-person-workspace text-white"></i>
                                                                <h3 class="font-semibold text-sm">Assign Adviser</h3>
                                                            </div>
                                                            <button onclick="closeAdviserModal({{ $sectionObj?->id ?? 0 }})" class="text-white hover:text-blue-200">
                                                                <i class="bi bi-x text-lg"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <form action="{{ route('admin.sectioning.assign_adviser') }}" method="POST" class="p-4">
                                                        @csrf
                                                        <input type="hidden" name="section_id" value="{{ $sectionObj?->id }}">
                                                        <div class="mb-4">
                                                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Teacher</label>
                                                            <select name="adviser_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
                                                                <option value="">-- Select Adviser --</option>
                                                                @foreach ($availableTeachers as $teacher)
                                                                    <option value="{{ $teacher->id }}"
                                                                        {{ $teacher->id == $currentAdviser?->id ? 'selected' : '' }}>
                                                                        {{ $teacher->last_name }}, {{ $teacher->first_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="flex justify-end gap-2">
                                                            <button type="button" onclick="closeAdviserModal({{ $sectionObj?->id ?? 0 }})"
                                                                class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1.5 rounded text-sm">
                                                                Cancel
                                                            </button>
                                                            <button type="submit"
                                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-sm">
                                                                <i class="bi bi-check"></i> Assign
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Student tables --}}
                                        <div class="md:flex gap-6 p-4">
                                            @foreach (['Male' => 'bg-blue-50', 'Female' => 'bg-pink-50'] as $sexValue => $bg)
                                                @php
                                                    $genderList = $studentsInSection
                                                        ->where('sex', $sexValue)
                                                        ->sortBy([
                                                            fn($a, $b) => strnatcasecmp($a->last_name ?? '', $b->last_name ?? '')
                                                                ?: strnatcasecmp($a->first_name ?? '', $b->first_name ?? ''),
                                                        ]);
                                                @endphp
                                                <div class="md:w-1/2 my-2">
                                                    <div class="flex items-center gap-2 mb-1">
                                                        <span
                                                            class="font-semibold capitalize px-2 py-1 rounded {{ $sexValue === 'Male' ? 'bg-blue-200 text-blue-800' : 'bg-pink-200 text-pink-800' }}">
                                                            {{ $sexValue }}
                                                        </span>
                                                        <span
                                                            class="inline-block text-xs px-2 py-0.5 rounded-full {{ $sexValue === 'Male' ? 'bg-blue-100 text-blue-600' : 'bg-pink-100 text-pink-600' }}">
                                                            {{ $genderList->count() }}
                                                        </span>
                                                    </div>
                                                    <div class="overflow-x-auto rounded">
                                                        <table class="w-full text-xs {{ $bg }}">
                                                            <thead>
                                                                <tr>
                                                                    <th class="px-2 py-2 text-left font-medium text-gray-600">#</th>
                                                                    <th class="px-2 py-2 text-left font-medium text-gray-600">Name</th>
                                                                    <th class="px-2 py-2 text-center font-medium text-gray-600">LRN</th>
                                                                    <th class="px-2 py-2 text-center font-medium text-gray-600">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @php $visibleIndex = 1; @endphp
                                                                @forelse ($genderList as $student)
                                                                    <tr class="student-row"
                                                                        x-show="!filter || (
                                                                            '{{ strtolower($student->last_name . ', ' . $student->first_name) }}'.includes(filter.toLowerCase()) ||
                                                                            '{{ strtolower($student->LRN) }}'.includes(filter.toLowerCase())
                                                                        )">
                                                                        <td class="px-2 py-1">{{ $visibleIndex++ }}</td>
                                                                        <td class="px-2 py-1 font-medium text-blue-900 whitespace-nowrap">
                                                                            {{ $student->last_name }}, {{ $student->first_name }}
                                                                        </td>
                                                                        <td class="px-2 py-1 text-center">{{ $student->LRN ?? '—' }}</td>
                                                                        <td class="px-2 py-1 text-center">
                                                                            <form method="POST" action="{{ route('admin.sectioning.unassign_student') }}" class="inline">
                                                                                @csrf
                                                                                <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                                                <input type="hidden" name="academic_year_id" value="{{ $selectedAcademicYear->id }}">
                                                                                <input type="hidden" name="grade_level" value="{{ $gradeLevel }}">
                                                                                <button type="submit" 
                                                                                    onclick="return confirm('Are you sure you want to unassign {{ $student->first_name }} {{ $student->last_name }} from this section?')"
                                                                                    class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">
                                                                                    <i class="bi bi-x"></i>
                                                                                </button>
                                                                            </form>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="4" class="text-gray-400 px-2 py-4">
                                                                            No {{ strtolower($sexValue) }} students.
                                                                        </td>
                                                                    </tr>
                                                                @endforelse
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            @endforeach

                                            {{-- Other/Unspecified --}}
                                            @php
                                                $otherGenders = $studentsInSection
                                                    ->filter(fn($s) => !in_array($s->sex, ['Male', 'Female']))
                                                    ->sortBy([
                                                        fn($a, $b) => strnatcasecmp($a->last_name ?? '', $b->last_name ?? '')
                                                            ?: strnatcasecmp($a->first_name ?? '', $b->first_name ?? ''),
                                                    ]);
                                            @endphp

                                            @if ($otherGenders->count())
                                                <div class="md:w-1/2 my-2">
                                                    <div class="flex items-center gap-2 mb-1">
                                                        <span class="font-semibold px-2 py-1 rounded bg-gray-200 text-gray-800">
                                                            Other/Unspecified
                                                        </span>
                                                        <span
                                                            class="inline-block text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">
                                                            {{ $otherGenders->count() }}
                                                        </span>
                                                    </div>
                                                    <div class="overflow-x-auto rounded">
                                                        <table class="w-full text-xs bg-gray-50">
                                                            <thead>
                                                            <tr>
                                                                <th class="px-2 py-2 text-left font-medium text-gray-600">#</th>
                                                                <th class="px-2 py-2 text-left font-medium text-gray-600">Name</th>
                                                                <th class="px-2 py-2 text-center font-medium text-gray-600">LRN</th>
                                                                    <th class="px-2 py-2 text-center font-medium text-gray-600">Action</th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                                @php $visibleIndex = 1; @endphp
                                                                @forelse ($otherGenders as $student)
                                                                    <tr class="student-row"
                                                                        x-show="!filter || (
                                                                            '{{ strtolower($student->last_name . ', ' . $student->first_name) }}'.includes(filter.toLowerCase()) ||
                                                                            '{{ strtolower($student->LRN) }}'.includes(filter.toLowerCase())
                                                                        )">
                                                                        <td class="px-2 py-1">{{ $visibleIndex++ }}</td>
                                                                        <td class="px-2 py-1 font-medium text-blue-900 whitespace-nowrap">
                                                                            {{ $student->last_name }}, {{ $student->first_name }}
                                                                        </td>
                                                                        <td class="px-2 py-1 text-center">{{ $student->LRN ?? '—' }}</td>
                                                                        <td class="px-2 py-1 text-center">
                                                                            <form method="POST" action="{{ route('admin.sectioning.unassign_student') }}" class="inline">
                                                                                @csrf
                                                                                <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                                                <input type="hidden" name="academic_year_id" value="{{ $selectedAcademicYear->id }}">
                                                                                <input type="hidden" name="grade_level" value="{{ $gradeLevel }}">
                                                                                <button type="submit" 
                                                                                    onclick="return confirm('Are you sure you want to unassign {{ $student->first_name }} {{ $student->last_name }} from this section?')"
                                                                                    class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">
                                                                                    <i class="bi bi-x"></i>
                                                                                </button>
                                                                            </form>
                                                                        </td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="4" class="text-gray-400 px-2 py-4">No students.</td>
                                                                    </tr>
                                                                @endforelse
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-6 text-gray-500">
                                        No students in this cluster.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @empty
                   @php
    // Debug: Check all enrollments for this grade/year
    $allEnrollments = \App\Models\StudentEnrollment::where('academic_year_id', $selectedAcademicYear->id)
        ->where('grade_level', $gradeLevel)
        ->with('student', 'cluster')
        ->get();
    
    $enrolledCount = $allEnrollments->where('is_enrolled', 1)->count();
    $totalCount = $allEnrollments->count();
    
    // Count students without section assignments
    $unplottedCount = $allEnrollments->filter(function($enrollment) {
        return $enrollment->is_enrolled == 1 && 
               $enrollment->student && 
               $enrollment->student->sectionAssignments->isEmpty();
    })->count();
    
    // Count students without clusters
    $noClusterCount = $allEnrollments->where('is_enrolled', 1)->whereNull('cluster_id')->count();
@endphp

<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <div class="text-center">
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
            <h3 class="text-lg font-semibold text-yellow-800 mb-2">
                <i class="bi bi-exclamation-triangle"></i>
                No clusters found for Grade {{ $gradeLevel }}
            </h3>
            <p class="text-yellow-700">Academic Year: {{ $selectedAcademicYear->year_label }}</p>
        </div>
        
        <!-- Debug Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="text-2xl font-bold text-blue-900">{{ $totalCount }}</div>
                <div class="text-sm text-blue-600">Total Enrollments</div>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="text-2xl font-bold text-green-900">{{ $enrolledCount }}</div>
                <div class="text-sm text-green-600">Enrolled Students</div>
            </div>
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div class="text-2xl font-bold text-orange-900">{{ $noClusterCount }}</div>
                <div class="text-sm text-orange-600">No Cluster Assigned</div>
            </div>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="text-2xl font-bold text-red-900">{{ $unplottedCount }}</div>
                <div class="text-sm text-red-600">Unplotted Students</div>
            </div>
        </div>
        
        @if ($enrolledCount > 0)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                <h4 class="font-semibold text-blue-800 mb-2">Next Steps:</h4>
                <div class="text-sm text-blue-700 space-y-1">
                    @if ($noClusterCount > 0)
                        <p>• {{ $noClusterCount }} students need cluster assignment</p>
                    @endif
                    @if ($unplottedCount > 0)
                        <p>• {{ $unplottedCount }} students need section assignment</p>
                    @endif
                    <p>• Click "Auto Section Grade {{ $gradeLevel }}" to automatically organize students</p>
                </div>
            </div>
        @else
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <p class="text-gray-600">No enrolled students found for this academic year and grade level.</p>
            </div>
        @endif
        
        @php
            $studentsWithSections = \App\Models\StudentSectionAssignment::where('academic_year_id', $selectedAcademicYear->id)
                ->whereHas('section', function($q) use ($gradeLevel) {
                    $q->where('grade_level', $gradeLevel);
                })
                ->with(['student', 'section'])
                ->get()
                ->unique('student_id');
        @endphp
        
        @if($studentsWithSections->count() > 0)
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mt-4">
                <h3 class="font-semibold text-gray-900 mb-3 flex items-center gap-2">
                    <i class="bi bi-people text-blue-600"></i>
                    Students Assigned to Sections ({{ $studentsWithSections->count() }} students)
                </h3>
                
                @foreach($studentsWithSections->groupBy('section.name') as $sectionName => $assignments)
                    <div class="mb-4 bg-gray-50 rounded-lg p-3">
                        <h4 class="font-medium text-gray-800 mb-2">{{ $sectionName }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach(['Male', 'Female'] as $gender)
                                @php
                                    $genderStudents = $assignments->filter(function($assignment) use ($gender) {
                                        return $assignment->student->sex === $gender;
                                    });
                                @endphp
                                <div>
                                    <h5 class="text-sm font-medium text-gray-700 mb-2">{{ $gender }} ({{ $genderStudents->count() }})</h5>
                                    @if($genderStudents->count() > 0)
                                        <div class="space-y-1">
                                            @foreach($genderStudents as $assignment)
                                                <div class="text-sm text-gray-600 bg-white rounded px-2 py-1">
                                                    {{ $assignment->student->last_name }}, {{ $assignment->student->first_name }}
                                                    <span class="text-xs text-gray-500">({{ $assignment->student->LRN }})</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-sm text-gray-500 italic">No {{ strtolower($gender) }} students</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
                @endforelse
            </div>
        @endif
</div>

<!-- Manual Section Assignment Modal -->
<div id="manual-section-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
        <div class="bg-gradient-to-r from-green-600 to-green-700 text-white px-4 py-3 rounded-t-lg">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="bi bi-person-plus text-white"></i>
                    <h3 class="font-semibold text-sm text-black">Manual Section Assignment - Grade {{ $gradeLevel }}</h3>
                </div>
                <button onclick="closeManualSectionModal()" class="text-white hover:text-green-200">
                    <i class="bi bi-x text-lg"></i>
                </button>
            </div>
        </div>
        <div class="p-4">
            @php
                $unassignedStudents = \App\Models\StudentEnrollment::where('academic_year_id', $selectedAcademicYear->id)
                    ->where('grade_level', $gradeLevel)
                    ->where('is_enrolled', 1)
                    ->with('student')
                    ->get()
                    ->filter(function($enrollment) {
                        return $enrollment->student && 
                               ($enrollment->student->sectionAssignments->isEmpty() || 
                                $enrollment->cluster_id === null);
                    });
                    
                $existingSections = \App\Models\Section::where('academic_year_id', $selectedAcademicYear->id)
                    ->where('grade_level', $gradeLevel)
                    ->get();
            @endphp
            
            @if($unassignedStudents->count() > 0)
                <form action="{{ route('admin.sectioning.manual_assign') }}" method="POST">
                    @csrf
                    <input type="hidden" name="academic_year_id" value="{{ $selectedAcademicYear->id }}">
                    <input type="hidden" name="grade_level" value="{{ $gradeLevel }}">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Section</label>
                        <select name="section_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
                            <option value="">-- Select Section --</option>
                            @foreach($existingSections as $section)
                                <option value="{{ $section->id }}">{{ $section->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Students</label>
                        <div class="max-h-60 overflow-y-auto border border-gray-300 rounded-lg p-3">
                            @foreach($unassignedStudents as $enrollment)
                                <label class="flex items-center gap-2 p-2 hover:bg-gray-50 rounded">
                                    <input type="checkbox" name="student_ids[]" value="{{ $enrollment->student->id }}" class="rounded">
                                    <span class="text-sm">{{ $enrollment->student->last_name }}, {{ $enrollment->student->first_name }}</span>
                                    <span class="text-xs text-gray-500">({{ $enrollment->student->LRN }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeManualSectionModal()"
                            class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded text-sm">
                            Cancel
                        </button>
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm">
                            <i class="bi bi-check"></i> Assign Students
                        </button>
                    </div>
                </form>
            @else
                <div class="text-center py-8">
                    <i class="bi bi-check-circle text-green-500 text-4xl mb-2"></i>
                    <p class="text-gray-600">All students are already assigned to sections.</p>
                    <button onclick="closeManualSectionModal()" class="mt-4 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded text-sm">
                        Close
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

</div>

<script src="https://unpkg.com/alpinejs" defer></script>
<script>
  function openAdviserModal(sectionId) {
    document.getElementById(`adviser-modal-${sectionId}`).classList.remove('hidden');
  }

  function closeAdviserModal(sectionId) {
    document.getElementById(`adviser-modal-${sectionId}`).classList.add('hidden');
  }
  
  function openManualSectionModal() {
    document.getElementById('manual-section-modal').classList.remove('hidden');
  }

  function closeManualSectionModal() {
    document.getElementById('manual-section-modal').classList.add('hidden');
  }
</script>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            @if (session('success'))
                showToast(@json(session('success')), 'success');
            @elseif (session('error'))
                showToast(@json(session('error')), 'error');
            @endif
        });
    </script>
@endsection
