@extends('layouts.app')

@section('content')



    <div class="container mx-auto px-2 py-6">

        {{-- !!NOTE: This is not currently being used. --}}
        <h1 class="text-3xl font-bold mb-8 text-blue-800 text-center">Section Management</h1>

        <!-- Filter Controls -->
        <form method="GET" action="{{ route('admin.sections.index') }}" class="flex flex-wrap gap-4 items-end mb-6">
            <div>
                <label for="strand_id" class="block text-xs font-bold">Strand</label>
                <select name="strand_id" id="strand_id" class="rounded-lg py-2 px-3 w-40 border-gray-300">
                    <option value="">All Strands</option>
                    @foreach ($strands as $strand)
                        <option value="{{ $strand->id }}" {{ request('strand_id') == $strand->id ? 'selected' : '' }}>
                            {{ $strand->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="grade_level" class="block text-xs font-bold">Grade Level</label>
                <select name="grade_level" id="grade_level" class="rounded-lg py-2 px-3 w-32 border-gray-300">
                    <option value="">All Grades</option>
                    <option value="11" {{ request('grade_level') == '11' ? 'selected' : '' }}>Grade 11</option>
                    <option value="12" {{ request('grade_level') == '12' ? 'selected' : '' }}>Grade 12</option>
                </select>
            </div>
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow text-sm font-bold">Filter</button>
            @if (request()->has('track_id') || request()->has('grade_level'))
                <a href="{{ route('admin.sections.index') }}" class="ml-2 text-sm text-blue-500 hover:underline">Clear
                    Filters</a>
            @endif
        </form>

        @forelse ($sections as $section)
            <div
                class="bg-gradient-to-tr from-blue-50 via-white to-blue-100 rounded-2xl shadow-md p-6 mb-8 transition transform hover:scale-[1.01] hover:shadow-lg duration-150">
                <div class="flex flex-col sm:flex-row sm:justify-between items-start sm:items-center mb-4">
                    <div>
                        <!-- Section name & strand -->
                        <div class="mb-2">
                            <div class="text-2xl font-semibold text-blue-900 tracking-tight">
                                Grade {{ $section->grade_level ?? '-' }} - {{ $section->strand?->name ?? '-' }}
                                {{ $section->name }}
                            </div>
                        </div>
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-xs bg-gray-200 text-gray-700 px-2 py-1 rounded">Adviser:
                                {{ $section->adviser ?? 'TBA' }}</span>
                        </div>
                    </div>
                    <a href="{{ route('admin.sections.edit', $section) }}"
                        class="inline-block mt-3 sm:mt-0 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg shadow transition-all focus:ring-2 focus:ring-blue-300">Manage
                        Students</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border border-blue-100 rounded-t-lg overflow-hidden">
                        <thead>
                            <tr class="bg-blue-100 text-blue-900 text-left">
                                <th class="py-2 px-3 font-semibold">Name</th>
                                <th class="py-2 px-3 font-semibold">Strand</th>
                                <th class="py-2 px-3 font-semibold text-center">Grade Level</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($section->students as $student)
                                <tr class="odd:bg-white even:bg-blue-50 group transition">
                                    <td
                                        class="py-2 px-3 whitespace-nowrap font-medium group-hover:bg-blue-50 group-hover:text-blue-900">
                                        {{ $student->first_name }} {{ $student->last_name }}
                                    </td>
                                    <td class="py-2 px-3 whitespace-nowrap">
                                        @if ($student->strand)
                                            <span
                                                class="inline-block rounded px-2 py-1 bg-blue-200 text-blue-800 font-semibold text-xs shadow-sm">
                                                {{ $student->strand->name }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="py-2 px-3 text-center font-semibold">
                                        <span
                                            class="inline-block bg-gray-100 text-gray-700 rounded px-2 py-1">{{ $student->grade_level }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-blue-400 italic">
                                        <svg class="inline h-5 w-5 text-blue-300 mr-1" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 17v-6h6v6m2 2v-8a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v8m8 0H5" />
                                        </svg>
                                        No students assigned yet
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div
                class="bg-yellow-50 border-l-4 border-yellow-400 p-6 mt-10 rounded text-yellow-700 max-w-2xl mx-auto text-center text-lg">
                <strong>No sections created yet.</strong><br>
                Start adding sections to organize your students!
            </div>
        @endforelse
    </div>
@endsection
