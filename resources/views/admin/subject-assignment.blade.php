@extends('layouts.app')

@section('content')
<div class="w-full space-y-2">

    <!-- Dashboard Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="bg-white/20 p-2 rounded-lg">
                    <i class="bi bi-puzzle text-white"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white">Subject Assignment</h1>
                    <p class="text-blue-100 text-xs">Manage section subjects and teacher assignments</p>
                </div>
            </div>
            <div class="text-right text-white">
                <p class="text-xs opacity-90">{{ now()->format('M j, Y') }}</p>
                <p class="text-xs opacity-75">{{ now()->format('g:i A') }}</p>
            </div>
        </div>
    </div>

    {{-- ERRORS --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 border border-red-200 rounded-lg p-4 shadow-sm">
            <div class="flex items-center mb-2">
                <i class="bi bi-exclamation-triangle-fill mr-2"></i>
                <h4 class="font-semibold">Please fix the following errors:</h4>
            </div>
            <ul class="pl-6 list-disc space-y-1">
                @foreach ($errors->all() as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Section Info & Controls -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-building text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">
                        Section: {{ $section->name }}
                    </h2>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">
                            {{ $section->cluster->name ?? 'No Cluster' }}
                        </span>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                            Grade {{ $section->grade_level }}
                        </span>
                    </div>
                </div>
            </div>
            
            <form method="GET" class="flex flex-wrap gap-3 items-center">
                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">Section:</label>
                    <select name="section_id" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        onchange="if(this.value) window.location.href=this.value">
                        @foreach ($sections as $sec)
                            <option value="{{ route('sectionsubjectassign.sectionsubjectassign.sections.show', $sec->id) }}"
                                @selected($section->id == $sec->id)>{{ $sec->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">Year:</label>
                    <select name="academic_year_id" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        onchange="this.form.submit()">
                        @foreach ($academicYears as $year)
                            <option value="{{ $year->id }}" @selected(request('academic_year_id', $currentAcademicYearId) == $year->id)>
                                {{ $year->year_label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="flex items-center gap-2">
                    <label class="text-sm font-medium text-gray-700">Semester:</label>
                    <select name="semester" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onchange="this.form.submit()">
                        <option value="1" @selected(request('semester', $currentSemester) == '1')>1st Sem</option>
                        <option value="2" @selected(request('semester', $currentSemester) == '2')>2nd Sem</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-green-100 p-2 rounded-lg">
                    <i class="bi bi-printer text-green-600"></i>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Quick Actions</h3>
                    <p class="text-gray-600 text-sm">Print reports and manage assignments</p>
                </div>
            </div>
            <button 
                onclick="printStudentGrades()" 
                class="bg-green-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-green-700 transition-all duration-200 shadow-md hover:shadow-lg flex items-center gap-2">
                <i class="bi bi-printer"></i>
                Print Student Grades
            </button>
        </div>
    </div>


    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        <!-- LEFT COLUMN - Subjects -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="bg-gray-50 p-4 border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div class="bg-blue-600 p-2 rounded-lg">
                            <i class="bi bi-book text-white"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-lg text-gray-900">Subjects & Teachers</h3>
                            <p class="text-gray-600 text-sm">Manage subject assignments</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">

                    @php
                        $subjectsForSection = $sectionSubjects->mapWithKeys(fn($ss) => [$ss->id => $ss]);
                    @endphp

                    @if ($subjectsForSection->isEmpty())
                        <div class="text-gray-500 text-center py-12 italic">No subjects assigned.</div>
                    @else
                        <div class="flex flex-col gap-4">
                            @foreach ($subjectsForSection as $ss)
                                @php
                                    $assignedSubject = $ss->assignedSubject ?? null;
                                    $subject = $assignedSubject->subject ?? null;
                                    $isCore = $subject && get_class($subject) === \App\Models\CoreSubject::class;
                                    $isElective =
                                        $assignedSubject &&
                                        class_basename($assignedSubject->subject_type) === 'Elective';
                                    $subjectLabel = $subject
                                        ? ($isCore
                                            ? "{$subject->code} - {$subject->title}"
                                            : $subject->name)
                                        : null;
                                    $teacher = $ss->employee;
                                    $teachersString = $teacher
                                        ? collect([
                                            $teacher->first_name,
                                            $teacher->middle_name,
                                            $teacher->last_name,
                                            $teacher->suffix,
                                        ])
                                            ->filter()
                                            ->implode(' ')
                                        : null;
                                @endphp

                                <div
                                    class="border rounded-xl p-4 shadow-sm
                                            {{ !$assignedSubject ? 'border-yellow-400 bg-yellow-50' : 'border-blue-100 bg-blue-50' }}">
                                    {{-- Subject Title + Remove button --}}
                                    <div class="flex justify-between items-center mb-1">
                                        <h4 class="font-bold text-blue-900 text-sm">
                                            {{ $subjectLabel ?? 'Elective: TBA' }}
                                        </h4>
                                        @if ($isElective || !$assignedSubject)
                                            <form
                                                action="{{ route('sectionsubjectassign.sectionsubject.removeElective', [$section->id, $ss->id]) }}"
                                                method="POST" onsubmit="return confirm('Unassign this elective?');" class="ml-2">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-xs text-red-500 hover:text-red-700">✖</button>
                                            </form>
                                        @endif
                                    </div>

                                    <span class="text-xs uppercase tracking-wide text-blue-700">
                                        {{ $assignedSubject ? class_basename($assignedSubject->subject_type) : 'Elective (TBA)' }}
                                    </span>

                                    {{-- Elective: TBA subject select --}}
                                    @if (!$assignedSubject)
                                        <form method="POST"
                                            action="{{ route('sectionsubjectassign.sectionsubject.assign', [$section->id, $ss->id]) }}"
                                            class="mt-3">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="academic_year_id" value="{{ $currentAcademicYearId }}">
                                            <input type="hidden" name="semester" value="{{ $currentSemester }}">

                                            <div class="flex gap-2">
                                                <select name="assigned_subject_id" required
                                                    class="flex-1 border rounded px-2 py-1 text-xs" onchange="this.form.submit()">
                                                    <option value="">-- Choose Elective --</option>
                                                    @foreach (\App\Models\AssignedSubject::where('subject_type', 'App\Models\Elective')->get() as $elective)
                                                        <option value="{{ $elective->id }}">{{ $elective->subject->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <button type="submit"
                                                    class="bg-blue-600 text-white text-xs px-3 py-1 rounded hover:bg-blue-700">
                                                    Assign
                                                </button>
                                            </div>
                                        </form>
                                    @endif

                                    {{-- Teacher Management (Core + Elective both allowed) --}}
                                    @if ($assignedSubject)
                                       <div
                                        x-cloak
                                        x-data="teacherAssign({
                                            assigned: {{ $teachersString ? 'true' : 'false' }},
                                            name: '{{ $teachersString }}',
                                            assignUrl: '{{ route('sectionsubjectassign.sectionsubject.reassign', [$section->id, $ss->id]) }}',
                                            unassignUrl: '{{ route('sectionsubjectassign.sectionsubject.unassignTeacher', [$section->id, $ss->id]) }}'
                                        })"
                                        class="mt-2 text-sm"
                                    >
                                        <!-- Assigned -->
                                        <template x-if="assigned">
                                            <div class="flex justify-between items-center">
                                                <span class="text-blue-900">
                                                    <b>Teacher:</b> <span x-text="name"></span>
                                                </span>
                                                <button
                                                    @click="unassign"
                                                    class="text-xs text-red-500"
                                                >
                                                    <span x-show="!loading">✖ Teacher</span>
                                                    <span x-show="loading">Removing…</span>
                                                </button>
                                            </div>
                                        </template>

                                        <!-- Not Assigned -->
                                        <template x-if="!assigned">
                                            <div class="flex items-center gap-2">
                                                <select
                                                    x-ref="teacherSelect"
                                                    x-model="teacherId"
                                                    @change="assign"
                                                    class="border rounded px-2 py-1 text-xs"
                                                >
                                                    <option value="">Assign Teacher</option>
                                                    @foreach ($teachers as $emp)
                                                        <option value="{{ $emp->id }}">
                                                            {{ collect([$emp->first_name, $emp->middle_name, $emp->last_name, $emp->suffix])->filter()->implode(' ') }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span x-show="loading" class="text-xs text-blue-600">Saving…</span>
                                            </div>
                                        </template>
                                    </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN - Students -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="bg-gray-50 p-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="bg-purple-600 p-2 rounded-lg">
                                <i class="bi bi-people text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg text-gray-900">Enrolled Students</h3>
                                <p class="text-gray-600 text-sm">View and manage student grades</p>
                            </div>
                        </div>
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                            {{ $students->count() }} Students
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <div class="mb-4">
                        <div class="relative">
                            <input id="student-search" type="text" placeholder="Search student..."
                                class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 placeholder-gray-400"
                                oninput="filterStudents()">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="bi bi-search text-gray-400"></i>
                            </div>
                        </div>
                    </div>

                    @php
                        $studentGroups = $students->groupBy(fn($s) => $s->sex ?? 'Unspecified');

                        function studentFullName($student)
                        {
                            return collect([
                                $student->last_name,
                                $student->first_name,
                                $student->middle_name,
                                $student->suffix,
                            ])
                                ->filter()
                                ->implode(' ');
                        }
                    @endphp

                    <div id="student-list-root" class="flex flex-col gap-6">
                        @foreach ($studentGroups as $sex => $group)
                            @php $studentsSorted = $group->sortBy(fn($s) => strtolower(studentFullName($s))); @endphp
                            <div>
                                <h4 class="font-bold text-blue-600 text-sm uppercase mb-2">
                                    {{ $sex }} ({{ $studentsSorted->count() }})
                                </h4>
                                <div class="flex flex-col gap-2">
                                    @foreach ($studentsSorted as $student)
                                        @php
                                            $fullName = studentFullName($student) ?: '-';
                                            $assignments = $student_subject_assignments->where('student_id', $student->id);
                                        @endphp

                                        <div x-data="{ open: false }" class="bg-white border rounded-lg shadow-sm transition">
                                            <!-- Header -->
                                            <button @click="open = !open"
                                                class="flex justify-between items-center w-full px-4 py-3 text-left hover:bg-blue-50 transition">
                                                <div>
                                                    <p class="font-semibold text-blue-900">{{ $fullName }}</p>
                                                    <span class="block text-xs text-gray-500">ID: {{ $student->id }}</span>
                                                </div>
                                                <span class="text-sm text-blue-700 transition transform"
                                                    :class="open ? 'rotate-180' : ''">▼</span>
                                            </button>

                                            <!-- Grades Panel -->
                                            <div x-show="open" x-transition class="p-4 border-t bg-blue-50">
                                                @forelse($assignments as $a)
                                                    <div class="mb-3">
                                                        {{-- Subject + Teacher --}}
                                                        <div class="flex justify-between items-center mb-1">
                                                            <div>
                                                                <span class="font-medium text-blue-900">
                                                                    {{ $a->assignedSubject->subject->title ?? ($a->assignedSubject->subject->name ?? 'TBA') }}
                                                                </span>
                                                                @php
                                                                    // Lookup SectionSubject via map
                                                                    $ss = $sectionSubjectsMap[$a->assigned_subject_id] ?? null;
                                                                    $teacher = $ss?->employee;
                                                                    $teacherName = $teacher
                                                                        ? collect([
                                                                            $teacher->first_name,
                                                                            $teacher->middle_name,
                                                                            $teacher->last_name,
                                                                            $teacher->suffix,
                                                                        ])
                                                                            ->filter()
                                                                            ->implode(' ')
                                                                        : 'TBA';
                                                                @endphp
                                                                <div class="text-xs text-gray-500">
                                                                    Teacher: {{ $teacherName }}
                                                                </div>
                                                            </div>
                                                        </div>

                                                        {{-- Grades Table --}}
                                                        <table class="w-full text-xs border mt-2 text-center rounded">
                                                            <thead class="bg-blue-100 text-blue-800">
                                                                <tr>
                                                                    @if ($currentSemester == 1)
                                                                        <th class="px-2 py-1">Q1</th>
                                                                        <th class="px-2 py-1">Q2</th>
                                                                    @elseif ($currentSemester == 2)
                                                                        <th class="px-2 py-1">Q3</th>
                                                                        <th class="px-2 py-1">Q4</th>
                                                                    @endif
                                                                    <th class="px-2 py-1">Final</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                <tr class="bg-white">
                                                                    @php
                                                                        $grades = [$a->q1, $a->q2, $a->q3, $a->q4];
                                                                        $validGrades = array_filter($grades, fn($g) => $g !== null);
                                                                        $average = count($validGrades)
                                                                            ? round(array_sum($validGrades) / count($validGrades), 2)
                                                                            : null;
                                                                    @endphp
                                                                    @php
                                                                        $quartersToShow = $currentSemester == 1 ? ['q1', 'q2'] : ['q3', 'q4'];
                                                                    @endphp

                                                                    @foreach ($quartersToShow as $quarter)
                                                                        @php
                                                                            $gradeVal = $a->$quarter;
                                                                            $gradeClass =
                                                                                $gradeVal === null
                                                                                    ? 'text-gray-400'
                                                                                    : ($gradeVal >= 75
                                                                                        ? 'text-green-600 font-semibold'
                                                                                        : 'text-red-600 font-semibold');
                                                                        @endphp
                                                                        <td class="px-2 py-1 {{ $gradeClass }}">{{ $gradeVal ?? '-' }}</td>
                                                                    @endforeach

                                                                    <td
                                                                        class="px-2 py-1 {{ $average === null ? 'text-gray-400' : ($average >= 75 ? 'text-green-600 font-bold' : 'text-red-600 font-bold') }}">
                                                                        {{ $average ?? '-' }}
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @empty
                                                    <div class="text-gray-500 text-sm italic">
                                                        No subject assignments
                                                    </div>
                                                @endforelse
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- JS for filtering students --}}
    <script>
        function filterStudents() {
            let input = document.getElementById('student-search').value.toLowerCase();
            document.querySelectorAll('#student-list-root div[x-data]').forEach(card => {
                let name = card.querySelector('button div p')?.textContent.toLowerCase() || '';
                card.style.display = name.includes(input) ? '' : 'none';
            });
        }
    </script>

    <script>
function printStudentGrades() {
    let printWindow = window.open('', '', 'width=900,height=700');
    let content = `
        <html>
            <head>
                <title>Student Grades Report</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; color: #222; }
                    h1, h2 { text-align: center; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { border: 1px solid #ccc; padding: 6px; text-align: center; font-size: 13px; }
                    th { background-color: #f0f4ff; color: #003366; }
                    tr:nth-child(even) { background-color: #f9f9f9; }
                    .section-header { margin-top: 30px; font-weight: bold; color: #003366; font-size: 16px; }
                    .passed { color: green; font-weight: bold; }
                    .failed { color: red; font-weight: bold; }
                </style>
            </head>
            <body>
                <h1>{{ $section->name }} — Grade {{ $section->grade_level }}</h1>
                <h2>Student Grades Summary</h2>
    `;

    @foreach ($students as $student)
        @php
            $fullName = collect([$student->last_name, $student->first_name, $student->middle_name, $student->suffix])->filter()->implode(' ');
            $assignments = $student_subject_assignments->where('student_id', $student->id);
        @endphp
        content += `
            <div class="section-header">{{ $fullName }}</div>
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Teacher</th>
                            @if ($currentSemester == 1)
                                <th>Q1</th>
                                <th>Q2</th>
                            @elseif ($currentSemester == 2)
                                <th>Q3</th>
                                <th>Q4</th>
                            @endif
                        <th>Final Grade</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
        `;
        @foreach ($assignments as $a)
            @php
                $subjectName = $a->assignedSubject->subject->title ?? ($a->assignedSubject->subject->name ?? 'N/A');
                $grades = [$a->q1, $a->q2, $a->q3, $a->q4];
                $validGrades = array_filter($grades, fn($g) => $g !== null);
                $avg = count($validGrades) ? round(array_sum($validGrades) / count($validGrades), 2) : null;
                $remark = $avg === null ? '-' : ($avg >= 75 ? 'Passed' : 'Failed');
                $ss = $sectionSubjectsMap[$a->assigned_subject_id] ?? null;
                $teacher = $ss?->employee;
                $teacherName = $teacher
                    ? collect([$teacher->first_name, $teacher->middle_name, $teacher->last_name, $teacher->suffix])
                        ->filter()
                        ->implode(' ')
                    : 'TBA';
            @endphp
            content += `
                <tr>
                    <td>{{ $subjectName }}</td>
                    <td>{{ $teacherName }}</td>
                        @if ($currentSemester == 1)
                            <td>{{ $a->q1 ?? '-' }}</td>
                            <td>{{ $a->q2 ?? '-' }}</td>
                        @elseif ($currentSemester == 2)
                            <td>{{ $a->q3 ?? '-' }}</td>
                            <td>{{ $a->q4 ?? '-' }}</td>
                        @endif
                    <td>{{ $avg ?? '-' }}</td>
                    <td class="${{ $remark === 'Passed' ? "'passed'" : ($remark === 'Failed' ? "'failed'" : "''") }}">{{ $remark }}</td>
                </tr>
            `;
        @endforeach
        content += `
                </tbody>
            </table>
        `;
    @endforeach

    content += `
            </body>
        </html>
    `;

    printWindow.document.write(content);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
}
</script>

<style>
    [x-cloak] { display: none !important; }
</style>

{{-- Teacher Assign Logic (FIRST) --}}
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('teacherAssign', (config) => ({
        teacherId: '',
        assigned: config.assigned,
        name: config.name,
        loading: false,
        assignUrl: config.assignUrl,
        unassignUrl: config.unassignUrl,

        async assign() {
            if (!this.teacherId) return;

            this.loading = true;

            const formData = new FormData();
            formData.append('teacher_id', this.teacherId);
            formData.append('_method', 'PATCH');

            const res = await fetch(this.assignUrl, {
                method: 'POST', // 👈 IMPORTANT
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });

            if (res.ok) {
                const selectedOption =
                    this.$refs.teacherSelect.options[this.$refs.teacherSelect.selectedIndex];

                this.name = selectedOption.text.trim(); // 👈 SET NAME
                this.assigned = true;
            }

            this.loading = false;
        },

        async unassign() {
            if (!confirm('Unassign this teacher?')) return;

            this.loading = true;

            const formData = new FormData();
            formData.append('_method', 'DELETE');

            const res = await fetch(this.unassignUrl, {
                method: 'POST', // 👈 IMPORTANT
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            });

            if (res.ok) {
                this.assigned = false;
                this.teacherId = '';
                this.name = '';
            }

            this.loading = false;
        }
    }))
})
</script>

{{-- Alpine LAST --}}
<script src="//unpkg.com/alpinejs" defer></script>
@endsection