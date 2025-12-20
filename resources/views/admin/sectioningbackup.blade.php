@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto pt-8">

        {{-- Academic Year Exists? --}}
        @if ($academicYears->isEmpty())
            <div class="bg-red-50 border-l-4 border-red-400 text-red-800 p-6 rounded max-w-lg mx-auto text-center text-lg font-semibold my-6">
                No academic years found. Please create an academic year first.
            </div>
        @else
            <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-2">
                <!-- Academic Year Dropdown -->
                <form method="GET" action="{{ route('admin.sectioning.grade11.view') }}" class="flex items-center gap-2">
                    <label for="academic_year_id" class="font-semibold text-gray-700">Academic Year:</label>
                    <select name="academic_year_id" id="academic_year_id" class="rounded-lg border-gray-300 py-2 px-3"
                        onchange="this.form.submit()">
                        @foreach ($academicYears as $year)
                            <option value="{{ $year->id }}" {{ $selectedAcademicYear->id == $year->id ? 'selected' : '' }}>
                                {{ $year->year_label }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <!-- Auto-Section Button -->
                <form method="GET" action="{{ route('admin.sectioning.grade11.auto_section') }}" class="mt-2 sm:mt-0">
                    @csrf
                    <input type="hidden" name="academic_year_id" value="{{ $selectedAcademicYear->id }}">
                    <button type="submit" @if ($selectedAcademicYear->id != $currentAcademicYear->id) disabled @endif
                        title="@if ($selectedAcademicYear->id != $currentAcademicYear->id) Only allowed for the current academic year @endif"
                        class="flex items-center gap-2 bg-blue-600 text-white font-semibold px-6 py-2 rounded hover:bg-blue-700 transition focus:outline-none focus:ring-2 focus:ring-blue-400 disabled:bg-gray-400 disabled:cursor-not-allowed">
                        <svg fill="none" viewBox="0 0 24 24" class="w-4 h-4" stroke="currentColor">
                            <path stroke-width="2" d="M13 5l7 7m0 0l-7 7m7-7H6" />
                        </svg>
                        Auto Section Grade 11
                    </button>
                </form>
            </div>

            {{-- Flash Message --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded shadow">
                    {{ session('success') }}
                </div>
            @endif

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
                            <span class="text-xs text-blue-500 mx-2">
                                {{ $cluster->students->count() }} Students
                            </span>
                            <span :class="{ 'rotate-180': open }" class="ml-auto transition-transform">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </button>

                        <!-- Cluster Details/Section List -->
                        <div x-show="open" x-transition class="p-0 bg-white rounded-b-lg">
                            <div class="flex flex-col md:flex-row md:items-center gap-2 p-4">
                                <input class="w-full md:w-64 px-3 py-2 border border-blue-200 rounded focus:ring-2 focus:ring-blue-200 focus:outline-none text-sm"
                                    x-model="filter" type="text" placeholder="Search students in cluster...">
                                <template x-if="filter">
                                    <button type="button" @click="clearFilter" class="text-xs text-blue-500 hover:text-blue-700 px-2 py-1">Clear</button>
                                </template>
                                <span class="text-xs text-gray-500 ml-auto" x-text="matchCount + ' match' + (matchCount === 1 ? '' : 'es')"></span>
                            </div>

                            <div class="space-y-6 px-2 pb-4">
                                @php
                                    // Group by section
                                    $groupedBySection = $cluster->students
                                        ->groupBy(function ($student) {
                                            $section = $student->sectionAssignments->first()?->section;
                                            return $section ? $section->name : 'Unassigned';
                                        })
                                        ->sortKeys();
                                @endphp

                                @forelse ($groupedBySection as $sectionName => $studentsInSection)
                                    @php
                                        $sectionObj = $studentsInSection->first()?->sectionAssignments->first()?->section;
                                    @endphp

                                    <div class="bg-white border border-blue-100 rounded shadow-md p-0">
                                        <div class="flex items-center bg-blue-50/50 px-4 py-2 rounded-t"
                                             x-data="{ editing: false, value: '{{ $sectionName }}', original: '{{ $sectionName }}' }">
                                            
                                            {{-- Section Name --}}
<h3 class="flex-1 text-blue-900 font-bold tracking-wide uppercase text-base">
    <!-- Static text ALWAYS shown -->
    <span x-show="!editing">Section: <span x-text="value"></span></span>

    <!-- Editable form: only if sectionObj exists -->
    @if ($sectionObj)
        <form x-show="editing" method="POST"
            action="{{ route('admin.sectioning.update_section_name', $sectionObj->id) }}"
            @submit="return confirm('Are you sure you want to change the section name?')">
            @csrf
            @method('PUT')
            <input type="text" name="name" x-model="value"
                class="border px-2 py-1 rounded text-sm"
                @keydown.enter.prevent="$el.form.submit()">

            <!-- Save only if changed and not blank -->
            <button type="submit"
                x-show="value !== original && value.trim() !== ''"
                class="bg-green-500 text-white px-3 py-1 rounded ml-2 hover:bg-green-600 transition">
                Save
            </button>

            <!-- Cancel button -->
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

                                            {{-- Adviser Select --}}
                                            @php
                                                $currentAdviser = $sectionObj?->adviser_id;
                                                $availableTeachers = $allTeachers->filter(function ($teacher) use ($adviserIds, $currentAdviser) {
                                                    return $teacher->id == $currentAdviser || !in_array($teacher->id, $adviserIds);
                                                });
                                            @endphp
                                            <form action="{{ route('admin.sectioning.assign_adviser') }}" method="POST" class="flex items-center gap-2 ml-4">
                                                @csrf
                                                <input type="hidden" name="section_id" value="{{ $sectionObj?->id }}">
                                                <select name="adviser_id" class="text-sm border border-gray-300 rounded px-2 py-1"
                                                    onchange="this.form.submit()">
                                                    <option value="">-- Select Adviser --</option>
                                                    @foreach ($availableTeachers as $teacher)
                                                        <option value="{{ $teacher->id }}" {{ $teacher->id == $currentAdviser ? 'selected' : '' }}>
                                                            {{ $teacher->last_name }}, {{ $teacher->first_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        </div>

                                        {{-- Student tables remain unchanged --}}
                                        <div class="md:flex gap-6 p-4">
                                            @foreach (['Male' => 'bg-blue-50', 'Female' => 'bg-pink-50'] as $sexValue => $bg)
                                                @php
                                                    $genderList = $studentsInSection
                                                        ->where('sex', $sexValue)
                                                        ->sortBy([
                                                            fn($a, $b) => strnatcasecmp(
                                                                $a->last_name ?? '',
                                                                $b->last_name ?? '',
                                                            ) ?: strnatcasecmp($a->first_name ?? '', $b->first_name ?? ''),
                                                        ]);
                                                @endphp
                                                <div class="md:w-1/2 my-2">
                                                    <div class="flex items-center gap-2 mb-1">
                                                        <span class="font-semibold capitalize px-2 py-1 rounded {{ $sexValue === 'Male' ? 'bg-blue-200 text-blue-800' : 'bg-pink-200 text-pink-800' }}">{{ $sexValue }}</span>
                                                        <span class="inline-block text-xs px-2 py-0.5 rounded-full {{ $sexValue === 'Male' ? 'bg-blue-100 text-blue-600' : 'bg-pink-100 text-pink-600' }}">{{ $genderList->count() }}</span>
                                                    </div>
                                                    <div class="overflow-x-auto rounded">
                                                        <table class="w-full text-xs {{ $bg }}">
                                                            <thead>
                                                                <tr>
                                                                    <th class="px-2 py-2 text-left font-medium text-gray-600">#</th>
                                                                    <th class="px-2 py-2 text-left font-medium text-gray-600">Name</th>
                                                                    <th class="px-2 py-2 text-center font-medium text-gray-600">LRN</th>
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
                                                                        <td class="px-2 py-1 font-medium text-blue-900 whitespace-nowrap">{{ $student->last_name }}, {{ $student->first_name }}</td>
                                                                        <td class="px-2 py-1 text-center">{{ $student->LRN ?? '—' }}</td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="3" class="text-gray-400 px-2 py-4">No {{ strtolower($sexValue) }} students.</td>
                                                                    </tr>
                                                                @endforelse
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            @endforeach

                                            {{-- Other/Unspecified --}}
                                            @php
                                                $otherGenders = $studentsInSection->filter(fn($s) => !in_array($s->sex, ['Male', 'Female']))
                                                    ->sortBy([
                                                        fn($a, $b) => strnatcasecmp($a->last_name ?? '', $b->last_name ?? '') ?: strnatcasecmp($a->first_name ?? '', $b->first_name ?? ''),
                                                    ]);
                                            @endphp
                                            @if ($otherGenders->count())
                                                <div class="md:w-1/2 my-2">
                                                    <div class="flex items-center gap-2 mb-1">
                                                        <span class="font-semibold px-2 py-1 rounded bg-gray-200 text-gray-800">Other/Unspecified</span>
                                                        <span class="inline-block text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">{{ $otherGenders->count() }}</span>
                                                    </div>
                                                    <div class="overflow-x-auto rounded">
                                                        <table class="w-full text-xs bg-gray-50">
                                                            <thead>
                                                                <tr>
                                                                    <th class="px-2 py-2 text-left font-medium text-gray-600">#</th>
                                                                    <th class="px-2 py-2 text-left font-medium text-gray-600">Name</th>
                                                                    <th class="px-2 py-2 text-center font-medium text-gray-600">LRN</th>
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
                                                                        <td class="px-2 py-1 font-medium text-blue-900 whitespace-nowrap">{{ $student->last_name }}, {{ $student->first_name }}</td>
                                                                        <td class="px-2 py-1 text-center">{{ $student->LRN ?? '—' }}</td>
                                                                    </tr>
                                                                @empty
                                                                    <tr>
                                                                        <td colspan="3" class="text-gray-400 px-2 py-4">No students.</td>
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
                                    <div class="text-center py-6 text-gray-500">No students in this cluster.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 p-6 rounded max-w-lg mx-auto text-center text-lg font-semibold my-6">
                        No clusters or students found for this academic year.
                    </div>
                @endforelse
            </div>
        @endif

        <script src="https://unpkg.com/alpinejs" defer></script>
    </div>
@endsection