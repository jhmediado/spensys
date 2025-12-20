@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container mx-auto px-4 py-1 space-y-10">
        <!-- Greeting and Date with Calendar Modal -->
        <div x-data="calendarModal">
            <div class="mb-4 p-4 bg-white rounded shadow flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-700">
                        👋 Welcome back, {{ auth()->user()->getRoleNames()->implode(', ') }}!
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">
                        {{ now()->format('F j, Y (l)') }}
                    </p>
                </div>

                <!-- Button -->
                <button @click="showCalendar()" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                    📅 Open Calendar
                </button>
            </div>

            <!-- Reset Sample Button -->
            <form method="POST" action="{{ route('academic.resetSample') }}">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg shadow hover:bg-red-700">
                    🔄 Reset Sample
                </button>
            </form>

            <!-- Show success/error flash -->
            @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 mb-4 rounded mt-4">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-700 mb-4 rounded mt-4">
                    {{ session('error') }}
                </div>
            @endif
            <!-- Modal -->
            <div x-show="openCalendar"
                class="fixed inset-0 bg-transparent bg-opacity-50 flex items-center justify-center z-50" x-transition
                @click.self="closeCalendar()">
                <div class="bg-white rounded-xl shadow-lg p-6 w-1/2 max-w-4xl relative">
                    <!-- Close Button -->
                    <button @click="closeCalendar()"
                        class="absolute top-3 right-3 text-gray-400 hover:text-gray-700 text-xl font-bold">
                        ×
                    </button>

                    <h3 class="text-xl font-bold text-gray-800 mb-4">📅 Calendar</h3>

                    <!-- Calendar -->
                    <div id="calendar"></div>
                </div>
            </div>
        </div>


        <!-- Page Header -->
        <div>
            <h1 class="text-xl font-bold text-gray-800">Overview</h1>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Students -->
            <div class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center">
                <h3 class="text-gray-600 font-semibold">👨‍🎓 Total Students</h3>
                <p class="text-4xl font-bold text-blue-600 mt-2">{{ $totalStudents }}</p>
            </div>

            <!-- Room Count -->
            <div class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center">
                <h3 class="text-gray-600 font-semibold">🏫 Room Count</h3>
                <p class="text-4xl font-bold text-purple-600 mt-2">{{ $roomCount }}</p>
            </div>

            <!-- Total Teachers -->
            <div class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center">
                <h3 class="text-gray-600 font-semibold">👩‍🏫 Total Teachers</h3>
                <p class="text-4xl font-bold text-green-600 mt-2">{{ $totalTeachers }}</p>
            </div>

            <!-- Pending Enrollments -->
            <div class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center">
                <h3 class="text-gray-600 font-semibold">📝 Pending Enrollments</h3>
                <p class="text-4xl font-bold text-yellow-500 mt-2">{{ $pendingEnrollments }}</p>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center">
            <h3 class="text-gray-600 font-semibold">👩‍🏫 Total Teachers</h3>
            <p class="text-4xl font-bold text-green-600 mt-2">{{ $totalTeachers }}</p>
        </div>

        <div class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center">
            <h3 class="text-gray-600 font-semibold">📝 Pending Enrollments</h3>
            <p class="text-4xl font-bold text-yellow-500 mt-2">{{ $pendingEnrollments }}</p>
        </div>
    </div>

    <!-- Enrollment Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center">
            <h3 class="text-gray-600 font-semibold">✅ Approved Enrollments</h3>
            <p class="text-4xl font-bold text-green-500 mt-2">{{ $approvedEnrollments }}</p>
        </div>
        <div class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center">
            <h3 class="text-gray-600 font-semibold">❌ Rejected Enrollments</h3>
            <p class="text-4xl font-bold text-red-500 mt-2">{{ $rejectedEnrollments }}</p>
        </div>
    </div>

    <!-- Modern Enrollment Overview Doughnut Chart (Retain your previous chart if you wish) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Enrollment Overview Chart -->
        <div class="bg-white shadow-md rounded-xl p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">📊 Enrollment Overview</h3>
            <div style="max-width:260px; margin:auto;">
                <canvas id="enrollmentChart" height="170"></canvas>
            </div>
        </div>
        <!-- Sex Distribution Pie Chart -->
        <div class="bg-white shadow-md rounded-xl p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">🧑‍🤝‍🧑 Sex Distribution</h3>
            <div style="max-width:260px; margin:auto;">
                <canvas id="sexChart" height="170"></canvas>
            </div>
        </div>
    </div>
    </div>

    <!-- JS Libraries -->
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <!-- FullCalendar JS & CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

    <script>
        // Enrollment Overview
        const enrollmentData = {
            pending: {{ $pendingEnrollments }},
            approved: {{ $approvedEnrollments }},
            rejected: {{ $rejectedEnrollments }}
                                        };

        document.addEventListener('DOMContentLoaded', function () {
            new Chart(document.getElementById('enrollmentChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'Approved', 'Rejected'],
                    datasets: [{
                        data: [
                            enrollmentData.pending,
                            enrollmentData.approved,
                            enrollmentData.rejected
                        ],
                        backgroundColor: [
                            'rgba(253, 224, 71, 0.92)', // yellow-400
                            'rgba(34, 197, 94, 0.90)', // green-500
                            'rgba(239, 68, 68, 0.90)' // red-500
                        ],
                        borderRadius: 16,
                        borderWidth: 4,
                        borderColor: 'rgba(255,255,255,1)',
                        hoverOffset: 10
                    }]
                },
                options: {
                    cutout: '70%',
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                font: {
                                    size: 15,
                                    weight: '600'
                                }
                            }
                        }
                    }
                }
            });

            // Sex Distribution Pie Chart, no gray!
            const rawCounts = @json($sexCounts);
            const allSexLabels = {
                m: 'Male',
                male: 'Male',
                f: 'Female',
                female: 'Female',
                o: 'Other',
                other: 'Other'
            };

            // Sum counts for Male, Female, Other only
            let sexAgg = {
                Male: 0,
                Female: 0,
                Other: 0
            };
            Object.entries(rawCounts).forEach(([k, v]) => {
                let label = allSexLabels[String(k).trim().toLowerCase()];
                if (label) {
                    sexAgg[label] += v;
                }
            });

            // Only include categories where count > 0
            const displaySexes = ['Male', 'Female', 'Other'];
            const sexLabels = displaySexes.filter(label => sexAgg[label] > 0);
            const sexData = sexLabels.map(label => sexAgg[label]);
            const sexColorsMap = {
                Male: 'rgba(59,130,246,0.90)', // blue
                Female: 'rgba(236,72,153,0.90)', // pink
                Other: 'rgba(251,191,36,0.90)' // yellow
            };
            const sexColors = sexLabels.map(label => sexColorsMap[label]);

            new Chart(document.getElementById('sexChart').getContext('2d'), {
                type: 'pie',
                data: {
                    labels: sexLabels,
                    datasets: [{
                        data: sexData,
                        backgroundColor: sexColors,
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                font: {
                                    size: 15,
                                    weight: '500'
                                }
                            }
                        }
                    }
                }
            });
        });

        document.addEventListener('alpine:init', () => {
            Alpine.data('calendarModal', () => ({
                openCalendar: false,
                calendar: null,

                init() {
                    let calendarEl = document.getElementById('calendar');
                    this.calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'dayGridMonth',
                        height: 500, // adjust calendar height here
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth,timeGridWeek,timeGridDay'
                        },
                        // Example events (optional)
                        // events: [
                        //     { title: 'Enrollment Opens', start: '2025-08-25', color: '#3b82f6' },
                        //     { title: 'Faculty Meeting', start: '2025-08-28T10:00:00', color: '#ef4444' }
                        // ]
                    });
                },

                showCalendar() {
                    this.openCalendar = true;
                    this.$nextTick(() => {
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