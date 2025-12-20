@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container mx-auto px-4 py-1 space-y-10">
            <!-- Show success/error flash -->
             <!-- @if(session('success'))
                <div class="p-4 bg-green-100 text-green-700 mb-4 rounded mt-4 border-l-4 border-green-600">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-100 text-red-700 mb-4 rounded mt-4 border-l-4 border-red-600">
                    {{ session('error') }}
                </div>
            @endif
            Modal 
            <div x-show="openCalendar"
                class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50" 
                x-transition
                @click.self="closeCalendar()">
                <div class="bg-white rounded-xl shadow-lg p-6 w-1/2 max-w-4xl relative">
                     Close Button 
                    <button @click="closeCalendar()"
                        class="absolute top-3 right-3 text-gray-400 hover:text-gray-700 text-xl font-bold">
                        ×
                    </button>

                    <h3 class="text-xl font-bold text-[#2E6B3A] mb-4">📅 School Calendar</h3>

                    Calendar 
                    <div id="calendar"></div>
                </div>
            </div>
        </div>-->


        <!-- Page Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="bi bi-speedometer2 text-blue-600 text-xl"></i>
                </div>
                <div>
                    <h1 class="font-display text-3xl font-bold text-gray-900">
                        Dashboard <span class="gradient-text">Overview</span>
                    </h1>
                    <p class="text-gray-600">Monitor your school's enrollment and performance metrics</p>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Students -->
            <div class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center border-t-4 border-[#003f66]">
                <h3 class="text-gray-700 font-semibold">👨‍🎓 TOTAL STUDENTS</h3>
                <p class="text-4xl font-bold text-[#000000] mt-2">{{ $totalStudents }}</p>
            </div>

            <!-- Room Count -->
            <div class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center border-t-4 border-[#ffd358]">
                <h3 class="text-gray-700 font-semibold">🏫 ROOM COUNT</h3>
                <p class="text-4xl font-bold text-[#000000] mt-2">{{ $roomCount }}</p>
            </div>

            <!-- Total Teachers -->
            <div class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center border-t-4 border-[#003f66]">
                <h3 class="text-gray-700 font-semibold">👩‍🏫 TOTAL TEACHERS</h3>
                <p class="text-4xl font-bold text-[#000000] mt-2">{{ $totalTeachers }}</p>
            </div>

            <!-- Pending Enrollments -->
            <div class="bg-white shadow-md rounded-xl p-6 flex flex-col items-center border-t-4 border-[#ffd358]">
                <h3 class="text-gray-700 font-semibold">📝 PENDING ENROLLMENTS</h3>
                <p class="text-4xl font-bold text-[#000000] mt-2">{{ $pendingEnrollments }}</p>
            </div>
        </div>

        <!-- Enrollment Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-10 mb-8">
            <div class="bg-white shadow-md rounded-xl p-6 border-t-4 border-[#003f66] flex flex-col items-center justify-center text-center">
                <h3 class="text-[#2E6B3A] font-semibold text-lg mb-2">✅ Approved Enrollments</h3>
                <p class="text-4xl font-bold text-[#000000]">{{ $approvedEnrollments }}</p>
            </div>

            <div class="bg-white shadow-md rounded-xl p-6 border-t-4 border-[#ffd358] flex flex-col items-center justify-center text-center">
                <h3 class="text-[#2E6B3A] font-semibold text-lg mb-2">❌ Rejected Enrollments</h3>
                <p class="text-4xl font-bold text-black-600">{{ $rejectedEnrollments }}</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mt-6 mb-10">
            <!-- 📊 Enrollment Overview -->
            <div class="bg-white shadow-md rounded-xl p-8 border-t-4 border-[#003f66]">
                <h3 class="text-xl font-bold text-[#2E6B3A] mb-6 text-center">📊 Enrollment Overview</h3>
                <div class="max-w-sm mx-auto">
                    <canvas id="enrollmentChart" height="220"></canvas>
                </div>
            </div>

            <!-- 🧑‍🤝‍🧑 Sex Distribution -->
            <div class="bg-white shadow-md rounded-xl p-8 border-t-4 border-[#ffd358]">
                <h3 class="text-xl font-bold text-[#2E6B3A] mb-6 text-center">🧑‍🤝‍🧑 Sex Distribution</h3>
                <div class="max-w-sm mx-auto">
                    <canvas id="sexChart" height="220"></canvas>
                </div>
            </div>
        </div>

        <!-- 🧩 Cluster Analytics and List -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mt-10 mb-10">

            <!-- 🥧 Cluster Analytics Pie Chart -->
            <div class="bg-white shadow-md rounded-xl p-8 border-t-4 border-[#003f66] flex flex-col items-center justify-center">
                <h3 class="text-xl font-bold text-[#2E6B3A] mb-6 text-center">🧩 Cluster Analytics</h3>
                <div class="max-w-sm">
                    <canvas id="clusterChart" height="240"></canvas>
                </div>
            </div>


            <!-- 📋 Cluster List -->
            <div class="bg-white shadow-md rounded-xl p-8 border-t-4 border-[#ffd358]">
                <h3 class="text-xl font-bold text-[#2E6B3A] mb-6 text-center">📋 Cluster List</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 bg-[#F5F0E5] text-[#2E6B3A]">
                                <th class="py-3 px-4 font-semibold">Cluster Name</th>
                                <th class="py-3 px-4 font-semibold text-center">Student Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clusterCounts as $cluster => $count)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-2 px-4">{{ $cluster }}</td>
                                    <td class="py-2 px-4 text-center font-semibold text-[#2E6B3A]">{{ $count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="py-4 text-center text-gray-500 italic">No cluster data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>        </div>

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
                            'rgba(210, 169, 64, 0.9)',   // Gold
                            'rgba(46, 107, 58, 0.9)',    // Green
                            'rgba(239, 68, 68, 0.9)'     // Red
                        ],
                         borderColor: '#fff',
                        borderWidth: 3,
                        borderRadius: 16
                    }]
                },
               options: {
                    cutout: '70%',
                    plugins: { legend: { position: 'bottom' } }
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

        // 🧩 Cluster Analytics (Pure Pie + Hover Tooltips)
        const clusterData = @json($clusterCounts);

        if (Object.keys(clusterData).length > 0) {
            const labels = Object.keys(clusterData);
            const data = Object.values(clusterData);

            const colors = [
                'rgba(46,107,58,0.9)',
                'rgba(210,169,64,0.9)',
                'rgba(59,130,246,0.9)',
                'rgba(239,68,68,0.9)',
                'rgba(236,72,153,0.9)',
                'rgba(251,191,36,0.9)',
                'rgba(16,185,129,0.9)',
                'rgba(99,102,241,0.9)',
                'rgba(244,114,182,0.9)',
                'rgba(147,51,234,0.9)'
            ].slice(0, labels.length);

            new Chart(document.getElementById('clusterChart').getContext('2d'), {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: colors,
                        borderColor: '#fff',
                        borderWidth: 2,
                        hoverOffset: 12 // 🌀 slightly enlarge slice on hover
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false }, // 🚫 hide legend
                        tooltip: {
                            enabled: true, // ✅ enable tooltips
                            backgroundColor: 'rgba(46,107,58,0.9)',
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            padding: 10,
                            cornerRadius: 8,
                            displayColors: false,
                            callbacks: {
                                label: (ctx) => {
                                    const clusterName = ctx.label;
                                    const count = ctx.parsed;
                                    return `${clusterName}: ${count} students`;
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
@endsection