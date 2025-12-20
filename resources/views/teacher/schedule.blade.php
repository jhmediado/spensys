@extends('layouts.app')

@section('content')
<div class="w-full space-y-2">

<!-- Dashboard Header -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-3">
  <div class="flex items-center justify-between">
    <div class="flex items-center gap-2">
      <div class="bg-white/20 p-2 rounded-lg">
        <i class="bi bi-calendar-week text-white"></i>
      </div>
      <div>
        <h1 class="text-lg font-bold text-white">My Weekly Schedule</h1>
        <p class="text-blue-100 text-xs">Manage your teaching schedule efficiently</p>
      </div>
    </div>
    <div class="text-right text-white">
      <p class="text-xs opacity-90">{{ now()->format('M j, Y') }}</p>
      <p class="text-xs opacity-75">{{ now()->format('g:i A') }}</p>
    </div>
  </div>
</div>

<!-- Controls Section -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <div class="flex items-center justify-between">
    <form class="flex gap-3 items-center flex-wrap" method="get">
        @if ($availableYears->count())
            <select name="academic_year_id" class="border border-blue-200 rounded px-2 py-1 text-sm bg-white shadow"
                onchange="this.form.submit()">
                @foreach ($availableYears->unique('academic_year_id') as $year)
                    <option value="{{ $year->academic_year_id }}" @if ((string) $selectedYear === (string) $year->academic_year_id) selected @endif>
                        AY {{ $academicYearRecords[$year->academic_year_id]->year_label ?? $year->academic_year_id }}
                    </option>
                @endforeach
            </select>
            <select name="semester" class="border border-blue-200 rounded px-2 py-1 text-sm bg-white shadow"
                onchange="this.form.submit()">
                @foreach ($availableYears->where('academic_year_id', $selectedYear)->unique('semester') as $year)
                    <option value="{{ $year->semester }}" @if ((string) $selectedSem === (string) $year->semester) selected @endif>
                        Sem {{ $year->semester }}
                    </option>
                @endforeach
            </select>
            <noscript>
                <button type="submit" class="bg-blue-600 text-white px-4 py-1.5 rounded shadow hover:bg-blue-700 transition">Go</button>
            </noscript>
        @endif
    </form>
    
    <a href="{{ route('teacher.schedule.exportPdf', [
        'academic_year_id' => $selectedYear,
        'semester' => $selectedSem
    ]) }}" class="bg-green-600 text-white px-3 py-1.5 rounded text-xs font-medium hover:bg-green-700 flex items-center gap-1">
        <i class="bi bi-download text-white"></i> <span class="text-white">Export PDF</span>
    </a>
  </div>
</div>

<!-- Subjects Summary -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <h2 class="font-semibold text-gray-900 mb-2">Subject Overview</h2>
  <div class="flex flex-wrap gap-2">
    @if ($subjectsPlotted->count())
        @foreach ($subjectsPlotted as $subject)
            <span class="bg-blue-100 text-blue-900 px-3 py-1 rounded-full border border-blue-300 text-xs font-semibold shadow-sm uppercase tracking-wide">
                {{ $subject }}
            </span>
        @endforeach
    @else
        <span class="bg-gray-100 text-gray-400 px-3 py-1 rounded-full border border-gray-200 text-xs font-semibold">
            No subjects scheduled
        </span>
    @endif
  </div>
</div>

<!-- Schedule Table -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-x-auto">
<table class="min-w-full table-fixed text-xs sm:text-sm">
    <thead class="bg-blue-200 sticky top-0 z-10">
        <tr>
            <th class="w-28 px-2 py-2 text-left font-bold text-blue-900 rounded-tl-lg">Time</th>
            @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                <th class="px-2 py-2 text-center font-bold text-blue-900 uppercase tracking-wide">{{ $day }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @php
            $timeSlots = [
                ['start' => '06:45:00', 'end' => '07:45:00'],
                ['start' => '07:45:00', 'end' => '08:45:00'],
                ['start' => '08:45:00', 'end' => '09:45:00'],
                ['start' => '09:45:00', 'end' => '10:00:00'], // Break
                ['start' => '10:00:00', 'end' => '11:00:00'],
                ['start' => '11:00:00', 'end' => '12:00:00'],
                ['start' => '12:00:00', 'end' => '1:00:00'],
            ];
            $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        @endphp

        @foreach ($timeSlots as $slot)
            @php $isBreak = $slot['start'] === '09:45:00' && $slot['end'] === '10:00:00'; @endphp
            <tr class="{{ $loop->iteration % 2 == 0 ? 'bg-blue-50/50' : 'bg-white' }}">
                <td class="px-2 py-2 font-mono text-blue-800 whitespace-nowrap">
                    {{ date('g:i A', strtotime($slot['start'])) }} - {{ date('g:i A', strtotime($slot['end'])) }}
                </td>

                @foreach ($weekdays as $day)
                    @php
                        $entry = collect($scheduleByDay[$day] ?? [])->first(function ($item) use ($slot) {
                            return $item['start_time'] === $slot['start'] && $item['end_time'] === $slot['end'];
                        });
                    @endphp
                    <td class="px-1 py-1 text-center align-middle">
                        @if ($isBreak)
                            <div class="bg-yellow-100 text-yellow-800 text-xs rounded py-1">Break</div>
                        @elseif ($entry)
                            <div class="bg-blue-200 text-blue-900 rounded text-xs py-1 px-2">
                                <div class="font-semibold truncate">{{ $entry['subject'] }}</div>
                                <div class="text-[10px]">
                                    {{ $entry['subject_type'] }} @if(!empty($entry['section'])) - {{ $entry['section'] }}@endif
                                </div>
                            </div>
                        @else
                            <div class="h-6">&nbsp;</div>
                        @endif
                    </td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
</div>

<div class="text-xs text-gray-500 italic mt-3 text-center">
    <span class="font-semibold text-yellow-700">Break</span> marks the scheduled break time.
</div>

</div>
@endsection
