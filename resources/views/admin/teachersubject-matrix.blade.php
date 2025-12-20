@extends('layouts.app')

@section('content')

<div class="w-full space-y-2">

<!-- Dashboard Header -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-3">
  <div class="flex items-center justify-between">
    <div class="flex items-center gap-2">
      <div class="bg-white/20 p-2 rounded-lg">
        <i class="bi bi-person-video3 text-white"></i>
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

<!-- Stats and Controls -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <div class="flex items-center justify-between mb-2">
    <h2 class="font-semibold text-gray-900">Assignment Overview</h2>
    <div class="flex gap-4">
      <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Teachers: {{ $teachers->count() }}</span>
      <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Section-Subjects: {{ $sectionSubjects->count() }}</span>
    </div>
  </div>

  <!-- Search Bar -->
  <div class="relative ml-auto">
    <div class="absolute left-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
        <i class="bi bi-search text-gray-400 text-sm"></i>
    </div>
    <input type="text"
        placeholder="Search teacher..."
        x-model="searchQuery"
        class="w-64 pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 placeholder-gray-400"
        oninput="
            window._matrixQ=this.value.toLowerCase();
            document.querySelectorAll('[data-teacher-row]').forEach(tr=>{
                const txt = tr.getAttribute('data-key')||'';
                tr.style.display = (!window._matrixQ || txt.includes(window._matrixQ)) ? '' : 'none';
            });
        ">
  </div>
</div>

    {{-- ALPINE DASHBOARD LOGIC --}}
    <script>
        function teacherSubjectDashboard(teachers, sectionSubjects, tracks, clusters) {
            return {
                teachers,
                sectionSubjects,
                tracks,
                clusters,
                selectedTeacher: '',
                selectedSubjectForTeacher: '',
                subjectTrackFilterTeacher: '',
                subjectClusterFilterTeacher: '',
                subjectGradeLevelFilterTeacher: '',
                subjectSemesterFilterTeacher: '',
                dirty: false,
                saving: false,
                teacherAssignments: {},

                showAssignModal: false,
                showDetailsModal: false,

                get assignedToTeacher() {
                    return this.sectionSubjects.filter(s => s.employee_id == this.selectedTeacher);
                },
                get uniqueAvailableSubjectsForTeacher() {
                    if (!this.selectedTeacher) return [];
                    const all = this.filteredSubjectsForTeacher();
                    const ids = new Set();
                    return all.reduce((arr, s) => {
                        const ss = s.assigned_subject?.subject;
                        if (ss && !ids.has(ss.id)) {
                            ids.add(ss.id);
                            arr.push({ id: ss.id, title: ss.title || ss.name });
                        }
                        return arr;
                    }, []);
                },
                filteredSubjectsForTeacher() {
                    if (!(this.subjectTrackFilterTeacher && this.subjectClusterFilterTeacher)) return [];
                    return this.sectionSubjects
                        .filter(s =>
                            s.assigned_subject.track_id == this.subjectTrackFilterTeacher &&
                            s.assigned_subject.cluster_id == this.subjectClusterFilterTeacher &&
                            (!this.subjectGradeLevelFilterTeacher || s.grade_level == this.subjectGradeLevelFilterTeacher) &&
                            (!this.subjectSemesterFilterTeacher || s.semester == this.subjectSemesterFilterTeacher)
                        )
                        .filter(s => !s.employee_id);
                },
                filteredSectionsForSelectedSubject() {
                    if (!this.selectedSubjectForTeacher) return [];
                    return this.filteredSubjectsForTeacher().filter(s => s.assigned_subject?.subject?.id == this.selectedSubjectForTeacher);
                },
                formatSubject(s) {
                    if (!s) return '';
                    let out = (s.section?.name ? s.section.name + ' | ' : '');
                    let subj = s.assigned_subject.subject;
                    out += (subj && (subj.title || subj.name)) || '[No title]';
                    if (s.grade_level) out += ' | Gr. ' + s.grade_level;
                    if (s.semester) out += ' | Sem ' + s.semester;
                    return out;
                },
                addAssignment(id) {
                    let s = this.sectionSubjects.find(ss => ss.id == id);
                    s.employee_id = this.selectedTeacher;
                    this.dirty = true;
                },
                removeAssignment(id) {
                    let s = this.sectionSubjects.find(ss => ss.id == id);
                    s.employee_id = null;
                    this.dirty = true;
                },
                saveAssignments() {
                    this.saving = true;
                    
                    // Store teacher's track and cluster assignments
                    if (this.selectedTeacher && (this.subjectTrackFilterTeacher || this.subjectClusterFilterTeacher)) {
                        if (!this.teacherAssignments[this.selectedTeacher]) {
                            this.teacherAssignments[this.selectedTeacher] = {};
                        }
                        if (this.subjectTrackFilterTeacher) {
                            this.teacherAssignments[this.selectedTeacher].trackId = this.subjectTrackFilterTeacher;
                            this.teacherAssignments[this.selectedTeacher].trackName = this.tracks.find(t => t.id == this.subjectTrackFilterTeacher)?.name;
                        }
                        if (this.subjectClusterFilterTeacher) {
                            this.teacherAssignments[this.selectedTeacher].clusterId = this.subjectClusterFilterTeacher;
                            this.teacherAssignments[this.selectedTeacher].clusterName = this.clusters.find(c => c.id == this.subjectClusterFilterTeacher)?.name;
                        }
                    }
                    
                    fetch('{{ route('teacher-subject-assignments.matrix.store') }}', {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            assignments: this.sectionSubjects.map(s => ({
                                id: s.id,
                                employee_id: s.employee_id
                            }))
                        })
                    }).then(res => res.json()).then(() => {
                        this.saving = false;
                        this.showAssignModal = false;
                        this.showDetailsModal = false;
                        alert('Assignments saved successfully!');
                    }).catch(() => {
                        this.saving = false;
                        alert('Error saving assignments.');
                    });
                },
                init() {
                    window.__MATRIX__ = { saveAssignmentsFromOutside: () => this.saveAssignments() };
                },
                openAssignModal(teacher) {
                    this.selectedTeacher = teacher.id;
                    this.showAssignModal = true;
                },
                openDetailsModal(teacher) {
                    this.selectedTeacher = teacher.id;
                    this.showDetailsModal = true;
                },
                activeTeacherName() {
                    const t = this.teachers.find(t => t.id == this.selectedTeacher);
                    return t ? t.first_name + ' ' + t.last_name : '';
                },
                getTeacherTracks() {
                    const assignedTracks = [...new Set(this.assignedToTeacher.map(s => s.assigned_subject?.track?.name).filter(Boolean))];
                    const storedTrack = this.teacherAssignments[this.selectedTeacher]?.trackName;
                    const allTracks = [...new Set([...assignedTracks, storedTrack].filter(Boolean))];
                    return allTracks;
                },
                getTeacherClusters() {
                    const assignedClusters = [...new Set(this.assignedToTeacher.map(s => s.assigned_subject?.cluster?.name).filter(Boolean))];
                    const storedCluster = this.teacherAssignments[this.selectedTeacher]?.clusterName;
                    const allClusters = [...new Set([...assignedClusters, storedCluster].filter(Boolean))];
                    return allClusters;
                }
            }
        }
    </script>

    <script>
        window.TEACHERS = {!! $teachers->toJson() !!};
        window.SECTION_SUBJECTS = {!! $sectionSubjects->toJson() !!};
        window.TRACKS = {!! $tracks->toJson() !!};
        window.CLUSTERS = {!! $clusters->toJson() !!};
    </script>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs" defer></script>

<!-- Main Table -->
<div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden"
     x-data="teacherSubjectDashboard(window.TEACHERS, window.SECTION_SUBJECTS, window.TRACKS, window.CLUSTERS)"
     x-init="init()">

    <div class="overflow-x-auto max-h-[600px] overflow-y-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 sticky top-0 z-10">
                <tr>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 uppercase tracking-wider text-xs">Name</th>
                    <th class="px-4 py-2 text-left font-semibold text-gray-700 uppercase tracking-wider text-xs">Load</th>
                    <th class="px-4 py-2 text-center font-semibold text-gray-700 uppercase tracking-wider text-xs">Actions</th>
                </tr>
            </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($teachers as $t)
                            @php
                                $key = strtolower(trim(($t->first_name ?? '').' '.($t->last_name ?? '').' '.($t->user->email ?? '').' '.($t->employee_code ?? '')));
                            @endphp
                            <tr class="hover:bg-blue-50 transition-all duration-200 group"
                                data-teacher-row data-key="{{ $key }}">
                                <td class="px-6 py-4 border-r border-gray-100">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 bg-gray-800 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-md">
                                            {{ substr($t->first_name, 0, 1) }}{{ substr($t->last_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 text-lg group-hover:text-blue-700 transition-colors">{{ $t->first_name }} {{ $t->last_name }}</div>
                                            <div class="text-gray-500 text-sm mt-1">Employee Code: <span class="font-medium">{{ $t->employee_code }}</span></div>
                                            <div class="text-gray-500 text-sm">Email: <span class="font-medium">{{ optional($t->user)->email }}</span></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 border-r border-gray-100">
                                    <div class="flex items-center">
                                        <span class="bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 text-sm font-bold px-4 py-2 rounded-full shadow-sm">
                                            {{ $t->teaching_load }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-3">
                                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md text-sm font-medium transition-all duration-200 transform hover:scale-105"
                                                @click="openAssignModal({ id: {{ $t->id }} })">
                                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Assign
                                        </button>
                                        <button class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg shadow-md text-sm font-medium transition-all duration-200 transform hover:scale-105"
                                                @click="openDetailsModal({ id: {{ $t->id }} })">
                                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Details
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        @if ($teachers->isEmpty())
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center space-y-3">
                                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        <p class="text-gray-400 text-lg font-medium">No teachers available</p>
                                        <p class="text-gray-300 text-sm">Add teachers to start assigning subjects</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        {{-- ASSIGN SUBJECT MODAL --}}
        <div x-show="showAssignModal" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white w-full max-w-xl rounded-lg shadow-2xl p-6 max-h-[90vh] overflow-y-auto animate-fadeIn">
                <h2 class="text-lg font-semibold mb-4">
                    Assign Subject to <span class="text-gray-900" x-text="activeTeacherName()"></span>
                </h2>

                {{-- Filters --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mb-4">
                    <div>
                        <label class="block text-xs mb-1 font-medium">Track</label>
                        <select x-model="subjectTrackFilterTeacher" class="w-full border rounded px-2 py-1 text-xs">
                            <option value="">Select track</option>
                            <template x-for="tr in tracks" :key="tr.id">
                                <option :value="tr.id" x-text="tr.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs mb-1 font-medium">Cluster</label>
                        <select x-model="subjectClusterFilterTeacher"
                                class="w-full border rounded px-2 py-1 text-xs"
                                :disabled="!subjectTrackFilterTeacher">
                            <option value="">Select cluster</option>
                            <template x-for="cl in clusters.filter(c => c.track_id == subjectTrackFilterTeacher)" :key="cl.id">
                                <option :value="cl.id" x-text="cl.name"></option>
                            </template>
                        </select>
                    </div>
                </div>

                {{-- Subject Picker --}}
                <label class="block text-xs mb-1 font-medium">Pick a Subject</label>
                <select x-model="selectedSubjectForTeacher" class="w-full border rounded px-2 py-1 text-xs">
                    <option value="">Select subject</option>
                    <template x-for="sub in uniqueAvailableSubjectsForTeacher" :key="sub.id">
                        <option :value="sub.id" x-text="sub.title"></option>
                    </template>
                </select>

                {{-- Section List --}}
                <template x-if="selectedSubjectForTeacher">
                    <ul class="bg-gray-50 rounded p-2 max-h-[300px] overflow-y-auto mt-2">
                        <template x-for="as in filteredSectionsForSelectedSubject()" :key="as.id">
                            <li class="flex items-center justify-between py-1 border-b last:border-b-0">
                                <span x-text="formatSubject(as)"></span>
                                <button class="text-blue-600 hover:text-blue-800 text-sm" @click="addAssignment(as.id)">
                                    Assign
                                </button>
                            </li>
                        </template>
                        <template x-if="filteredSectionsForSelectedSubject().length==0">
                            <li class="text-gray-400 italic">No available sections of this subject.</li>
                        </template>
                    </ul>
                </template>

                {{-- Actions --}}
                <div class="mt-4 flex justify-end gap-3">
                    <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg transition"
                            @click="showAssignModal=false">Close</button>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition"
                            @click="saveAssignments">
                        <span x-text="saving ? 'Saving...' : 'Save Assignments'"></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- DETAILS MODAL --}}
        <div x-show="showDetailsModal" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white w-full max-w-2xl rounded-lg shadow-2xl p-6 max-h-[90vh] overflow-y-auto animate-fadeIn">
                <h2 class="text-lg font-semibold mb-4">
                    Teacher Details: <span class="text-gray-900" x-text="activeTeacherName()"></span>
                </h2>

                <!-- Teacher Information -->
                <template x-if="selectedTeacher">
                    <div class="mb-6">
                        <template x-for="teacher in teachers.filter(t => t.id == selectedTeacher)" :key="teacher.id">
                            <div class="bg-gray-50 rounded-lg p-4 space-y-3">
                                <div class="flex items-center space-x-4">
                                    <div class="w-16 h-16 bg-gray-800 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-md">
                                        <span x-text="teacher.first_name.charAt(0) + teacher.last_name.charAt(0)"></span>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-semibold text-gray-900" x-text="teacher.first_name + ' ' + teacher.last_name"></h3>
                                        <p class="text-gray-600" x-text="'Employee Code: ' + (teacher.employee_code || 'N/A')"></p>
                                        <p class="text-gray-600" x-text="'Email: ' + (teacher.user?.email || 'N/A')"></p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4 mt-4">
                                    <div class="bg-white rounded p-3 border">
                                        <p class="text-sm text-gray-500">Teaching Load</p>
                                        <p class="text-lg font-semibold text-blue-600" x-text="teacher.teaching_load || 0"></p>
                                    </div>
                                    <div class="bg-white rounded p-3 border">
                                        <p class="text-sm text-gray-500">Max Load</p>
                                        <p class="text-lg font-semibold text-gray-600" x-text="teacher.max_load || 6"></p>
                                    </div>
                                </div>
                                
                                <!-- Assigned Tracks and Clusters -->
                                <div class="grid grid-cols-2 gap-4 mt-3">
                                    <div class="bg-white rounded p-3 border">
                                        <p class="text-sm text-gray-500">Assigned Tracks</p>
                                        <div class="mt-1">
                                            <template x-for="track in getTeacherTracks()" :key="track">
                                                <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mr-1 mb-1" x-text="track"></span>
                                            </template>
                                            <template x-if="getTeacherTracks().length === 0">
                                                <span class="text-gray-400 text-xs">No tracks assigned</span>
                                            </template>
                                        </div>
                                    </div>
                                    <div class="bg-white rounded p-3 border">
                                        <p class="text-sm text-gray-500">Assigned Clusters</p>
                                        <div class="mt-1">
                                            <template x-for="cluster in getTeacherClusters()" :key="cluster">
                                                <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded mr-1 mb-1" x-text="cluster"></span>
                                            </template>
                                            <template x-if="getTeacherClusters().length === 0">
                                                <span class="text-gray-400 text-xs">No clusters assigned</span>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Assigned Subjects -->
                <div class="mb-4">
                    <h3 class="text-md font-semibold mb-2 text-gray-800">Assigned Subjects (<span x-text="assignedToTeacher.length"></span>)</h3>
                    <ul class="bg-gray-50 rounded p-2 max-h-[300px] overflow-y-auto">
                        <template x-if="assignedToTeacher.length">
                            <template x-for="as in assignedToTeacher" :key="as.id">
                                <li class="flex items-center justify-between py-2 border-b last:border-b-0">
                                    <span x-text="formatSubject(as)" class="text-sm"></span>
                                </li>
                            </template>
                        </template>
                        <template x-if="assignedToTeacher.length == 0">
                            <li class="text-gray-400 italic py-2">No subjects assigned.</li>
                        </template>
                    </ul>
                </div>

                <div class="mt-4 flex justify-end">
                    <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg transition"
                            @click="showDetailsModal = false">Close</button>
                </div>
            </div>
        </div>
            </div>
        </div>
    </div>

    {{-- Smooth fade animation --}}
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn { animation: fadeIn 0.2s ease; }
    </style>
@endsection
