@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Assign Subjects to Cluster</h1>

    {{-- ERROR ALERT --}}
    @if ($errors->any())
        <div class="mb-6 rounded-md bg-red-50 border border-red-200 text-red-700 px-4 py-3">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER FORM --}}
    <form action="{{ route('assigned-subjects.bulkCreate') }}" method="GET" 
          class="mb-8 bg-white p-6 rounded-lg shadow-md grid grid-cols-1 sm:grid-cols-3 gap-6">

        {{-- Academic Year --}}
        <div>
            <label for="academic_year_id" class="block text-sm font-medium text-gray-700">
                Academic Year <span class="text-red-500">*</span>
            </label>
            <select name="academic_year_id" id="academic_year_id"
        class="block w-full p-3 rounded-md border-gray-300 bg-gray-50"
        onchange="this.form.submit()">

                <option value="">Select Academic Year</option>
                @foreach ($academicYears as $year)
                    <option value="{{ $year->id }}" 
                        {{ request('academic_year_id') == $year->id ? 'selected' : '' }}>
                        {{ $year->year_label }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Track --}}
        <div>
            <label for="track_id" class="block text-sm font-medium text-gray-700">
                Track <span class="text-red-500">*</span>
            </label>
            <select name="track_id" id="track_id"
        class="block w-full p-3 rounded-md border-gray-300 bg-gray-50
               {{ !request('academic_year_id') ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : '' }}"
        onchange="this.form.submit()"
        {{ !request('academic_year_id') ? 'disabled' : '' }}>

                <option value="">Select Track</option>
                @foreach ($tracks as $track)
                    <option value="{{ $track->id }}" {{ request('track_id') == $track->id ? 'selected' : '' }}>
                        {{ $track->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Cluster --}}
        <div>
            <label for="cluster_id" class="block text-sm font-medium text-gray-700">Cluster</label>
           <select name="cluster_id" id="cluster_id"
        class="block w-full p-3 rounded-md border-gray-300 bg-gray-50
               {{ !request('track_id') ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : '' }}"
        onchange="this.form.submit()"
        {{ !request('track_id') ? 'disabled' : '' }}>

                <option value="">All Clusters</option>
                @foreach ($clusters as $cluster)
                    <option value="{{ $cluster->id }}" {{ request('cluster_id') == $cluster->id ? 'selected' : '' }}>
                        {{ $cluster->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </form>

    {{-- RESET SELECT CASCADE --}}
    <script>
        document.getElementById('academic_year_id').addEventListener('change', function() {
            document.getElementById('track_id').value = '';
            document.getElementById('cluster_id').value = '';
        });
        document.getElementById('track_id').addEventListener('change', function() {
            document.getElementById('cluster_id').value = '';
        });
    </script>

    {{-- MAIN FORM --}}
    @if (request('academic_year_id') && request('track_id'))
        <form action="{{ route('assigned-subjects.bulkStore') }}" method="POST"
              class="space-y-8 bg-white p-6 rounded-lg shadow-md" autocomplete="off">
            @csrf

            <input type="hidden" name="academic_year_id" value="{{ request('academic_year_id') }}">
            <input type="hidden" name="track_id" value="{{ request('track_id') }}">
            <input type="hidden" name="cluster_id" value="{{ request('cluster_id') }}">

            {{-- SUBJECT SELECTION --}}
            <div>
                {{-- Subject Rules Legend --}}
                <div class="mb-4 rounded-md border border-gray-200 bg-gray-50 p-3 text-sm text-gray-700">
                    <p class="font-semibold mb-1">Assignment Rules:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        <li>
                            <span class="font-semibold text-blue-700">Core Subjects</span>
                            are <strong>shared across all clusters</strong> for the selected
                            academic year and grade level.
                        </li>
                        <li>
                            <span class="font-semibold text-teal-700">Electives</span>
                            are assigned <strong>per cluster</strong>.
                        </li>
                    </ul>
                </div>

                <label class="block mb-2 font-semibold text-gray-800">Subjects <span class="text-red-500">*</span></label>
                <div class="mb-3 flex flex-col sm:flex-row sm:items-center gap-3">
                    {{-- Search box with icon --}}
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-2 flex items-center text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                            </svg>
                        </span>
                        <input type="text" placeholder="Filter subjects..." id="subject-filter"
                               class="pl-8 pr-3 py-2 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-600 focus:border-blue-600">
                    </div>
                    <div class="flex gap-4 text-xs items-center">
                        <label class="cursor-pointer flex items-center gap-1">
                            <input type="checkbox" id="select-all-visible" class="rounded border-gray-300">
                            <span>Select All Visible</span>
                        </label>
                        <span id="selected-count" class="text-gray-600" aria-live="polite"></span>
                    </div>
                </div>

                {{-- Subject table --}}
                <div class="h-64 overflow-y-auto border rounded-md bg-gray-50 shadow-inner">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100 sticky top-0 z-10">
                            <tr>
                                <th class="w-8"></th>
                                <th class="text-left px-2 py-1 text-xs uppercase tracking-wide text-gray-600">Subject</th>
                                <th class="text-left px-2 py-1 text-xs uppercase tracking-wide text-gray-600">Type</th>
                            </tr>
                        </thead>
                        <tbody id="subject-list">
                            @forelse ($coreSubjects as $subject)
                                <tr class="subject-row odd:bg-white even:bg-gray-50 hover:bg-blue-50 transition"
                                    data-type="core" data-title="{{ strtolower($subject->title) }}">
                                    <td class="px-2">
                                        <input type="checkbox" class="subject-checkbox rounded border-gray-300"
                                               name="core_subject_ids[]" value="{{ $subject->id }}"
                                               {{ in_array($subject->id, old('core_subject_ids', [])) ? 'checked' : '' }}>
                                    </td>
                                    <td class="px-2 py-1">
                                        {{ $subject->title }}
                                        <span class="ml-2 text-xs italic text-gray-500">
                                            (shared across clusters)
                                        </span>
                                    </td>
                                    <td class="px-2 py-1">
                                        <span class="inline-block px-2 py-0.5 text-xs rounded bg-blue-100 text-blue-800">Core</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-gray-500 py-4">No Core Subjects found.</td></tr>
                            @endforelse

                            @forelse ($electives as $subject)
                                <tr class="subject-row odd:bg-white even:bg-gray-50 hover:bg-blue-50 transition"
                                    data-type="elective" data-title="{{ strtolower($subject->name) }}">
                                    <td class="px-2">
                                        <input type="checkbox" class="subject-checkbox rounded border-gray-300"
                                               name="elective_subject_ids[]" value="{{ $subject->id }}"
                                               {{ in_array($subject->id, old('elective_subject_ids', [])) ? 'checked' : '' }}>
                                    </td>
                                    <td class="px-2 py-1">{{ $subject->name }}</td>
                                    <td class="px-2 py-1">
                                        <span class="inline-block px-2 py-0.5 text-xs rounded bg-teal-100 text-teal-800">Elective</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-gray-500 py-4">No Elective Subjects found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($errors->has('at_least_one_subject'))
                    <p class="text-red-600 text-xs mt-1">{{ $errors->first('at_least_one_subject') }}</p>
                @endif
            </div>

           {{-- Academic Years, Semesters, Grade Level --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

    {{-- Academic Years --}}
    <div>
        <label class="block mb-1 font-semibold text-gray-700">
            Academic Year(s) <span class="text-red-500">*</span>
        </label>
        <div class="space-y-2 max-h-40 overflow-y-auto border rounded-md p-3 bg-gray-50">
            @foreach ($academicYears as $year)
                <label class="flex items-center space-x-2">
                    <input type="checkbox" name="academic_year_ids[]" value="{{ $year->id }}"
                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-600"
                        {{ in_array($year->id, old('academic_year_ids', [])) || request('academic_year_id') == $year->id ? 'checked' : '' }}>
                    <span>{{ $year->year_label }}</span>
                </label>
            @endforeach
        </div>
        @error('academic_year_ids')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Semester --}}
    <div>
        <label for="grade_level" class="block mb-1 font-semibold text-gray-700">
            Semester <span class="text-red-500">*</span>
        </label>

         <select name="semesters[]" id="semester"
        class="block w-full p-3 rounded-md border-gray-300 bg-gray-50">

            <option value="">Select Semester</option>
            <option value="1" {{ old('semester') == '1' ? 'selected' : '' }}>
                First
            </option>
            <option value="2" {{ old('semester') == '2' ? 'selected' : '' }}>
                Second
            </option>
        </select>

        @error('semester')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Grade Level --}}
    <div>
        <label for="grade_level" class="block mb-1 font-semibold text-gray-700">
            Grade Level <span class="text-red-500">*</span>
        </label>
        <select name="grade_level" id="grade_level" required
            class="block w-full p-3 rounded-md border-gray-300 bg-gray-50 focus:ring-blue-600 focus:border-blue-600">
            <option value="">Select Grade</option>
            <option value="11" {{ old('grade_level') == '11' ? 'selected' : '' }}>11</option>
            <option value="12" {{ old('grade_level') == '12' ? 'selected' : '' }}>12</option>
        </select>
        @error('grade_level')
            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

</div>


            {{-- ACTION BAR --}}
            <div class="mt-6 flex justify-end space-x-2">
                <a href="{{ route('assigned-subjects.index') }}" 
                class="px-4 py-2 border border-gray-300 rounded-md bg-white hover:bg-gray-100">
                Cancel
                </a>
                <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Save Assignments
                </button>
            </div>
        </form>
    @else
        <div class="text-gray-700 text-base border border-yellow-200 rounded-md bg-yellow-50 p-6 mt-8">
            Please select an <strong>Academic Year</strong>, then a <strong>Track</strong>, then optionally a <strong>Cluster</strong> to begin bulk assigning subjects.
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    const filterInput = document.getElementById('subject-filter');
    if (filterInput) {
        const subjectRows = Array.from(document.querySelectorAll('.subject-row'));
        const subjectCheckboxes = document.querySelectorAll('.subject-checkbox');
        const selectAllVisible = document.getElementById('select-all-visible');
        const selectedCountSpan = document.getElementById('selected-count');
        const bulkAssignBtn = document.getElementById('bulk-assign-btn');

        // Filter subjects
        filterInput.addEventListener('input', () => {
            const term = filterInput.value.trim().toLowerCase();
            subjectRows.forEach(row => {
                row.style.display = row.dataset.title.includes(term) ? '' : 'none';
            });
        });

        // Select all visible
        selectAllVisible.addEventListener('change', () => {
            subjectRows.forEach(row => {
                if (row.style.display !== 'none') {
                    row.querySelector('.subject-checkbox').checked = selectAllVisible.checked;
                }
            });
            updateSelectedCount();
        });

        // Update count
        function updateSelectedCount() {
            let cnt = document.querySelectorAll('.subject-checkbox:checked').length;
            selectedCountSpan.textContent = cnt ? `${cnt} selected` : '';
            bulkAssignBtn.disabled = (cnt === 0);
        }

        subjectCheckboxes.forEach(cb => cb.addEventListener('change', () => {
            updateSelectedCount();
            cb.closest('tr').classList.toggle('bg-blue-100', cb.checked);
        }));

        updateSelectedCount();
    }
</script>
@endsection
