@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Assigned Subject Details</h1>
        <!-- <a href="{{ route('assigned-subjects.index') }}"
           class="text-sm text-blue-600 hover:underline">← Back to List</a> -->
    </div>

    {{-- Details Card --}}
    <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-200">
        <dl class="divide-y divide-gray-200">
            {{-- Track --}}
            <div class="flex justify-between px-6 py-4 bg-gray-50">
                <dt class="font-semibold text-gray-700">Track</dt>
                <dd class="text-gray-800">{{ $assignedSubject->track->name }}</dd>
            </div>

            {{-- Cluster --}}
            <div class="flex justify-between px-6 py-4">
                <dt class="font-semibold text-gray-700">Cluster</dt>
                <dd class="text-gray-800">{{ $assignedSubject->cluster->name ?? '-' }}</dd>
            </div>

            {{-- Subject --}}
            <div class="flex justify-between px-6 py-4 bg-gray-50">
                <dt class="font-semibold text-gray-700">Subject</dt>
                <dd class="text-gray-800">
                    {{ $assignedSubject->subject->title ?? $assignedSubject->subject->name }}
                </dd>
            </div>

            {{-- Type --}}
            <div class="flex justify-between px-6 py-4">
                <dt class="font-semibold text-gray-700">Type</dt>
                <dd>
                    <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded bg-gray-100 text-gray-700">
                        {{ class_basename($assignedSubject->subject_type) }}
                    </span>
                </dd>
            </div>

            {{-- Academic Year --}}
            <div class="flex justify-between px-6 py-4 bg-gray-50">
                <dt class="font-semibold text-gray-700">Academic Year</dt>
                <dd class="text-gray-800">{{ $assignedSubject->academicYear->year_label }}</dd>
            </div>

            {{-- Semester --}}
            <div class="flex justify-between px-6 py-4">
                <dt class="font-semibold text-gray-700">Semester</dt>
                <dd>
                    <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded bg-blue-100 text-blue-800">
                        {{ $assignedSubject->semester == 1 ? 'First' : ($assignedSubject->semester == 2 ? 'Second' : $assignedSubject->semester) }}
                    </span>
                </dd>
            </div>
        </dl>
    </div>

    {{-- Action Buttons --}}
    <div class="mt-8 flex gap-3">
        <a href="{{ route('assigned-subjects.edit', $assignedSubject) }}"
           class="inline-flex items-center px-4 py-2 rounded-lg bg-yellow-500 text-white text-sm font-medium hover:bg-yellow-600 transition">
            ✏️ Edit
        </a>
        <a href="{{ route('assigned-subjects.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200 transition">
            ← Back
        </a>
    </div>
</div>
@endsection
