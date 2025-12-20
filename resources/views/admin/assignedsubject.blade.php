@extends('layouts.app')

@section('content')
    <div
        class="max-w-auto mx-auto px-4 py-6"
        x-data="{
            checked: [],
            allChecked: false,

            showModal: false,
            assignmentId: null,

            openModal(id) {
                this.assignmentId = id;
                this.showModal = true;
            },
            closeModal() {
                this.showModal = false;
                this.assignmentId = null;
            },

            checkAll(val) {
                let visibleCheckboxes = Array.from(document.querySelectorAll('.assignment-checkbox'));
                this.checked = val ? visibleCheckboxes.map(cb => cb.value) : [];
            },
            updateAllChecked() {
                let cbs = Array.from(document.querySelectorAll('.assignment-checkbox'));
                this.allChecked = cbs.length && cbs.every(cb => cb.checked);
            }
        }"
        x-init="$watch('checked', () => updateAllChecked())"
    >

        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 gap-2">
            <h1 class="text-2xl font-extrabold text-teal-700 tracking-tight">Assigned Subjects</h1>
            <div class="flex gap-2">
                <a href="{{ route('assigned-subjects.bulkCreate') }}"
                    class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded shadow" title="Bulk Assign Subjects">
                    &#43; Assign Subjects to Cluster
                </a>
            </div>
        </div>

        {{-- Filter bar --}}
        <form method="GET" action="{{ url()->current() }}" class="flex flex-wrap gap-3 mb-6 items-center bg-gray-100 rounded p-3">

            {{-- Track Filter --}}
            <select name="track_id" class="form-select border-gray-300 rounded px-3 py-1">
                <option value="">All Tracks</option>
                @foreach ($tracks as $track)
                    <option value="{{ $track->id }}" {{ request('track_id') == $track->id ? 'selected' : '' }}>
                        {{ $track->name }}
                    </option>
                @endforeach
            </select>

            {{-- Grade Filter --}}
            <select name="grade_level" class="form-select border-gray-300 rounded px-3 py-1">
                <option value="">All Grades</option>
                <option value="11" {{ request('grade_level') == '11' ? 'selected' : '' }}>11</option>
                <option value="12" {{ request('grade_level') == '12' ? 'selected' : '' }}>12</option>
            </select>

            {{-- Academic Year Filter --}}
            <select name="academic_year_id" class="form-select border-gray-300 rounded px-3 py-1">
                <option value="">All Years</option>
                @foreach ($academicYears as $year)
                    <option value="{{ $year->id }}" {{ request('academic_year_id') == $year->id ? 'selected' : '' }}>
                        {{ $year->year_label }}
                    </option>
                @endforeach
            </select>

            {{-- Submit Filter --}}
            <button type="submit" class="bg-gray-700 hover:bg-gray-900 text-white px-3 py-1 rounded text-sm font-semibold">
                Apply
            </button>
        </form>

        {{-- Cluster Navigation --}}
        <div class="flex items-center justify-between gap-3 mb-6 p-4 bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="font-semibold text-gray-700">
                Cluster:
                <span class="bg-teal-100 text-teal-800 px-2 py-0.5 rounded">
                    {{ $clusters->firstWhere('id', $currentClusterId)->name ?? 'Unclustered' }}
                </span>
            </div>

            {{-- Prev Cluster --}}
            @php
                $prevCluster = $clusters->where('id', '<', $currentClusterId)->last();
                $nextCluster = $clusters->where('id', '>', $currentClusterId)->first();
            @endphp

            <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->all(), ['cluster_id' => optional($prevCluster)->id])) }}"
            class="flex items-center gap-2 px-4 py-2 bg-teal-100 hover:bg-teal-200 text-teal-700 rounded-lg font-medium transition-colors {{ !$prevCluster ? 'opacity-50 pointer-events-none' : '' }}">
                <i class="bi bi-chevron-left"></i>
                <span>Previous</span>
            </a>

            {{-- Cluster Picker --}}
            <form method="GET" action="{{ url()->current() }}" class="flex-1 max-w-md mx-4">
                @foreach (request()->except('cluster_id') as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                <select name="cluster_id" class="w-full border-gray-300 rounded-lg px-4 py-2 bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                        onchange="this.form.submit()">
                    @foreach ($clusters as $cluster)
                        <option value="{{ $cluster->id }}" {{ $currentClusterId == $cluster->id ? 'selected' : '' }}>
                            {{ $cluster->name }}
                        </option>
                    @endforeach
                </select>
            </form>

            {{-- Next Cluster --}}
            <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->all(), ['cluster_id' => optional($nextCluster)->id])) }}"
            class="flex items-center gap-2 px-4 py-2 bg-teal-100 hover:bg-teal-200 text-teal-700 rounded-lg font-medium transition-colors {{ !$nextCluster ? 'opacity-50 pointer-events-none' : '' }}">
                <span>Next</span>
                <i class="bi bi-chevron-right"></i>
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Select all bar --}}
        <div class="mb-4 flex items-center gap-2">
            <input type="checkbox" class="rounded border-gray-300 text-teal-600" x-model="allChecked"
                @change="checkAll($event.target.checked)" :checked="allChecked" title="Select All on Page">
            <span class="text-gray-700 text-sm font-medium">Select all on this page</span>
        </div>

        {{-- BULK DELETE BAR --}}
        <template x-if="checked.length">
            <div
                class="fixed bottom-7 left-1/2 -translate-x-1/2 z-50 bg-red-600 text-white flex items-center gap-4 px-8 py-3 rounded-xl shadow-lg transition">
                <span x-text="checked.length + ' selected'" class="font-bold"></span>
                <form action="{{ route('assigned-subjects.bulkDelete') }}" method="POST"
                    @submit="if(!confirm('Are you sure to unassign these assignments?')){$event.preventDefault();}">
                    @csrf
                    <template x-for="val in checked">
                        <input type="hidden" name="selected_assignments[]" :value="val">
                    </template>
                    <button type="submit"
                        class="bg-red-700 hover:bg-red-900 px-4 py-2 rounded font-bold text-xs shadow ml-4">
                        Bulk Unassign
                    </button>
                </form>
            </div>
        </template>

{{-- GROUPED TABLE VIEW --}}
@php
    $grouped = collect($subjects->items())
        ->groupBy(fn($a) => $a->track->name)
        ->map(
            fn($byTrack) => $byTrack
                ->groupBy(fn($a) => optional($a->cluster)->name ?? 'Unclustered')
                ->map(fn($byCluster) => $byCluster->groupBy(fn($a) => ucfirst($a->semester))),
        );
@endphp

@forelse($grouped as $trackName => $clusters)
    <div class="mb-8 border border-teal-400 rounded bg-teal-50 p-4">
        <div class="font-bold text-lg text-teal-900 mb-2">{{ $trackName }}</div>

        @foreach ($clusters as $clusterName => $semesters)
            <div class="mb-6 ml-3">
                <div class="font-semibold text-base text-teal-700 mb-2">&raquo; {{ $clusterName }}</div>

                @foreach ($semesters as $semester => $assignments)
                    <div class="mb-4 ml-3">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-sm font-semibold text-yellow-700">Semester:</span>
                            <span class="font-mono bg-yellow-100 text-yellow-800 rounded px-2 py-0.5">{{ $semester }}</span>
                        </div>

                        <div class="overflow-x-auto bg-white rounded shadow">
                            <table class="min-w-full text-sm text-left border border-gray-200">
                                <thead class="bg-gray-100 text-gray-700 font-semibold">
                                    <tr>
                                        <th class="px-3 py-2 w-10">
                                            <input type="checkbox" id="select-all" class="h-4 w-4">
                                        </th>
                                        <th class="px-3 py-2">Subject</th>
                                        <th class="px-3 py-2">Type</th>
                                        <th class="px-3 py-2">Grade</th>
                                        <th class="px-3 py-2">Year</th>
                                        <th class="px-3 py-2 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($assignments as $assignment)
                                        <tr class="border-t hover:bg-gray-50">
                                            <td class="px-3 py-2">
                                                <input type="checkbox" name="selected_assignments[]"
                                                    value="{{ $assignment->id }}" x-model="checked"
                                                    @change="updateAllChecked"
                                                    class="assignment-checkbox h-4 w-4 text-teal-600 rounded border-gray-300">
                                            </td>
                                            <td class="px-3 py-2 font-bold">
                                                {{ $assignment->subject->title ?? $assignment->subject->name }}

                                                @if (class_basename($assignment->subject_type) === 'CoreSubject')
                                                    <span class="ml-2 text-xs italic text-gray-500">
                                                        (shared across clusters)
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-3 py-2">
                                                <span
                                                    class="px-2 py-0.5 rounded text-xs font-semibold
                                                        {{ class_basename($assignment->subject_type) == 'CoreSubject'
                                                            ? 'bg-blue-100 text-blue-700'
                                                            : 'bg-teal-100 text-teal-700' }}">
                                                    {{ class_basename($assignment->subject_type) }}
                                                </span>
                                            </td>
                                            <td class="px-3 py-2">{{ $assignment->grade_level }}</td>
                                            <td class="px-3 py-2">{{ $assignment->academicYear->year_label }}</td>
                                            <td class="px-3 py-2 text-right">
                                                <a href="{{ route('assigned-subjects.show', $assignment) }}"
                                                    class="bg-sky-500 hover:bg-sky-600 text-white px-3 py-1 rounded text-xs font-bold">
                                                    View
                                                </a>
                                                <!--
                                                <a href="{{ route('assigned-subjects.edit', $assignment) }}"
                                                    class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-xs font-bold ml-2">
                                                    Edit
                                                </a>
                                                -->
                                                <button
                                                    type="button"
                                                    @click="openModal({{ $assignment->id }})"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs font-bold ml-2">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
@empty
    <div class="col-span-full text-center text-gray-500 py-12">No assigned subjects found.</div>
@endforelse

{{-- Hidden single-delete form --}}
<form id="deleteForm" method="POST" x-ref="deleteForm" style="display:none">
    @csrf
    @method('DELETE')
</form>


<div class="mt-6 flex items-center gap-4 justify-between flex-wrap">
    <div class="text-xs text-gray-500">
        Showing {{ $subjects->firstItem() }} to {{ $subjects->lastItem() }} of {{ $subjects->total() }} records
    </div>
    {{ $subjects->appends(request()->except('page'))->links('pagination::tailwind') }}
</div>

{{-- Alpine Delete Modal --}}
<div
    x-show="showModal"
    x-transition
    class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-40"
    style="display:none">

    <div
        @click.away="closeModal"
        class="bg-white p-6 rounded shadow-lg w-full max-w-sm text-center">

        <h2 class="text-xl font-semibold mb-2 text-gray-800">
            Confirm Deletion
        </h2>

        <p class="mb-4 text-gray-600">
            Are you sure you want to unassign this subject?
        </p>

        <div class="flex justify-center gap-4">
            <button
                @click="closeModal"
                type="button"
                class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                Cancel
            </button>

            <button
                @click="
                    $refs.deleteForm.action =
                        '{{ url('admin/assigned-subjects') }}/' + assignmentId;
                    $refs.deleteForm.submit();
                "
                type="button"
                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Delete
            </button>
        </div>
    </div>
</div>

@endsection
