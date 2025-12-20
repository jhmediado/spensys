@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto py-6 px-4 sm:px-6 lg:px-8">

        <!-- Title -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            ✏️ Input Grades: <span class="text-indigo-600">{{ $assignment->student->full_name }}</span>
        </h2>

        <!-- Assignment Details -->
        <div class="bg-white shadow rounded-lg p-4 mb-6">
            <p class="text-gray-700">
                <span class="font-semibold">Subject:</span> {{ $assignment->assignedSubject->subject->name }}<br>
                <span class="font-semibold">Academic Year:</span> {{ $assignment->academicYear->name }}<br>
                <span class="font-semibold">Semester:</span> {{ $assignment->semester }}
            </p>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('teacher.grade_inputs.update', $assignment->id) }}"
            class="bg-white shadow rounded-lg p-6 space-y-4">
            @csrf
            @method('PUT')

            @foreach (['q1', 'q2', 'q3', 'q4'] as $q)
                <div>
                    <label for="{{ $q }}" class="block text-sm font-medium text-gray-700">
                        {{ strtoupper($q) }}:
                    </label>
                    <input type="number" name="{{ $q }}" id="{{ $q }}"
                        value="{{ old($q, $assignment->$q) }}" min="0" max="100" step="0.01"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
                           focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
            @endforeach

            <!-- Buttons -->
            <div class="flex items-center gap-3 pt-4">
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md shadow hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Save Grades
                </button>
                <a href="{{ route('teacher.grade_inputs.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-800 text-sm font-medium rounded-md shadow hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400">
                    Back
                </a>
            </div>
        </form>

    </div>
@endsection
