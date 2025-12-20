@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
<div class="w-full space-y-2">

<!-- Dashboard Header -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-3 sm:p-4" x-data="calendarModal">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0">
    <div class="flex items-center gap-2 sm:gap-3">
      <div class="bg-white/20 p-1.5 sm:p-2 rounded-lg">
        <i class="bi bi-person-badge text-white text-sm sm:text-base"></i>
      </div>
      <div>
        <h1 class="text-sm sm:text-base lg:text-lg font-bold text-white">Welcome back, {{ $teacher->first_name }}!</h1>
        <p class="text-blue-100 text-xs">{{ now()->format('F j, l') }}</p>
      </div>
    </div>
    <button 
        @click="showCalendar()"
        class="bg-white/20 hover:bg-white/30 text-white px-3 py-2 rounded text-xs font-medium flex items-center gap-2 self-start sm:self-auto">
        <i class="bi bi-calendar3 text-white"></i>
        <span class="text-white">Calendar</span>
    </button>
  </div>

  <!-- Modal -->
  <div 
      x-show="openCalendar" 
      class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4"
      x-transition
      @click.self="closeCalendar()">
      <div class="bg-white rounded-lg shadow-lg p-4 sm:p-6 w-full max-w-4xl relative max-h-[90vh] overflow-y-auto">
          <button 
              @click="closeCalendar()"
              class="absolute top-2 sm:top-3 right-2 sm:right-3 w-6 sm:w-8 h-6 sm:h-8 bg-gray-100 hover:bg-gray-200 rounded-full flex items-center justify-center">
              <i class="bi bi-x text-gray-600 text-sm sm:text-base"></i>
          </button>
          <div class="flex items-center gap-2 mb-3 sm:mb-4">
              <div class="bg-blue-100 p-1 rounded">
                  <i class="bi bi-calendar3 text-blue-600 text-xs"></i>
              </div>
              <h3 class="text-base sm:text-lg font-semibold text-gray-900">Academic Calendar</h3>
          </div>
          <div id="calendar"></div>
      </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <h2 class="font-semibold text-gray-900 mb-2 text-sm sm:text-base">Quick Actions</h2>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3">
    <a href="{{ route('teacher.schedule') }}" class="bg-blue-600 text-white px-3 py-2.5 rounded-lg text-xs sm:text-sm font-medium hover:bg-blue-700 flex items-center gap-2 justify-center transition-colors">
      <i class="bi bi-journal-bookmark text-white"></i> <span class="text-white">Classes</span>
    </a>
    <a href="{{ route('teacher.advisory-list') }}" class="bg-green-600 text-white px-3 py-2.5 rounded-lg text-xs sm:text-sm font-medium hover:bg-green-700 flex items-center gap-2 justify-center transition-colors">
      <i class="bi bi-people text-white"></i> <span class="text-white">Students</span>
    </a>
    <a href="{{ route('teacher.gradeinput.sections') }}" class="bg-purple-600 text-white px-3 py-2.5 rounded-lg text-xs sm:text-sm font-medium hover:bg-purple-700 flex items-center gap-2 justify-center transition-colors">
      <i class="bi bi-clipboard-data text-white"></i> <span class="text-white">Grades</span>
    </a>
    <a href="{{ route('teacher.consolidated-grades') }}" class="bg-orange-100 text-orange-600 border border-orange-300 px-3 py-2.5 rounded-lg text-xs sm:text-sm font-medium hover:bg-orange-200 flex items-center gap-2 justify-center transition-colors">
      <i class="bi bi-bar-chart text-orange-600"></i> <span class="text-orange-600">Reports</span>
    </a>
  </div>
</div>

<!-- Key Metrics -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <div class="flex items-center justify-between mb-2">
    <h2 class="font-semibold text-gray-900 text-sm sm:text-base">Teaching Overview</h2>
    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">AY {{ now()->year }}-{{ now()->year + 1 }}</span>
  </div>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3">
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-2 sm:p-3 border border-blue-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-blue-600">My Classes</p>
          <p class="text-lg sm:text-xl font-bold text-blue-900">{{ $totalClasses }}</p>
        </div>
        <div class="bg-blue-500 p-1 sm:p-1.5 rounded">
          <i class="bi bi-journal-bookmark text-white text-xs sm:text-sm"></i>
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-3 border border-green-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-green-600">Students</p>
          <p class="text-xl font-bold text-green-900">{{ $totalStudents }}</p>
        </div>
        <div class="bg-green-500 p-1.5 rounded">
          <i class="bi bi-people text-white text-sm"></i>
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-3 border border-purple-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-purple-600">Assignments</p>
          <p class="text-xl font-bold text-purple-900">0</p>
        </div>
        <div class="bg-purple-500 p-1.5 rounded">
          <i class="bi bi-clipboard-check text-white text-sm"></i>
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-3 border border-orange-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-orange-600">Performance</p>
          <p class="text-xl font-bold text-orange-900">95%</p>
        </div>
        <div class="bg-orange-500 p-1.5 rounded">
          <i class="bi bi-graph-up text-white text-sm"></i>
        </div>
      </div>
    </div>
  </div>
</div>



@if($totalClasses > 0 && $totalStudents > 0)
<!-- Data Analytics -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <div class="flex items-center justify-between mb-2">
    <div class="flex items-center gap-2">
      <div class="bg-indigo-100 p-1 rounded">
        <i class="bi bi-bar-chart text-indigo-600 text-xs"></i>
      </div>
      <h3 class="text-xs sm:text-sm font-semibold text-gray-900">Student Analytics</h3>
    </div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
    <div class="bg-gray-50 rounded-lg p-3">
      <h4 class="text-xs font-semibold text-gray-700 mb-2">Pass/Fail Statistics</h4>
      <div class="space-y-2">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-1">
            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
            <span class="text-xs text-gray-600">Passed</span>
          </div>
          <span class="text-xs font-bold text-green-600">{{ floor($totalStudents * 0.85) }}</span>
        </div>
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-1">
            <div class="w-2 h-2 bg-red-500 rounded-full"></div>
            <span class="text-xs text-gray-600">Failed</span>
          </div>
          <span class="text-xs font-bold text-red-600">{{ $totalStudents - floor($totalStudents * 0.85) }}</span>
        </div>
        <div class="pt-1 border-t border-gray-200">
          <div class="flex items-center justify-between">
            <span class="text-xs text-gray-600">Pass Rate</span>
            <span class="text-xs font-bold text-blue-600">85%</span>
          </div>
        </div>
      </div>
    </div>
    
    <div class="bg-gray-50 rounded-lg p-3">
      <h4 class="text-xs font-semibold text-gray-700 mb-2">Performance Overview</h4>
      <div class="space-y-2">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-1">
            <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
            <span class="text-xs text-gray-600">Excellent</span>
          </div>
          <span class="text-xs font-bold text-yellow-600">{{ floor($totalStudents * 0.15) }}</span>
        </div>
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-1">
            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
            <span class="text-xs text-gray-600">Good</span>
          </div>
          <span class="text-xs font-bold text-blue-600">{{ floor($totalStudents * 0.45) }}</span>
        </div>
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-1">
            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
            <span class="text-xs text-gray-600">Average</span>
          </div>
          <span class="text-xs font-bold text-green-600">{{ $totalStudents - floor($totalStudents * 0.15) - floor($totalStudents * 0.45) }}</span>
        </div>
      </div>
    </div>
  </div>
</div>
@endif

</div>

<!-- FullCalendar JS & CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('calendarModal', () => ({
        openCalendar: false,
        calendar: null,

        showCalendar() {
            this.openCalendar = true;
            this.$nextTick(() => {
                if (!this.calendar) {
                    let calendarEl = document.getElementById('calendar');
                    this.calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'dayGridMonth',
                        height: 400,
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth,timeGridWeek'
                        }
                    });
                }
                this.calendar.render();
                this.calendar.updateSize();
            });
        },

        closeCalendar() {
            this.openCalendar = false;
        }
    }))
});
</script>
@endsection