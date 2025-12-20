@extends('layouts.app')

@section('content')
    <div x-data="scheduleBuilder({{ Js::from($subjects) }}, {{ Js::from($scheduleItems) }}, '{{ csrf_token() }}')" class="min-h-screen bg-gray-50">
        
        <div class="max-w-7xl mx-auto p-6">
            <!-- Page Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-4xl font-bold text-gray-900 mb-2">Schedule Builder</h1>
                        <p class="text-gray-600">Create and manage class schedules with drag-and-drop functionality</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-blue-400 rounded-full"></div>
                        <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                        <div class="w-3 h-3 bg-purple-400 rounded-full"></div>
                    </div>
                </div>
            </div>

            <!-- Alert Messages -->
            <div x-show="successMsg" class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl shadow-sm" x-text="successMsg"></div>
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl shadow-sm">{{ session('success') }}</div>
            @endif
            <div x-show="errorMessages.length > 0" class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl shadow-sm">
                <ul class="space-y-1">
                    <template x-for="msg in errorMessages" :key="msg">
                        <li class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                            </svg>
                            <span x-text="msg"></span>
                        </li>
                    </template>
                </ul>
            </div>

            <!-- Filters Section -->
            <form method="GET" action="{{ route('schedule.builder.index') }}">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900">Filters</h2>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">

                        <!-- Academic Year -->
<div>
    <label class="block text-sm font-medium text-gray-700">Academic Year</label>
    <select name="academic_year_id" 
        class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
        onchange="this.form.submit()">

        <option value="">Select Academic Year</option>
        @foreach ($academicYears as $year)
            <option value="{{ $year->id }}" @if ($request->academic_year_id == $year->id) selected @endif>
                {{ $year->year_label }}
            </option>
        @endforeach
    </select>
</div>
                        <!-- Track -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Track</label>
                            <select name="track" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                                    onchange="this.form.submit()">
                                <option value="">Select Track</option>
                                @foreach ($tracks as $track)
                                    <option value="{{ $track->id }}" @if ($request->track == $track->id) selected @endif>
                                            {{ $track->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Cluster -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Cluster</label>
                            <select name="cluster" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                                @if (!$request->track) disabled @endif onchange="this.form.submit()">
                                <option value="">Select Cluster</option>
                                @foreach ($clusters as $cluster)
                                    <option value="{{ $cluster->id }}" @if ($request->cluster == $cluster->id) selected @endif>
                                        {{ $cluster->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Grade Level -->
                       <div x-data="scheduleBuilder({{ Js::from($subjects) }}, {{ Js::from($scheduleItems) }}, '{{ csrf_token() }}')">
    <label class="block text-sm font-medium text-gray-700">Grade Level</label>
    <select name="grade_level" x-model="gradeLevel" @change="updatePeriods(); $el.form.submit()"
        class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
        :disabled="{{ !$request->cluster ? 'true' : 'false' }}">
        <option value="">Select Grade Level</option>
        @foreach ($gradeLevels as $level)
            <option value="{{ $level }}" @if ($request->grade_level == $level) selected @endif>
                {{ $level }}
            </option>
        @endforeach
    </select>
</div>

                        <!-- Section -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Section</label>
                            <select name="section" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                                @if (!$request->cluster || !$request->grade_level) disabled @endif onchange="this.form.submit()">
                                <option value=""> Select Section </option>
                                @foreach ($sections as $section)
                                    <option value="{{ $section->id }}" @if ($request->section == $section->id) selected @endif>
                                        {{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Semester -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Semester</label>
                            <select name="semester" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm"
                                @if (!$request->section) disabled @endif onchange="this.form.submit()">
                                <option value="">Select Semester </option>
                                @foreach ($semesters as $num => $label)
                                    <option value="{{ $num }}" @if ($semester == $num) selected @endif>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                        <a href="{{ route('schedule.builder.index') }}" 
                        class="inline-flex items-center px-4 py-2 text-sm text-gray-600 bg-gray-100 border border-gray-300 rounded-lg hover:bg-red-50 hover:text-red-600 hover:border-red-300 transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Reset Filters
                        </a>
                        
                        <!-- Export PDF Button -->
                        @if ($request->section && $semester && $request->grade_level && $request->academic_year_id)
                            <a href="{{ route('schedule.builder.exportPdf', request()->only(['track','cluster','grade_level','section','semester','academic_year_id'])) }}"
                            target="_blank"
                            class="inline-flex items-center px-6 py-2 bg-indigo-600 text-white rounded-lg shadow-md hover:bg-indigo-700 hover:shadow-lg transition-all duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Export as PDF
                            </a>
                        @else
                            <span class="inline-flex items-center px-6 py-2 bg-gray-400 text-white rounded-lg shadow-md cursor-not-allowed opacity-50">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Export as PDF
                            </span>
                        @endif
                    </div>
                </div>
            </form>



            @if ($request->section && $semester && $request->grade_level)
            <!-- Subjects & Schedule -->
            <div class="flex gap-6">
                <!-- Subjects Palette -->
                <div class="w-1/4 bg-white rounded-2xl shadow-lg border border-gray-200 p-6 h-[75vh] overflow-y-auto sticky top-4">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Available Subjects</h3>
                    </div>
                    <div class="space-y-3">
                        <template x-for="subject in subjects" :key="subject.id">
                            <div draggable="true" 
                                @dragstart="dragSubject(subject)"
                                class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 p-4 rounded-xl cursor-move hover:from-blue-100 hover:to-indigo-100 hover:shadow-md transition-all duration-200 group">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-4 h-4 rounded-full shadow-sm" :class="subjectColors[subject.id]"></div>
                                    <span class="font-semibold text-sm text-gray-800 group-hover:text-gray-900" x-text="subject.title || subject.name || 'Untitled'"></span>
                                </div>
                                <div class="flex items-center gap-2 ml-7">
                                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <span class="text-xs text-gray-500 italic" x-text="(subject.teacher ?? 'Unassigned')"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
                <!-- Calendar Grid -->
                <div class="w-3/4 bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200 relative">
                    <!-- Header Row -->
                    <div class="grid grid-cols-6 bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200 sticky top-0 z-10">
                        <div class="py-4 px-4 text-right font-bold text-gray-700 bg-gray-200 border-r border-gray-300">
                            <div class="flex items-center justify-end space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-sm">Time</span>
                            </div>
                        </div>
                        <template x-for="day in days" :key="day">
                            <div class="py-4 text-center font-bold text-gray-700 border-r border-gray-200 last:border-r-0">
                                <span class="text-sm uppercase tracking-wide" x-text="day"></span>
                            </div>
                        </template>
                    </div>

                    <!-- Period Rows -->
                    <template x-for="period in periods" :key="period.label">
                        <div class="grid grid-cols-6 border-b text-xs"
                            :class="{ 'bg-yellow-50 font-medium': period.break }">
                            
                            <!-- Time Column -->
                            <div class="bg-gray-100 text-right pr-4 border-r border-gray-300 py-4 font-bold text-gray-700 sticky left-0 z-10 text-sm"
                                x-text="period.label"></div>

                            <!-- Schedule Cells -->
                            <template x-for="(day, dIdx) in days" :key="dIdx">
                                <div class="schedule-cell border-r border-gray-200 h-24 relative flex items-center justify-center transition-all duration-200 hover:bg-blue-50 hover:border-blue-200"
                                    x-show="!period.break"
                                    @dragover.prevent
                                    @drop="dropSubject($event, dIdx, period)">
                                    
                                    <!-- Scheduled Items -->
                                    <template x-for="item in getItemsFor(dIdx, period)" :key="item.id">
                                        <div class="absolute inset-1 rounded-xl px-3 py-2 text-white text-xs shadow-md cursor-move flex flex-col justify-center transition hover:scale-[1.02]"
                                            :class="subjectColors[item.section_subject_id] + (item.draft ? ' opacity-70 ring-2 ring-blue-400' : '')"
                                            draggable="true"
                                            @dragstart="dragScheduledItem(item)"
                                            @dragend="clearDraggedItem()">

                                            <span class="font-medium leading-tight" x-text="subjectName(item.section_subject_id)"></span>
                                            <span class="text-[11px] italic opacity-90 flex items-center gap-1">
                                                👨‍🏫 <span x-text="teacherName(item.section_subject_id)"></span>
                                            </span>

                                           <!-- Delete Button -->
                                            <template x-if="!item.draft">
                                                <button type="button"
                                                    class="absolute top-1.5 right-1.5 text-xs text-red-200 hover:text-red-600 font-bold transition"
                                                    title="Delete"
                                                    @click.prevent="
                                                        $refs.deleteForm.action = '{{ route('schedule.builder.destroy', 'REPLACE_ID') }}'
                                                            .replace('REPLACE_ID', item.id) +
                                                            '?{{ http_build_query(request()->only(['track','cluster','grade_level','section','semester','academic_year_id'])) }}';
                                                        $refs.deleteForm.submit();
                                                    ">
                                                    ×
                                                </button>
                                            </template>
                                            
                                            <!-- Draft Badge -->
                                            <template x-if="item.draft">
                                                <span class="mt-1 text-[10px] italic bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded-md self-start">Draft</span>
                                            </template>
                                        </div>
                                    </template>
                                    <!-- Hidden Delete Form (must be outside the loop, only one instance) -->
                                    <form x-ref="deleteForm" method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>

                                <!-- Break Cell -->
                                <div class="border-r border-gray-200 h-20 bg-gradient-to-r from-yellow-50 to-orange-50 text-center text-gray-600 flex items-center justify-center font-medium border-dashed" 
                                    x-show="period.break">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span class="text-sm text-yellow-700">Break</span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
                   <div x-show="draftItems.length > 0"
                        class="fixed bottom-6 right-6 bg-white shadow-lg border rounded-xl p-3 flex gap-3 items-center animate-bounce">
                        <button type="button" @click="saveSchedule"
                            class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-2 text-sm font-semibold shadow"
                            :disabled="saving"
                            x-text="saving ? 'Saving...' : '💾 Save Drafts'"></button>
                        <button type="button" @click="draftItems=[]"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg px-3 py-2 text-xs">Discard</button>
                    </div>

                    <!-- <a href="{{ route('schedule.builder.exportPdf', request()->only(['track', 'cluster', 'grade_level', 'section', 'semester', 'academic_year_id'])) }}"
                    target="_blank"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition mb-3">
                    📄 Export as PDF
                    </a> -->
                </div>
            </div>
            @endif
        </div>
    </div>

    <script src="//unpkg.com/alpinejs" defer></script>
    <script>
        function scheduleBuilder(subjects, scheduledItems, csrfToken) {
            return {
                subjects: subjects,
                scheduledItems: scheduledItems,
                draftItems: [],
                saving: false,
                csrfToken: csrfToken,
                successMsg: '',
                errorMessages: [],
                gradeLevel: '{{ $request->grade_level ?? "" }}',
                days: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                 periods: [], // start empty, will be filled in init()
        
        // Alpine's init hook runs when component is initialized
        init() {
            this.updatePeriods(); // set periods based on gradeLevel
        },

        // Method to update periods dynamically
        updatePeriods() {
            if (this.gradeLevel == 12 || this.gradeLevel === "Grade 12") {
                this.periods = [
                    { label: '1:05 - 2:00', start: '13:05:00', end: '14:00:00' },
                    { label: '2:00 - 2:55', start: '14:00:00', end: '14:55:00' },
                    { label: '2:55 - 3:50', start: '14:55:00', end: '15:50:00' },
                    { label: '3:50 - 4:05 (Break)', start: '15:50:00', end: '16:05:00', break: true },
                    { label: '4:05 - 5:00', start: '16:05:00', end: '17:00:00' },
                    { label: '5:00 - 5:40', start: '17:00:00', end: '17:40:00' },
                    { label: '5:40 - 6:20', start: '17:40:00', end: '18:20:00' },
                ];
            } else {
                this.periods = [
                    { label: '6:45 - 7:45', start: '06:45:00', end: '07:45:00' },
                    { label: '7:45 - 8:45', start: '07:45:00', end: '08:45:00' },
                    { label: '8:45 - 9:45', start: '08:45:00', end: '09:45:00' },
                    { label: '9:45 - 10:00 (Break)', start: '09:45:00', end: '10:00:00', break: true },
                    { label: '10:00 - 11:00', start: '10:00:00', end: '11:00:00' },
                    { label: '11:00 - 12:00', start: '11:00:00', end: '12:00:00' },
                    { label: '12:00 - 1:00', start: '12:00:00', end: '13:00:00' },
                ];
            }
        },
                subjectColors: (() => {
                    const colors = ['bg-blue-400', 'bg-green-400', 'bg-purple-400', 'bg-pink-400', 'bg-yellow-400',
                        'bg-red-400', 'bg-orange-400', 'bg-teal-400'
                    ];
                    const map = {};
                    subjects.forEach((s, i) => map[s.id] = colors[i % colors.length]);
                    return map;
                })(),
                draggedSubjectId: null,
                draggedScheduledItem: null, // for dragged scheduled items

                dragSubject(subject) {
                    this.draggedSubjectId = subject.id;
                    this.draggedScheduledItem = null;
                },
                dragScheduledItem(item) {
                    this.draggedScheduledItem = item;
                    this.draggedSubjectId = null;
                },
                clearDraggedItem() {
                    this.draggedScheduledItem = null;
                    this.draggedSubjectId = null;
                },
                clearErrorsAfterDelay() {
                    setTimeout(() => {
                        this.errorMessages = [];
                    }, 5000); // 5 seconds
                },
                dropSubject(e, dayIdx, period) {
                    if (period.break) return; // Prevent dropping on break period!
                    const day = this.days[dayIdx];
                    const startTime = period.start;
                    const endTime = period.end;

                    // 1. If moving a scheduled *item* (either draft or saved)
                    if (this.draggedScheduledItem) {
                        const dragged = this.draggedScheduledItem;

                        // Prevent moving into occupied slot for THIS subject (except itself)
                        const allItems = this.scheduledItems.concat(this.draftItems);
                        const slotOccupied = allItems.some(item =>
                            item.day_of_week === day &&
                            item.start_time === startTime &&
                            item.section_subject_id == dragged.section_subject_id &&
                            item.id !== dragged.id
                        );
                        if (slotOccupied) {
                            this.clearDraggedItem();
                            return;
                        }

                        if (dragged.draft) {
                            // Move draft directly (update in place)
                            dragged.day_of_week = day;
                            dragged.start_time = startTime;
                            dragged.end_time = endTime;
                        } else {
                            // Call PATCH to actually update schedule server-side

                            this.updateScheduledItem(dragged, {
                                day_of_week: day,
                                start_time: startTime,
                                end_time: endTime,
                            });
                        }
                        this.clearDraggedItem();
                        return;
                    }

                    // 2. If plotting a subject from palette
                    if (this.draggedSubjectId) {
                        const allItems = this.scheduledItems.concat(this.draftItems);
                        const slotOccupied = allItems.some(item =>
                            item.day_of_week === day &&
                            item.start_time === startTime &&
                            item.section_subject_id == this.draggedSubjectId
                        );
                        if (slotOccupied) {
                            this.clearDraggedItem();
                            return;
                        }
                        this.draftItems.push({
                            section_subject_id: this.draggedSubjectId,
                            day_of_week: day,
                            start_time: startTime,
                            end_time: endTime,
                            id: 'draft-' + Date.now() + '-' + Math.floor(Math.random() * 9999),
                            draft: true
                        });
                        this.clearDraggedItem();
                    }
                },
                teacherName(section_subject_id) {
                    const subject = this.subjects.find(s => s.id === section_subject_id);
                    if (!subject) return 'Unassigned';
                    return subject.teacher || 'Unassigned';
                },
                updateScheduledItem(item, updatedFields) {
                    const form = new FormData();
                    form.append('section_subject_id', item.section_subject_id);
                    form.append('_method', 'PATCH');
                    for (const key in updatedFields) {
                        form.append(key, updatedFields[key]);
                    }

                    this.saving = true;
                    this.errorMessages = []; // clear old errors

                    fetch(`/admin/schedule-builder/schedule-items/${item.id}`, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken,
                            },
                            credentials: 'same-origin',
                            body: form
                        })
                        .then(async resp => {
                            let json = {};
                            try {
                                json = await resp.json();
                            } catch (e) {}

                            if (!resp.ok) {
                                this.errorMessages = [];

                                if (json && json.details) {
                                    Object.values(json.details).forEach(msgArray => {
                                        msgArray.forEach(m => this.errorMessages.push(m));
                                    });
                                } else if (json && json.error) {
                                    this.errorMessages = [json.error];
                                } else if (json && json.message) {
                                    this.errorMessages = [json.message];
                                } else {
                                    this.errorMessages = ['Unknown error moving subject.'];
                                }

                                this.clearErrorsAfterDelay(); // ✅ ADD THIS LINE

                                this.saving = false;
                                throw new Error(this.errorMessages.join(" | "));
                            }

                            // ✅ Success: update in scheduledItems
                            if (json && json.scheduleItem) {
                                const idx = this.scheduledItems.findIndex(i => i.id === item.id);
                                if (idx >= 0) this.scheduledItems.splice(idx, 1, json.scheduleItem);
                                this.successMsg = "Schedule moved!";
                                this.errorMessages = []; // clear errors
                                setTimeout(() => this.successMsg = '', 2000);
                            } else {
                                this.successMsg = "Schedule moved, reload to see changes!";
                            }

                            this.saving = false;
                        })
                        .catch(() => {
                            this.saving = false;
                        });
                },
                getItemsFor(dayIdx, period) {
                    const day = this.days[dayIdx];
                    const startTime = period.start;
                    return this.scheduledItems.concat(this.draftItems).filter(item =>
                        item.day_of_week === day && item.start_time === startTime
                    );
                },
                subjectName(section_subject_id) {
                    const subject = this.subjects.find(s => s.id === section_subject_id);
                    return subject ? (subject.title || subject.name || 'Unknown') : 'Unknown';
                },
                saveSchedule() {
                    if (this.draftItems.length === 0) return;
                    this.saving = true;
                    const data = {
                        items: this.draftItems.map(draft => ({
                            section_subject_id: draft.section_subject_id,
                            day_of_week: draft.day_of_week,
                            start_time: draft.start_time,
                            end_time: draft.end_time,
                        })),
                        _token: csrfToken,
                    };
                    fetch("{{ route('schedule.builder.store', request()->only(['track', 'cluster', 'grade_level', 'section', 'semester', 'academic_year_id'])) }}", {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify(data)
                        })
                        .then(async resp => {
                            let json = {};
                            try {
                                json = await resp.json();
                            } catch (e) {}
                            if (!resp.ok) {
                                this.errorMessages = [];

                                if (json && json.details) {
                                    json.details.forEach(errObj => {
                                        Object.values(errObj).forEach(msgArray => {
                                            if (Array.isArray(msgArray)) {
                                                msgArray.forEach(m => this.errorMessages.push(m));
                                            } else {
                                                this.errorMessages.push(String(msgArray));
                                            }
                                        });
                                    });
                                } else if (json && json.error) {
                                    this.errorMessages = [json.error];
                                } else {
                                    this.errorMessages = ['Unknown error saving schedule.'];
                                }

                                this.clearErrorsAfterDelay(); // ✅ ADD HERE

                                this.saving = false;
                                throw new Error(this.errorMessages.join(" | "));
                            }

                            if (json && json.scheduleItems && json.scheduleItems.length) {
                                this.scheduledItems = this.scheduledItems.concat(json.scheduleItems);
                                this.draftItems = [];
                                this.errorMessages = [];
                                this.successMsg = "All schedules added!";
                            } else {
                                alert('API did not return saved items.');
                            }
                            this.saving = false;
                            setTimeout(() => this.successMsg = '', 2500);
                        })
                        .catch((e) => {
                            this.saving = false;
                        });
                }
            };
        }
    </script>
@endsection
