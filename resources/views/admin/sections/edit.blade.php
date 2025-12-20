@extends('layouts.app')

@section('content')
    <div class="container mx-auto max-w-3xl px-4 py-8">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-blue-800 mb-1">Assign Students to Section</h2>
            <div class="flex items-center gap-4 mb-2 text-sm text-gray-700">
                <span class="font-semibold">Section:</span>
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-bold">
                    Grade {{ $section->grade_level }} - {{ $section->strand?->name ?? '-' }} {{ $section->name }}
                </span>
            </div>
            <div class="text-xs text-gray-500 mb-2">Hold <kbd class="bg-gray-200 px-1 py-0.5 rounded text-xs">Ctrl</kbd> or
                <kbd class="bg-gray-200 px-1 py-0.5 rounded text-xs">Cmd</kbd> to select multiple students.
            </div>
        </div>

        <form method="POST" action="{{ route('admin.sections.update', $section) }}"
            class="bg-white p-6 rounded-lg shadow space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-bold mb-2 text-gray-700">Select Students to Assign:</label>
                <!-- New search input -->
                <div class="mb-3">
                    <input id="student-search" placeholder="Search students…" class="w-full border p-2 rounded"
                        oninput="filterStudentOptions()" type="text" />
                </div>
                <select name="student_ids[]" multiple
                    class="block w-full border-2 border-blue-200 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-blue-400 transition"
                    size="12">
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" @if (in_array($student->id, old('student_ids', $section->students->pluck('id')->toArray()))) selected @endif>
                            {{ $student->first_name }} {{ $student->last_name }}
                            @if ($student->strand)
                                — {{ $student->strand->name }}
                            @endif
                            (Grade: {{ $student->grade_level }})
                        </option>
                    @endforeach
                </select>
                @error('student_ids')
                    <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex gap-4 flex-wrap items-center">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded shadow transition-all focus:ring-2 focus:ring-blue-400">
                    Update Section
                </button>
                <a href="{{ route('admin.sections.index') }}"
                    class="inline-block text-blue-600 hover:underline hover:text-blue-800 font-medium ml-2">
                    ← Back to Sections
                </a>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            function filterStudentOptions() {
                let filter = document.getElementById('student-search').value.toLowerCase();
                let select = document.querySelector('select[name="student_ids[]"]');
                for (let option of select.options) {
                    let text = option.text.toLowerCase();
                    option.style.display = (text.includes(filter)) ? '' : 'none';
                }
            }
        </script>
    @endpush
@endsection
