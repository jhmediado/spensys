@extends('layouts.app')

@section('content')
    <div class="container mx-auto mt-8 max-w-lg">
        <h1 class="text-2xl font-bold mb-6">Edit Teacher Subject Assignment</h1>

        @if ($errors->any())
            <div class="mb-4 text-red-700 bg-red-100 border border-red-300 px-4 py-2 rounded">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 text-red-700 bg-red-100 border border-red-300 px-4 py-2 rounded">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.teacher_subjects.update', $assignment->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-2 font-medium">Teacher</label>
                <select name="employee_id" class="w-full border rounded px-3 py-2" required>
                    <option value="">Select Teacher</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}"
                            {{ $teacher->id == $assignment->employee_id ? 'selected' : '' }}>
                            {{ $teacher->first_name }} {{ $teacher->middle_name }} {{ $teacher->last_name }}
                            ({{ $teacher->employee_code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-2 font-medium">Subject</label>
                <select name="subject_id" class="w-full border rounded px-3 py-2" required>
                    <option value="">Select Subject</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}"
                            {{ $subject->id == $assignment->subject_id ? 'selected' : '' }}>
                            {{ $subject->name }} ({{ $subject->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-between">
                <button type="submit"
                    class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Update</button>
                <a href="{{ route('admin.teacher_subjects.index') }}" class="text-gray-500 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
