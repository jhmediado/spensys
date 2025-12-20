@extends('layouts.app')

@section('content')
    <div class="container mx-auto mt-8 max-w-lg">
        <h1 class="text-2xl font-bold mb-6">Assign Subject to Teacher</h1>

        @if ($errors->any())
            <div class="mb-4 text-red-700 bg-red-100 border border-red-300 px-4 py-2 rounded">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.teacher_subjects.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-2 font-medium">Teacher</label>
                <select name="employee_id" class="w-full border rounded px-3 py-2" required>
                    <option value="">Select Teacher</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}">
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
                        <option value="{{ $subject->id }}">{{ $subject->name }} ({{ $subject->code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Assign</button>
                <a href="{{ route('admin.teacher_subjects.index') }}" class="text-gray-500 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
