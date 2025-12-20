@extends('layouts.app')
@section('content')
    <div class="max-w-xl mx-auto px-4 py-8">
        <h1 class="text-xl font-bold mb-6 text-gray-800">
            {{ isset($assignedSubject) ? 'Edit Assigned Subject' : 'Assign New Subject' }}
        </h1>
        <form
            action="{{ isset($assignedSubject) ? route('assigned-subjects.update', $assignedSubject) : route('assigned-subjects.store') }}"
            method="POST" class="space-y-6 bg-white p-6 rounded shadow">
            @csrf
            @if (isset($assignedSubject))
                @method('PUT')
            @endif

            {{-- Track --}}
            <div>
                <label for="track_id" class="block mb-1 font-medium text-gray-700">Track *</label>
                <select name="track_id" id="track_id" required
                    class="block w-full rounded border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Track</option>
                    @foreach ($tracks as $track)
                        <option value="{{ $track->id }}"
                            {{ old('track_id', $assignedSubject->track_id ?? '') == $track->id ? 'selected' : '' }}>
                            {{ $track->name }}
                        </option>
                    @endforeach
                </select>
                @error('track_id')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            {{-- Cluster --}}
            <div>
                <label for="cluster_id" class="block mb-1 font-medium text-gray-700">Cluster (Optional)</label>
                <select name="cluster_id" id="cluster_id"
                    class="block w-full rounded border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">None</option>
                    @foreach ($clusters as $cluster)
                        <option value="{{ $cluster->id }}"
                            {{ old('cluster_id', $assignedSubject->cluster_id ?? '') == $cluster->id ? 'selected' : '' }}>
                            {{ $cluster->name }}
                        </option>
                    @endforeach
                </select>
                @error('cluster_id')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            {{-- Subject Type --}}
            <div>
                <label for="subject-type-select" class="block mb-1 font-medium text-gray-700">Subject Type *</label>
                <select name="subject_type" id="subject-type-select" required
                    class="block w-full rounded border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Type</option>
                    <option value="App\Models\CoreSubject"
                        {{ old('subject_type', $assignedSubject->subject_type ?? '') == 'App\Models\CoreSubject' ? 'selected' : '' }}>
                        Core Subject
                    </option>
                    <option value="App\Models\Elective"
                        {{ old('subject_type', $assignedSubject->subject_type ?? '') == 'App\Models\Elective' ? 'selected' : '' }}>
                        Elective
                    </option>
                </select>
                @error('subject_type')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            {{-- Core Subject --}}
            <div id="subject-select-core" class="hidden">
                <label for="core-subject-select" class="block mb-1 font-medium text-gray-700">Core Subject *</label>
                <select name="subject_id" id="core-subject-select"
                    class="block w-full rounded border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Core Subject</option>
                    @foreach ($coreSubjects as $subject)
                        <option value="{{ $subject->id }}" @if (old('subject_type', $assignedSubject->subject_type ?? '') == 'App\Models\CoreSubject' &&
                                old('subject_id', $assignedSubject->subject_id ?? '') == $subject->id) selected @endif>
                            {{ $subject->title }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Elective --}}
            <div id="subject-select-elective" class="hidden">
                <label for="elective-select" class="block mb-1 font-medium text-gray-700">Elective *</label>
                <select name="subject_id" id="elective-select"
                    class="block w-full rounded border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Elective</option>
                    @foreach ($electives as $subject)
                        <option value="{{ $subject->id }}" @if (old('subject_type', $assignedSubject->subject_type ?? '') == 'App\Models\Elective' &&
                                old('subject_id', $assignedSubject->subject_id ?? '') == $subject->id) selected @endif>
                            {{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            @error('subject_id')
                <span class="text-red-600 text-xs">{{ $message }}</span>
            @enderror

            {{-- Academic Year --}}
            <div>
                <label for="academic_year_id" class="block mb-1 font-medium text-gray-700">Academic Year *</label>
                <select name="academic_year_id" id="academic_year_id" required
                    class="block w-full rounded border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Academic Year</option>
                    @foreach ($academicYears as $year)
                        <option value="{{ $year->id }}"
                            {{ old('academic_year_id', $assignedSubject->academic_year_id ?? '') == $year->id ? 'selected' : '' }}>
                            {{ $year->year_label }}
                        </option>
                    @endforeach
                </select>
                @error('academic_year_id')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            {{-- Semester --}}
            <div>
                <label for="semester" class="block mb-1 font-medium text-gray-700">Semester *</label>
                <select name="semester" id="semester" required
                    class="block w-full rounded border-gray-300 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select</option>
                    <option value="1" {{ old('semester', $assignedSubject->semester ?? '') == 1 ? 'selected' : '' }}>
                        First</option>
                    <option value="2" {{ old('semester', $assignedSubject->semester ?? '') == 2 ? 'selected' : '' }}>
                        Second</option>
                </select>
                @error('semester')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center gap-2 mt-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">
                    {{ isset($assignedSubject) ? 'Update' : 'Assign' }}
                </button>
                <a href="{{ route('assigned-subjects.index') }}" class="text-gray-600 hover:text-gray-900 underline">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page DOM loaded');
            updateSubjectFields();
            document.getElementById('subject-type-select').addEventListener('change', function() {
                console.log('subject-type-select changed');
                updateSubjectFields();
            });
        });

        function updateSubjectFields() {
            var type = document.getElementById('subject-type-select').value;
            console.log('updateSubjectFields called. Type:', type);
            var coreDiv = document.getElementById('subject-select-core');
            var coreSel = document.getElementById('core-subject-select');
            var electiveDiv = document.getElementById('subject-select-elective');
            var electiveSel = document.getElementById('elective-select');

            // Always hide both first, disable both
            coreDiv.classList.add('hidden');
            coreSel.disabled = true;
            electiveDiv.classList.add('hidden');
            electiveSel.disabled = true;
            // Show and enable only one
            if (type === 'App\\Models\\CoreSubject' || type === 'App\Models\CoreSubject') {
                coreDiv.classList.remove('hidden');
                coreSel.disabled = false;
            }
            if (type === 'App\\Models\\Elective' || type === 'App\Models\\Elective') {
                electiveDiv.classList.remove('hidden');
                electiveSel.disabled = false;
            }
        }
        document.addEventListener('DOMContentLoaded', function() {
            updateSubjectFields();
            document.getElementById('subject-type-select').addEventListener('change', updateSubjectFields);
        });
    </script>

    {{-- checkpoint --}}
@endsection
@endsection