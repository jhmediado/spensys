@extends('layouts.app')

@section('content')
    {{-- ------- Place JS DEFS and COMPONENT FUNCTION FIRST! ------- --}}
    <script>
        window._gradeInputSections = @json($sectionSubjects->values());

        // Pass grading periods from settings 
        window._gradePeriods = {
            q1: { start: "{{ optional($settings)->q1_start?->format('Y-m-d') }}", end: "{{ optional($settings)->q1_end?->format('Y-m-d') }}" },
            q2: { start: "{{ optional($settings)->q2_start?->format('Y-m-d') }}", end: "{{ optional($settings)->q2_end?->format('Y-m-d') }}" },
            q3: { start: "{{ optional($settings)->q3_start?->format('Y-m-d') }}", end: "{{ optional($settings)->q3_end?->format('Y-m-d') }}" },
            q4: { start: "{{ optional($settings)->q4_start?->format('Y-m-d') }}", end: "{{ optional($settings)->q4_end?->format('Y-m-d') }}" },
        };

        function gradeInputUX(subjects) {
            return {
                subjects,
                quarters: ['q1', 'q2', 'q3', 'q4'],
                periods: window._gradePeriods,
                selectedId: subjects.length ? subjects[0].id : null,
                subjectTitle: "",
                groupedStudents: { male: [], female: [] },
                students: [], grades: {}, changed: {},
                anyErrors: false, error: "", saving: false, saved: false, loading: false,

                showBulkFill: false,
                bulkQuarter: '',
                bulkValue: '',

                // Quarter open helper (based on settings)
                isQuarterOpen(q) {
                    const p = this.periods[q];
                    if (!p.start || !p.end) return false;

                    const today = new Date();
                    const start = new Date(p.start);
                    const end = new Date(p.end);

                    // normalize all to midnight for safety
                    today.setHours(0, 0, 0, 0);
                    start.setHours(0, 0, 0, 0);
                    end.setHours(0, 0, 0, 0);

                    return today >= start && today <= end;
                },

                selectSubject(id) {
                    if (this.selectedId === id) return;
                    const unsaved = Object.values(this.changed).some(Boolean);
                    if (unsaved && !confirm('You have unsaved changes. Switch section and lose those changes?')) {
                        return;
                    }
                    this.selectedId = id;
                    this.groupedStudents = { male: [], female: [] };
                    this.students = [];
                    this.grades = {};
                    this.changed = {};
                    this.subjectTitle = "";
                    this.error = "";
                    this.anyErrors = false;
                    this.loadStudents();
                },

                exportStudentPDF(withGrades = false) {
                    const { jsPDF } = window.jspdf;
                    const doc = new jsPDF();
                    doc.setFontSize(14);
                    doc.text(this.subjectTitle || "Student List", 14, 16);

                    const columns = [
                        { header: "Student Name", dataKey: "student" },
                        { header: "Gender", dataKey: "sex" },
                        { header: "LRN", dataKey: "LRN" }
                    ];

                    if (withGrades) {
                        columns.push({ header: "Q1", dataKey: "q1" });
                        columns.push({ header: "Q2", dataKey: "q2" });
                        columns.push({ header: "Q3", dataKey: "q3" });
                        columns.push({ header: "Q4", dataKey: "q4" });
                    }

                    const data = [...this.groupedStudents.male, ...this.groupedStudents.female].map(row => {
                        let obj = { student: row.student, sex: row.sex, LRN: row.LRN };
                        if (withGrades) {
                            obj.q1 = row.q1 ?? "";
                            obj.q2 = row.q2 ?? "";
                            obj.q3 = row.q3 ?? "";
                            obj.q4 = row.q4 ?? "";
                        }
                        return obj;
                    });

                    doc.autoTable({
                        columns: columns,
                        body: data,
                        startY: 22,
                        theme: 'grid',
                        styles: { fontSize: 10 },
                        headStyles: { fillColor: [49, 79, 218] }
                    });

                    const filename = (this.subjectTitle ? this.subjectTitle.replace(/[^a-z0-9]+/gi, '_') : 'students') +
                        (withGrades ? "_with_grades" : "_list") + ".pdf";
                    doc.save(filename);
                },

                loadStudents() {
                    this.loading = true;
                    axios.get(`/teacher/gradeinput/students/${this.selectedId}`)
                        .then(({ data }) => {
                            // 🔥 always convert to arrays, even if PHP gave us objects
                            const male = Object.values(data.students.male || []);
                            const female = Object.values(data.students.female || []);

                            this.groupedStudents = { male, female };
                            this.students = [...male, ...female];

                            let subject = data.subject;
                            this.subjectTitle = subject.section + ', ' + subject.grade_level +
                                ' Semester ' + subject.semester + ': ' +
                                ((subject.name && subject.name.length) ? subject.name : (subject.title || ''));

                            this.grades = {};
                            this.changed = {};
                            this.students.forEach(row => {
                                this.grades[row.id] = {
                                    q1: row.q1 ?? '',
                                    q2: row.q2 ?? '',
                                    q3: row.q3 ?? '',
                                    q4: row.q4 ?? '',
                                };
                                this.changed[row.id] = false;
                            });
                        })
                        .catch(() => this.error = "Loading error")
                        .finally(() => this.loading = false);
                },

                init() {
                    if (this.selectedId) this.loadStudents();
                },

                invalid(rowId, q) {
                    const v = this.grades?.[rowId]?.[q];
                    if (v === '' || v === null) return false;
                    const n = Number(v);
                    return isNaN(n) || n < 0 || n > 100;
                },
                hasError(row) {
                    return this.quarters.some(q => this.invalid(row.id, q));
                },
                noteChange(rowId, q) {
                    this.changed[rowId] = true;
                    this.error = '';
                    this.anyErrors = !!this.students.find(row => this.hasError(row));
                },
                validateAndMaybeAutosave(rowId) {
                    this.anyErrors = !!this.students.find(row => this.hasError(row));
                    if (!this.hasError(this.students.find(r => r.id == rowId)) && this.changed[rowId]) {
                        this.saveOne(rowId);
                    }
                },
                jumpNext(rowId, q) {
                    let idx = this.students.findIndex(r => r.id == rowId);
                    let qx = this.quarters.indexOf(q);
                    if (qx < 3) {
                        document.getElementById(`gr_${rowId}_${this.quarters[qx + 1]}`)?.focus();
                    } else if (idx < this.students.length - 1) {
                        document.getElementById(`gr_${this.students[idx + 1].id}_q1`)?.focus();
                    }
                },

                saveOne(rowId) {
                    if (this.anyErrors) return;
                    this.saving = true;
                    axios.post(`/teacher/gradeinput/grades/${this.selectedId}`, { grades: { [rowId]: this.grades[rowId] } })
                        .then(() => {
                            this.saved = true;
                            window.dispatchEvent(new Event('saved'));
                            setTimeout(() => this.saved = false, 1400);
                            this.changed[rowId] = false;
                        })
                        .catch(() => this.error = "Save error")
                        .finally(() => this.saving = false);
                },
                saveAll() {
                    if (this.anyErrors) return;
                    this.saving = true;
                    axios.post(`/teacher/gradeinput/grades/${this.selectedId}`, { grades: this.grades })
                        .then(() => {
                            this.saved = true;
                            window.dispatchEvent(new Event('saved'));
                            setTimeout(() => this.saved = false, 1200);
                            this.changed = {};
                        })
                        .catch(() => this.error = "Save error")
                        .finally(() => this.saving = false);
                },

                bulkFill(q) {
                    if (!this.isQuarterOpen(q)) {
                        alert("Bulk fill for " + q.toUpperCase() + " is disabled. Grading period not open.");
                        return;
                    }
                    this.bulkQuarter = q;
                    this.bulkValue = '';
                    this.showBulkFill = true;
                    setTimeout(() => {
                        document.getElementById('bulk-fill-input')?.focus();
                    });
                },
                doBulkFill() {
                    if (this.bulkValue !== '') {
                        this.students.forEach(r => {
                            if (this.isQuarterOpen(this.bulkQuarter)) {
                                this.grades[r.id][this.bulkQuarter] = this.bulkValue;
                                this.changed[r.id] = true;
                            }
                        });
                        this.anyErrors = !!this.students.find(row => this.hasError(row));
                    }
                    this.showBulkFill = false;
                }
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    {{-- Toast Alert --}}
    <div x-data="{ showToast: false }" x-show="showToast || $store.grades?.saved" x-transition style="display: none;"
        @saved.window="showToast = true; setTimeout(()=>showToast=false,1200);"
        class="fixed bottom-6 right-6 bg-green-600 text-white px-5 py-3 rounded shadow-lg z-50">
        Grades saved!
    </div>

    <div class="max-w-auto mx-auto py-8" x-data="gradeInputUX(window._gradeInputSections)" x-init="init()">
        <h2 class="text-2xl font-bold mb-6">Input Grades</h2>

        <!-- Semester Filter -->
        <form method="GET" class="mb-4 flex gap-2 items-center">
            <label for="semester" class="text-gray-700 font-medium text-sm">Semester:</label>
            <select id="semester" name="semester" onchange="this.form.submit()"
                class="border rounded px-2 py-1 text-sm bg-white">
                <option value="1" {{ $currentSemester == 1 ? 'selected' : '' }}>1st Semester</option>
                <option value="2" {{ $currentSemester == 2 ? 'selected' : '' }}>2nd Semester</option>
            </select>
        </form>

        <!-- Dropdown: use no x-data here! (inherits from parent) -->
        <div class="mb-6 flex flex-col sm:flex-row gap-2 items-start sm:items-center">
            <label class="font-semibold text-gray-700 min-w-[8rem]">Subject/Section:</label>
            <div class="relative w-full max-w-lg" x-data="{
                        filter: '',
                        menuOpen: false,
                        filteredSubjects() {
                            if (!this.filter) return subjects;
                            return subjects.filter(s =>
                                (s.section?.name ?? '').toLowerCase().includes(this.filter.toLowerCase()) ||
                                (s.assigned_subject?.subject?.name ?? s.assigned_subject?.subject?.title ?? '').toLowerCase().includes(this.filter.toLowerCase()) ||
                                String(s.semester).includes(this.filter) ||
                                (s.academic_year?.year_label ?? '').toLowerCase().includes(this.filter.toLowerCase())
                            );
                        }
                    }">
                <button @click="menuOpen = !menuOpen" type="button"
                    class="flex items-center bg-white min-w-[16rem] border border-gray-300 shadow rounded px-4 py-2 text-left w-full focus:outline-none focus:ring-2 focus:ring-indigo-400"
                    x-text="
                                subjects.find(s=>s.id===selectedId)
                                    ? (
                                        (subjects.find(s=>s.id===selectedId).section?.name ?? '-') + ' (' +
                                        (subjects.find(s=>s.id===selectedId).academic_year?.year_label ?? '-') +
                                        ' S' + subjects.find(s=>s.id===selectedId).semester + ') - ' +
                                        (subjects.find(s=>s.id===selectedId).assigned_subject?.subject?.name
                                            ?? subjects.find(s=>s.id===selectedId).assigned_subject?.subject?.title ?? '-'
                                        )
                                    )
                                    : 'Select subject'
                            ">
                </button>
                <div x-show="menuOpen" @click.away="menuOpen=false" x-transition
                    class="absolute z-20 mt-2 bg-white rounded shadow-lg border border-gray-200 max-h-72 overflow-y-auto w-full">
                    <input x-model="filter" @keydown.escape="menuOpen=false" placeholder="Search subject..."
                        class="p-2 border-b w-full text-sm focus:outline-none" />
                    <template x-if="filteredSubjects().length==0">
                        <div class="p-3 text-gray-400">No results found.</div>
                    </template>
                    <template x-for="sub in filteredSubjects()" :key="sub.id">
                        <button @click="
                                        menuOpen=false;
                                        filter='';
                                        // Update parent's state:
                                        selectSubject(sub.id)
                                    " type="button" class="block w-full text-left p-2 hover:bg-indigo-50 transition"
                            :class="selectedId === sub.id ? 'bg-indigo-100 font-semibold text-indigo-800' : ''"
                            x-text="(sub.section?.name ?? '-') + ' (' + (sub.academic_year?.year_label ?? '-') + ' S' + sub.semester + ') - ' +
                                        (sub.assigned_subject?.subject?.name ?? sub.assigned_subject?.subject?.title ?? '-')">
                        </button>
                    </template>
                </div>
            </div>
        </div>
        <!-- Loader -->
        <template x-if="loading">
            <div class="my-12 flex flex-col items-center">
                <svg class="animate-spin h-8 w-8 text-indigo-500 mb-2" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                </svg>
                <span class="text-indigo-700 text-lg">Loading...</span>
            </div>
        </template>

        <!-- Grade Table -->
        <template x-if="!loading && (groupedStudents.male.length > 0 || groupedStudents.female.length > 0)">
            <div class="shadow rounded bg-white p-2 md:p-6 relative overflow-x-auto">
                <div class="mb-3 text-gray-700 flex items-center justify-between flex-wrap">
                    <div class="font-semibold text-lg">
                        <span x-text="subjectTitle"></span>
                        <span class="text-gray-400">(<span x-text="students.length"></span> students)</span>
                    </div>
                    <div>
                        <span x-show="saving" class="flex items-center text-indigo-700">Saving...</span>
                        <span x-show="saved" x-cloak class="ml-2 text-green-600">✓ Saved!</span>
                        <span x-show="error" class="ml-2 text-red-600" x-text="error"></span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-max w-full border-separate border-spacing-y-1">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="py-2 px-2 text-left sticky left-0 bg-gray-50 z-10">Student</th>

                                @if ($currentSemester == 1)
                                    <template x-for="q in ['q1', 'q2']" :key="q">
                                        <th class="py-2 px-2 text-center">
                                            <span class="font-semibold" x-text="q.toUpperCase()"></span>
                                            <button type="button" @click="bulkFill(q)"
                                                class="ml-1 text-indigo-500 underline text-xs"
                                                :title="'Bulk fill all for ' + q.toUpperCase()">Fill</button>
                                        </th>
                                    </template>
                                @elseif ($currentSemester == 2)
                                    <template x-for="q in ['q3', 'q4']" :key="q">
                                        <th class="py-2 px-2 text-center">
                                            <span class="font-semibold" x-text="q.toUpperCase()"></span>
                                            <button type="button" @click="bulkFill(q)"
                                                class="ml-1 text-indigo-500 underline text-xs"
                                                :title="'Bulk fill all for ' + q.toUpperCase()">Fill</button>
                                        </th>
                                    </template>
                                @endif

                                <th class="py-2 px-2 text-center">Final</th>
                            </tr>
                        </thead>
                        <tbody>
                         <!-- Male group -->
                            @php
                                $activeQuarters = $currentSemester == 1 ? ['q1', 'q2'] : ['q3', 'q4'];
                            @endphp

                            <template x-if="groupedStudents.male.length">
                                <tr class="bg-gray-100">
                                    <td colspan="6" class="font-bold text-left text-blue-800 pl-2 py-1">Male</td>
                                </tr>
                            </template>

                            <template x-for="row in groupedStudents.male" :key="row.id">
                                <tr>
                                    <td class="py-2 px-2 font-semibold sticky left-0 bg-white z-10 whitespace-nowrap">
                                        <span x-text="row.student"></span>
                                        <small class="block text-xs text-gray-400">LRN: <span x-text="row.LRN"></span></small>
                                    </td>

                                    <!-- Quarters (Q1/Q2 or Q3/Q4 depending on semester) -->
                                    <template x-for="q in {{ json_encode($activeQuarters) }}" :key="q">
                                        <td class="py-1 px-2 text-center">
                                            <input :id="`gr_${row.id}_${q}`" x-model="grades[row.id][q]"
                                                @input="noteChange(row.id,q)" @blur="validateAndMaybeAutosave(row.id)"
                                                @keydown.enter.prevent="jumpNext(row.id,q)"
                                                :disabled="!isQuarterOpen(q)" :readonly="!isQuarterOpen(q)"
                                                class="w-16 border rounded px-1 py-1 text-center"
                                                :class="invalid(row.id,q) 
                                                    ? 'border-red-500 ring-2 ring-red-200 bg-red-50' 
                                                    : 'border-gray-300'"
                                                min="0" max="100" type="number" step="1" autocomplete="off"
                                                :title="isQuarterOpen(q) ? 'Enter grade (0-100)' : 'Grading closed'">

                                            <template x-if="!isQuarterOpen(q)">
                                                <div class="text-xs text-gray-400 mt-1">Closed</div>
                                            </template>
                                            <template x-if="invalid(row.id, q)">
                                                <div class="text-xs text-red-500 mt-1">Invalid</div>
                                            </template>
                                        </td>
                                    </template>

                                    <!-- Final Grade (average of active quarters) -->
                                    <td class="py-1 px-2 text-center font-semibold text-indigo-700">
                                        <span x-text="
                                            (() => {
                                                const qList = {{ json_encode($activeQuarters) }};
                                                const vals = qList.map(q => Number(grades[row.id][q])).filter(v => !isNaN(v));
                                                if (!vals.length) return '-';
                                                return Math.round(vals.reduce((a,b)=>a+b,0) / vals.length);
                                            })()
                                        "></span>
                                    </td>
                                </tr>
                            </template>

                            <!-- Female group -->
                            <template x-if="groupedStudents.female.length">
                                <tr class="bg-gray-100">
                                    <td colspan="6" class="font-bold text-left text-pink-800 pl-2 py-1">Female</td>
                                </tr>
                            </template>

                            <template x-for="row in groupedStudents.female" :key="row.id">
                                <tr>
                                    <td class="py-2 px-2 font-semibold sticky left-0 bg-white z-10 whitespace-nowrap">
                                        <span x-text="row.student"></span>
                                        <small class="block text-xs text-gray-400">LRN: <span x-text="row.LRN"></span></small>
                                    </td>

                                    <!-- Quarters (Q1/Q2 or Q3/Q4 depending on semester) -->
                                    <template x-for="q in {{ json_encode($activeQuarters) }}" :key="q">
                                        <td class="py-1 px-2 text-center">
                                            <input :id="`gr_${row.id}_${q}`" x-model="grades[row.id][q]"
                                                @input="noteChange(row.id,q)" @blur="validateAndMaybeAutosave(row.id)"
                                                @keydown.enter.prevent="jumpNext(row.id,q)"
                                                :disabled="!isQuarterOpen(q)" :readonly="!isQuarterOpen(q)"
                                                class="w-16 border rounded px-1 py-1 text-center"
                                                :class="invalid(row.id,q) 
                                                    ? 'border-red-500 ring-2 ring-red-200 bg-red-50' 
                                                    : 'border-gray-300'"
                                                min="0" max="100" type="number" step="1" autocomplete="off"
                                                :title="isQuarterOpen(q) ? 'Enter grade (0-100)' : 'Grading closed'">

                                            <template x-if="!isQuarterOpen(q)">
                                                <div class="text-xs text-gray-400 mt-1">Closed</div>
                                            </template>
                                            <template x-if="invalid(row.id, q)">
                                                <div class="text-xs text-red-500 mt-1">Invalid</div>
                                            </template>
                                        </td>
                                    </template>

                                    <!-- Final Grade (average of active quarters) -->
                                    <td class="py-1 px-2 text-center font-semibold text-indigo-700">
                                        <span x-text="
                                            (() => {
                                                const qList = {{ json_encode($activeQuarters) }};
                                                const vals = qList.map(q => Number(grades[row.id][q])).filter(v => !isNaN(v));
                                                if (!vals.length) return '-';
                                                return Math.round(vals.reduce((a,b)=>a+b,0) / vals.length);
                                            })()
                                        "></span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Bulk Fill Modal -->
                <div x-show="showBulkFill" x-cloak
                    class="fixed inset-0 z-30 flex items-center justify-center bg-black bg-opacity-30">
                    <div class="bg-white rounded shadow p-6 text-center max-w-xs w-full">
                        <h3 class="mb-2 font-semibold">Bulk Fill
                            <span class="px-2 py-1 rounded bg-indigo-50 text-indigo-800"
                                x-text="bulkQuarter.toUpperCase()"></span>
                        </h3>
                        <input id="bulk-fill-input" x-model="bulkValue" type="number" min="0" max="100"
                            class="border rounded px-2 py-1 w-20 text-center ring-2 ring-indigo-200"
                            @keydown.enter.prevent="doBulkFill" @keydown.esc="showBulkFill=false">
                        <div class="mt-3 flex justify-center gap-2">
                            <button class="bg-indigo-600 text-white px-4 py-1 rounded" @click="doBulkFill">Fill All</button>
                            <button class="bg-gray-100 text-gray-600 px-4 py-1 rounded"
                                @click="showBulkFill=false">Cancel</button>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 mt-4">
                    <a :href="`/teacher/gradeinput/${selectedId}/pdf`" target="_blank"
                        class="bg-gray-200 hover:bg-blue-100 text-blue-900 px-4 py-2 rounded border border-blue-300 text-sm font-semibold">
                        PDF Student List
                    </a>
                    <a :href="`/teacher/gradeinput/${selectedId}/pdf?grades=1`" target="_blank"
                        class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded text-sm font-semibold">
                        PDF List with Grades
                    </a>
                </div>

                <div class="mt-4 flex items-center gap-3">
                    <button @click="saveAll" :disabled="saving || anyErrors"
                        class="bg-indigo-700 text-white px-8 py-2 rounded shadow hover:bg-indigo-800 transition relative">
                        <span x-show="!saving">Save All Grades</span>
                        <span x-show="saving"
                            class="flex items-center absolute inset-0 justify-center bg-indigo-800 bg-opacity-80">
                            <svg class="animate-spin h-5 w-5 mr-1" viewBox="0 0 20 20">
                                <circle class="opacity-50" cx="10" cy="10" r="8" stroke="currentColor" stroke-width="3"
                                    fill="none"></circle>
                            </svg>Saving...
                        </span>
                    </button>
                    <span x-show="anyErrors" class="text-red-700">(Please fix invalid grades)</span>
                </div>
            </div>
        </template>

        <template x-if="!loading && students.length===0">
            <div class="bg-white p-8 rounded shadow text-center text-gray-600 mt-6">
                No students assigned to this subject/section.
            </div>
        </template>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.7.0/jspdf.plugin.autotable.min.js"></script>
@endsection

@push('styles')
    <style>
        [x-cloak] {
            display: none;
        }

        thead th,
        .sticky {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #f9fafb;
        }

        thead th.sticky,
        tbody td.sticky {
            left: 0;
            background: #fff;
        }

        tbody td.sticky {
            background: #fff;
        }

        input:focus {
            box-shadow: 0 0 0 2px #5a67d8;
            border-color: #7f9cf5 !important;
            background: #e6e9fa;
        }

        tr.bg-red-50>td,
        tr.error-row>td {
            background: #fee2e2 !important;
        }

        [x-transition] {
            transition: opacity 0.5s, bottom 0.5s;
        }
    </style>
@endpush