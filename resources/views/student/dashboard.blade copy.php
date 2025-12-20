@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
    <div class="container mx-auto px-4 py-1 space-y-10">
        <!-- Dashboard Header -->
        <div x-data="calendarModal">
            <div class="mb-4 p-4 bg-white rounded shadow flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-700">
                        👋 Welcome back, {{ $student->first_name }}!
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">
                        {{ now()->format('F j, l') }}
                    </p>
                </div>
                <!-- Button -->
                <button 
                    @click="showCalendar()"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                    📅 Open Calendar
                </button>
            </div>
             <!-- Modal -->
            <div 
                x-show="openCalendar" 
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
                x-transition
                @click.self="closeCalendar()">
                <div class="bg-white rounded-xl shadow-lg p-6 w-1/2 max-w-4xl relative">
                    <!-- Close Button -->
                    <button 
                        @click="closeCalendar()"
                        class="absolute top-3 right-3 text-gray-400 hover:text-gray-700 text-xl font-bold">
                        ×
                    </button>

                    <h3 class="text-xl font-bold text-gray-800 mb-4">📅 Calendar</h3>

                    <!-- Calendar -->
                    <div id="calendar"></div>
                </div>
            </div>
        </div>

        <!-- Dashboard Quick Access Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Subjects -->
            <a href="{{ route('student.my-subjects') }}" 
               class="p-5 bg-white rounded-2xl shadow hover:shadow-lg transition flex flex-col items-center text-center border">
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 mb-3">
                    📚
                </div>
                <h3 class="font-semibold text-gray-800">My Subjects</h3>
                <p class="text-sm text-gray-500">View enrolled subjects</p>
            </a>

            <!-- Schedule -->
            <a href="#" 
               class="p-5 bg-white rounded-2xl shadow hover:shadow-lg transition flex flex-col items-center text-center border">
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-green-100 text-green-600 mb-3">
                    🗓
                </div>
                <h3 class="font-semibold text-gray-800">My Schedule</h3>
                <p class="text-sm text-gray-500">Check your timetable</p>
            </a>

            <!-- Grades -->
            <a href="{{ route('student.my-subjects') }}" 
               class="p-5 bg-white rounded-2xl shadow hover:shadow-lg transition flex flex-col items-center text-center border">
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-yellow-100 text-yellow-600 mb-3">
                    🎓
                </div>
                <h3 class="font-semibold text-gray-800">My Grades</h3>
                <p class="text-sm text-gray-500">Track your academic progress</p>
            </a>

            <!-- Profile -->
            <a href="{{ route('student.profiling.edit') }}" 
               class="p-5 bg-white rounded-2xl shadow hover:shadow-lg transition flex flex-col items-center text-center border">
                <div class="w-12 h-12 flex items-center justify-center rounded-full bg-purple-100 text-purple-600 mb-3">
                    👤
                </div>
                <h3 class="font-semibold text-gray-800">My Profile</h3>
                <p class="text-sm text-gray-500">Manage your account</p>
            </a>
        </div>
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
                },

                closeCalendar() {
                    this.openCalendar = false;
                }
            }))
        });
    </script>
@endsection
