@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-8 px-2">
        <div class="mb-8 flex flex-wrap gap-4 justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold mb-2">
                    ✨ Student Rankings
                    <span class="text-blue-500 text-lg font-medium">by Track & Cluster</span>
                </h1>
                <div class="flex gap-6 text-gray-500">
                    <span class="font-bold">{{ $students->count() }}</span> Students
                    <span class="font-bold">{{ $tracks->count() }}</span> Tracks
                </div>
            </div>
            <div class="flex items-center gap-4">
                <!-- Academic Year Dropdown -->
                <form method="GET" action="{{ route('admin.ranks.view') }}">
                    <label for="academic_year_id" class="mr-2 font-bold text-gray-700">Academic Year:</label>
                    <select name="academic_year_id" id="academic_year_id"
                        class="px-3 py-2 border rounded focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                        onchange="this.form.submit()">
                        @foreach ($academicYears as $year)
                            <option value="{{ $year->id }}" {{ $selectedYear->id == $year->id ? 'selected' : '' }}>
                                {{ $year->year_label }}
                            </option>
                        @endforeach
                    </select>
                </form>
                <!-- Rank Button: Only enabled when the selected year is the current -->
                <form x-data="{ loading: false }"
                    x-on:submit="if(confirm('Re-rank all students?')) { loading=true; } else { return false; }"
                    method="POST" action="{{ route('admin.ranks.rank') }}">
                    @csrf
                    <button type="submit"
                        :disabled="loading || {{ $selectedYear->id != $currentAcademicYear->id ? 'true' : 'false' }}"
                        class="px-5 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 shadow flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <!-- Spinner only during loading -->
                        <svg x-show="loading" xmlns="http://www.w3.org/2000/svg" class="animate-spin h-5 w-5" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z" />
                        </svg>
                        <!-- Trophy when idle -->
                        <svg x-show="!loading" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8V7a5 5 0 10-10 0v1H5a2 2 0 00-2 2v1a7 7 0 007 7v2H9a1 1 0 100 2h6a1 1 0 100-2h-1v-2a7 7 0 007-7v-1a2 2 0 00-2-2h-2z" />
                        </svg>
                        <span x-text="loading ? 'Ranking...' : 'Rank Students'"></span>
                    </button>
                </form>
            </div>
        </div>

        @if (isset($unranked) && $unranked->count())
            <div x-data="{ open: false }" class="mb-6 max-w-2xl mx-auto">
                <button @click="open=!open"
                    class="w-full flex items-center justify-between bg-yellow-100 border border-yellow-300 text-yellow-800 rounded px-4 py-3 hover:bg-yellow-200 transition font-medium shadow">
                    <span>
                        <svg class="inline w-5 h-5 text-yellow-500 mr-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M12 8v.01" />
                        </svg>
                        <span>{{ $unranked->count() }}</span> Grade 11 student(s) <b>are not ranked</b> this year.
                    </span>
                    <svg :class="{ 'rotate-180': open }" class="h-5 w-5 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" x-transition
                    class="border border-t-0 border-yellow-200 bg-yellow-50 px-4 py-2 rounded-b shadow-sm">
                    <ul class="space-y-1 text-sm list-disc ml-5 mt-1">
                        @foreach ($unranked as $student)
                            <li>
                                <span class="font-semibold">{{ $student->last_name }}, {{ $student->first_name }}</span>
                                @if ($student->cluster)
                                    <span class="ml-2 text-gray-500">[{{ $student->cluster->name }}]</span>
                                @endif
                                @if ($student->track)
                                    <span class="ml-2 text-gray-400">/ {{ $student->track->name }}</span>
                                @endif
                                {{-- Reason --}}
                                <div class="text-xs text-red-600 ml-2 inline">
                                    @if (!$student->is_passed)
                                        Not marked as passed
                                    @elseif(is_null($student->jhs_average))
                                        Missing JHS average
                                    @elseif(!$student->cluster_id || !$student->track_id)
                                        Missing cluster or track
                                    @else
                                        Not yet ranked
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif


        @if (session('success'))
            <div class="mb-6 max-w-xl mx-auto">
                <div
                    class="bg-green-100 border border-green-200 text-green-800 rounded px-4 py-3 flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <button class="ml-4 text-lg" onclick="this.parentElement.parentElement.remove()">&times;</button>
                </div>
            </div>
        @endif

        <div class="space-y-8">
            @foreach ($tracks as $trackId => $clusters)
                <div x-data="{ open: true }" class="bg-blue-50 rounded-lg shadow border overflow-hidden">
                    <!-- TRACK HEADER Accordion -->
                    <button @click="open = !open"
                        class="flex justify-between items-center w-full px-6 py-4 text-xl font-semibold hover:bg-blue-100 rounded-t-lg focus:outline-none transition"
                        aria-controls="track-{{ $trackId }}-body" :aria-expanded="open ? 'true' : 'false'">
                        <span>
                            <span class="text-blue-900 font-bold">Track:</span>
                            <span class="bg-blue-200 text-blue-900 font-mono rounded px-3 py-1 mx-1 text-base leading-none">
                                {{ optional(optional($clusters->first())->first()->track)->name ?? ($trackId ?? 'Unknown') }}
                            </span>
                            <span class="ml-2 text-gray-500 text-base">
                                ({{ $clusters->flatten(1)->count() }} students /
                                {{ $clusters->count() }} clusters)
                            </span>
                        </span>
                        <svg class="w-6 h-6 ml-4 transform transition-transform duration-200" :class="{ 'rotate-90': open }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <div x-show="open" x-transition>
                        <!-- Quick cluster nav for 6+ clusters -->
                        @if ($clusters->count() > 5)
                            <div class="flex gap-2 py-3 overflow-x-auto no-scrollbar mb-2 px-6 bg-blue-100 border-b">
                                @foreach ($clusters as $clusterId => $studentGroup)
                                    <a href="#track-{{ $trackId }}-cluster-{{ $clusterId }}"
                                        class="px-3 py-1 bg-blue-200 rounded-full text-xs font-bold text-blue-900 hover:bg-blue-300 shrink-0 focus:ring-2 ring-blue-400">
                                        {{ optional($studentGroup->first()->cluster)->name ?? $clusterId }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        @foreach ($clusters as $clusterId => $studentGroup)
                            @php $limit = 10; @endphp
                            <div id="track-{{ $trackId }}-cluster-{{ $clusterId }}" x-data="{ openC: true, openRows: false }"
                                class="bg-white mb-8 rounded shadow border mx-4 my-2">

                                <!-- Cluster header row -->
                                <button @click="openC = !openC"
                                    class="w-full flex items-center justify-between px-4 py-2 text-lg font-semibold hover:bg-gray-100 focus:outline-none transition sticky top-0 z-10 bg-white border-b"
                                    aria-controls="cluster-{{ $clusterId }}-students"
                                    :aria-expanded="openC ? 'true' : 'false'">
                                    <span>
                                        <span class="font-bold text-gray-800">Cluster:</span>
                                        <span
                                            class="inline-block px-2 py-1 bg-gray-200 text-gray-800 rounded font-mono text-sm mx-1">
                                            {{ optional($studentGroup->first()->cluster)->name ?? ($clusterId ?? 'Unknown') }}
                                        </span>
                                        <span class="ml-2 text-gray-400 text-base">({{ $studentGroup->count() }}
                                            students)</span>
                                    </span>
                                    <svg class="w-5 h-5 transition-transform duration-200" :class="{ 'rotate-90': openC }"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                                <div x-show="openC" x-transition>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full text-sm">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th class="px-4 py-2 text-left text-gray-600">Rank</th>
                                                    <th class="px-4 py-2 text-left">Enrollment #</th>
                                                    <th class="px-4 py-2 text-left">LRN</th>
                                                    <th class="px-4 py-2 text-left">Name</th>
                                                    <th class="px-4 py-2 text-left">JHS Average</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($studentGroup->values() as $idx => $student)
                                                    <tr x-show="openRows || {{ $idx }} < {{ $limit }}"
                                                        @class([
                                                            'bg-green-50' => $student->rank == 1,
                                                            'bg-blue-50' => $student->rank == 2,
                                                            'bg-amber-50' => $student->rank == 3,
                                                        ])>
                                                        <td class="px-4 py-2">
                                                            @if ($student->rank == 1)
                                                                <span class="font-bold text-green-700 text-xl">🥇 1</span>
                                                            @elseif($student->rank == 2)
                                                                <span class="font-bold text-blue-700 text-xl">🥈 2</span>
                                                            @elseif($student->rank == 3)
                                                                <span class="font-bold text-amber-700 text-xl">🥉 3</span>
                                                            @elseif($student->rank)
                                                                <span
                                                                    class="inline-block rounded bg-gray-200 px-2 py-0.5 text-gray-600">{{ $student->rank }}</span>
                                                            @else
                                                                <span class="text-gray-300">-</span>
                                                            @endif
                                                        </td>
                                                        <td class="px-4 py-2">{{ $student->enrollment_number ?? '-' }}
                                                        </td>
                                                        <td class="px-4 py-2">{{ $student->LRN ?? '-' }}</td>
                                                        <td class="px-4 py-2">
                                                            {{ $student->last_name }},
                                                            {{ $student->first_name }}
                                                            <span class="text-gray-400">{{ $student->middle_name }}</span>
                                                        </td>
                                                        <td
                                                            class="px-4 py-2 font-bold @if ($student->jhs_average >= 90) text-green-700 @elseif($student->jhs_average >= 85) text-blue-800 @else text-gray-700 @endif">
                                                            {{ $student->jhs_average ?? 'N/A' }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    @if ($studentGroup->count() > $limit)
                                        <div class="text-center py-2">
                                            <button @click.prevent="openRows = !openRows"
                                                class="px-4 py-1 bg-gray-100 rounded hover:bg-gray-200 text-xs font-medium transition focus:ring-2 ring-blue-300">
                                                <span x-show="!openRows">Show all ({{ $studentGroup->count() }})</span>
                                                <span x-show="openRows">Show only top {{ $limit }}</span>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
