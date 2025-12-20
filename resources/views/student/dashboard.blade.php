@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="container mx-auto px-4 sm:px-6 py-4 sm:py-8">

@if(!$student)
<div class="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
  <h2 class="text-xl font-bold text-red-800 mb-2">Access Denied</h2>
  <p class="text-red-600 mb-4">You don't have a student profile. Please contact the administrator.</p>
  <a href="{{ route('login') }}" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">Go Back</a>
</div>
@else

<!-- Header -->
<div class="mb-4 sm:mb-6">
  <h1 class="text-lg sm:text-xl lg:text-2xl xl:text-3xl font-bold text-gray-900 mb-2">Student Dashboard</h1>
  <p class="text-gray-600 text-sm sm:text-base">Welcome back, {{ $student->first_name ?? auth()->user()->email }}!</p>
</div>

<div class="space-y-4">

<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
  <h2 class="text-base sm:text-lg font-bold text-gray-800 mb-3 sm:mb-4">Quick Actions</h2>
  <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3">
    @if($student->is_passed ?? false)
      <a href="{{ route('student.my-subjects') }}" class="inline-flex items-center justify-center px-3 sm:px-4 py-2 sm:py-3 bg-blue-600 text-white text-xs sm:text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
        <i class="bi bi-book mr-1 sm:mr-2"></i><span class="hidden sm:inline">My Subjects</span><span class="sm:hidden">Subjects</span>
      </a>
      <a href="{{ route('student.schedule.show') }}" class="inline-flex items-center justify-center px-3 sm:px-4 py-2 sm:py-3 bg-green-600 text-white text-xs sm:text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
        <i class="bi bi-calendar mr-1 sm:mr-2"></i><span>Schedule</span>
      </a>
    @else
      <a href="/student/profiling" class="inline-flex items-center justify-center px-3 sm:px-4 py-2 sm:py-3 bg-orange-600 text-white text-xs sm:text-sm font-medium rounded-lg hover:bg-orange-700 transition-colors">
        <i class="bi bi-person-fill mr-1 sm:mr-2"></i><span class="hidden sm:inline">Complete Profile</span><span class="sm:hidden">Profile</span>
      </a>
    @endif
    <a href="/student/settings" class="inline-flex items-center justify-center px-3 sm:px-4 py-2 sm:py-3 bg-gray-600 text-white text-xs sm:text-sm font-medium rounded-lg hover:bg-gray-700 transition-colors">
      <i class="bi bi-gear mr-1 sm:mr-2"></i><span>Settings</span>
    </a>
  </div>
</div>
  <!-- Modal - Only show if enrolled -->
  @if($student->is_passed ?? false)
    <div 
        x-show="openCalendar" 
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
        x-transition
        @click.self="closeCalendar()">
        <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 w-full max-w-4xl relative max-h-[90vh] overflow-y-auto">
            <!-- Close Button -->
            <button 
                @click="closeCalendar()"
                class="absolute top-2 sm:top-3 right-2 sm:right-3 w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-full flex items-center justify-center text-gray-600 hover:text-gray-700">
                <i class="bi bi-x text-lg"></i>
            </button>

            <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 pr-10">📅 Calendar</h3>

            <!-- Calendar -->
            <div id="calendar"></div>
        </div>
    </div>
  @endif
</div>

</div>

@php
    $isEnrolled = $student && $student->is_passed == 1;
    $isRejected = $student && $student->is_passed === 0;
@endphp

@if($isRejected)
<!-- Rejection Status -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
  <h3 class="text-base sm:text-lg font-bold text-gray-800 mb-3 sm:mb-4">Enrollment Status</h3>
  <div class="bg-red-50 rounded-lg p-3 sm:p-4 border border-red-200">
    <div class="flex items-center gap-2 sm:gap-3 mb-2">
      <div class="bg-red-500 p-1.5 sm:p-2 rounded-full flex items-center justify-center">
        <i class="bi bi-x-circle-fill text-white text-sm"></i>
      </div>
      <div>
        <h4 class="text-sm sm:text-base font-semibold text-red-900">Enrollment Rejected</h4>
      </div>
    </div>
    <p class="text-xs sm:text-sm text-red-800 mb-3">Your enrollment request has been rejected by the administration. Please contact the school office for more information or to reapply.</p>
    <div class="flex gap-2">
      <a href="mailto:{{ config('mail.from.address') }}" class="text-xs sm:text-sm bg-red-600 text-white px-3 py-1.5 rounded hover:bg-red-700 transition">
        <i class="bi bi-envelope mr-1"></i>Contact Admin
      </a>
    </div>
  </div>
</div>
@elseif(!$isEnrolled)
<!-- Enrollment Status -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
  <h3 class="text-base sm:text-lg font-bold text-gray-800 mb-3 sm:mb-4">Enrollment Status</h3>
  <div class="bg-orange-50 rounded-lg p-3 sm:p-4 border border-orange-200">
    <div class="flex items-center gap-2 sm:gap-3 mb-2">
      <div class="bg-orange-500 p-1.5 sm:p-2 rounded-full flex items-center justify-center">
        <i class="bi bi-exclamation-triangle-fill text-white text-sm"></i>
      </div>
      <div>
        <h4 class="text-sm sm:text-base font-semibold text-orange-900">Pending Review</h4>
      </div>
    </div>
    <p class="text-xs sm:text-sm text-orange-800">Your enrollment is being reviewed by the administration. Please complete your profile while waiting for approval.</p>
  </div>
</div>
@endif

<!-- Academic Overview -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-6">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-3 sm:mb-4 gap-2">
    <h2 class="text-base sm:text-lg font-bold text-gray-800">Academic Overview</h2>
    <span class="text-xs sm:text-sm text-gray-500 bg-gray-100 px-2 sm:px-3 py-1 rounded self-start sm:self-auto">AY {{ now()->year }}-{{ now()->year + 1 }}</span>
  </div>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
    @if($isEnrolled)
      <a href="{{ route('student.my-subjects') }}" class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-3 sm:p-4 border border-blue-200 hover:shadow-md transition">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <div class="flex-1">
            <p class="text-xs sm:text-sm font-medium text-blue-600">My Subjects</p>
            <p class="text-sm sm:text-base lg:text-lg font-bold text-blue-900">View</p>
          </div>
          <div class="bg-blue-500 p-1.5 sm:p-2 rounded self-start sm:self-auto">
            <i class="bi bi-book text-white text-sm"></i>
          </div>
        </div>
      </a>
      <a href="{{ route('student.schedule.show') }}" class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-3 sm:p-4 border border-green-200 hover:shadow-md transition">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <div class="flex-1">
            <p class="text-xs sm:text-sm font-medium text-green-600">Schedule</p>
            <p class="text-sm sm:text-base lg:text-lg font-bold text-green-900">View</p>
          </div>
          <div class="bg-green-500 p-1.5 sm:p-2 rounded self-start sm:self-auto">
            <i class="bi bi-calendar text-white text-sm"></i>
          </div>
        </div>
      </a>
      <a href="{{ route('student.my-subjects') }}" class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-3 sm:p-4 border border-purple-200 hover:shadow-md transition">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <div class="flex-1">
            <p class="text-xs sm:text-sm font-medium text-purple-600">Grades</p>
            <p class="text-sm sm:text-base lg:text-lg font-bold text-purple-900">View</p>
          </div>
          <div class="bg-purple-500 p-1.5 sm:p-2 rounded self-start sm:self-auto">
            <i class="bi bi-trophy text-white text-sm"></i>
          </div>
        </div>
      </a>
    @else
      <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-3 border border-gray-200 opacity-50">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-medium text-gray-400">My Subjects</p>
            <p class="text-base sm:text-xl font-bold text-gray-400">N/A</p>
          </div>
          <div class="bg-gray-400 p-1.5 rounded">
            <i class="bi bi-book text-white text-sm"></i>
          </div>
        </div>
      </div>
      <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-3 border border-gray-200 opacity-50">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-medium text-gray-400">Schedule</p>
            <p class="text-xl font-bold text-gray-400">N/A</p>
          </div>
          <div class="bg-gray-400 p-1.5 rounded">
            <i class="bi bi-calendar text-white text-sm"></i>
          </div>
        </div>
      </div>
      <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-3 border border-gray-200 opacity-50">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-medium text-gray-400">Grades</p>
            <p class="text-xl font-bold text-gray-400">N/A</p>
          </div>
          <div class="bg-gray-400 p-1.5 rounded">
            <i class="bi bi-trophy text-white text-sm"></i>
          </div>
        </div>
      </div>
    @endif
    <a href="/profile" class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-lg p-3 sm:p-4 border border-indigo-200 hover:shadow-md transition">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div class="flex-1">
          <p class="text-xs sm:text-sm font-medium text-indigo-600">Profile</p>
          <p class="text-sm sm:text-base lg:text-lg font-bold text-indigo-900">Manage</p>
        </div>
        <div class="bg-indigo-500 p-1.5 sm:p-2 rounded self-start sm:self-auto">
          <i class="bi bi-person text-white text-sm"></i>
        </div>
      </div>
    </a>
  </div>
</div>

<div x-data="calendarModal">

    <!-- FullCalendar JS & CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('calendarModal', () => ({
                openCalendar: false,
                calendar: null,

                showCalendar() {
                    @if($student->is_passed ?? false)
                        this.openCalendar = true;
                        this.$nextTick(() => {
                            if (!this.calendar) {
                                let calendarEl = document.getElementById('calendar');
                                this.calendar = new FullCalendar.Calendar(calendarEl, {
                                    initialView: 'dayGridMonth',
                                    height: 500,
                                    headerToolbar: {
                                        left: 'prev,next today',
                                        center: 'title',
                                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                                    }
                                });
                            }
                            this.calendar.render();
                            this.calendar.updateSize();
                        });
                    @endif
                },

                closeCalendar() {
                    this.openCalendar = false;
                }
            }))
        });
    </script>

@endif

@include('components.ai-chat')
@endsection
