@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container mx-auto px-4 py-8 space-y-8 bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen">
        
        <!-- Page Header -->
        <div class="mb-8">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center shadow-lg">
                    <i class="bi bi-speedometer2 text-blue-600 text-2xl"></i>
                </div>
                <div>
                    <h1 class="font-display text-4xl font-bold text-gray-900">
                        Dashboard <span class="gradient-text">Overview</span>
                    </h1>
                    <p class="text-gray-600 text-lg">Monitor your school's enrollment and performance metrics</p>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Students -->
            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 p-6 hover:shadow-2xl transition-all duration-300 card-hover">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-people-fill text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 mb-1">TOTAL STUDENTS</h3>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalStudents }}</p>
                    </div>
                </div>
            </div>

            <!-- Room Count -->
            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 p-6 hover:shadow-2xl transition-all duration-300 card-hover">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-building text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 mb-1">ROOM COUNT</h3>
                        <p class="text-3xl font-bold text-gray-900">{{ $roomCount }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Teachers -->
            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 p-6 hover:shadow-2xl transition-all duration-300 card-hover">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-person-workspace text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 mb-1">TOTAL TEACHERS</h3>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalTeachers }}</p>
                    </div>
                </div>
            </div>

            <!-- Pending Enrollments -->
            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 p-6 hover:shadow-2xl transition-all duration-300 card-hover">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-clock-history text-orange-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-700 mb-1">PENDING ENROLLMENTS</h3>
                        <p class="text-3xl font-bold text-gray-900">{{ $pendingEnrollments }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enrollment Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 p-8 hover:shadow-2xl transition-all duration-300">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-check-circle-fill text-green-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Approved Enrollments</h3>
                </div>
                <p class="text-4xl font-bold text-gray-900">{{ $approvedEnrollments }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 p-8 hover:shadow-2xl transition-all duration-300">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 bg-red-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-x-circle-fill text-red-600 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Rejected Enrollments</h3>
                </div>
                <p class="text-4xl font-bold text-gray-900">{{ $rejectedEnrollments }}</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Enrollment Overview -->
            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 p-8">
                <div class="flex items-center justify-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-bar-chart-fill text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Enrollment Overview</h3>
                </div>
                <div class="max-w-sm mx-auto">
                    <canvas id="enrollmentChart" height="220"></canvas>
                </div>
            </div>

            <!-- Sex Distribution -->
            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 p-8">
                <div class="flex items-center justify-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-people text-purple-600 text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Sex Distribution</h3>
                </div>
                <div class="max-w-sm mx-auto">
                    <canvas id="sexChart" height="220"></canvas>
                </div>
            </div>
        </div>

        <!-- Cluster Analytics and List -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Cluster Analytics Pie Chart -->
            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 p-8">
                <div class="flex items-center justify-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-pie-chart-fill text-green-600 text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Cluster Analytics</h3>
                </div>
                <div class="max-w-sm mx-auto">
                    <canvas id="clusterChart" height="240"></canvas>
                </div>
            </div>

            <!-- Cluster List -->
            <div class="bg-white rounded-2xl shadow-xl border border-blue-200 p-8">
                <div class="flex items-center justify-center gap-4 mb-8">
                    <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                        <i class="bi bi-list-ul text-orange-600 text-xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Cluster List</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 bg-blue-50">
                                <th class="py-4 px-6 font-semibold text-gray-900">Cluster Name</th>
                                <th class="py-4 px-6 font-semibold text-center text-gray-900">Student Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clusterCounts as $cluster => $count)
                                <tr class="border-b hover:bg-gray-50 transition-colors">
                                    <td class="py-4 px-6 text-gray-700">{{ $cluster }}</td>
                                    <td class="py-4 px-6 text-center font-semibold text-blue-600">{{ $count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="py-8 text-center text-gray-500 italic">No cluster data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Libraries -->
    <script src="https://unpkg.com/alpinejs" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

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
                            'rgba(251, 191, 36, 0.9)',   // Yellow
                            'rgba(34, 197, 94, 0.9)',    // Green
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

            // Sex Distribution Pie Chart
            const rawCounts = @json($sexCounts);
            const allSexLabels = {
                m: 'Male',
                male: 'Male',
                f: 'Female',
                female: 'Female',
                o: 'Other',
                other: 'Other'
            };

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

        // Cluster Analytics
        const clusterData = @json($clusterCounts);

        if (Object.keys(clusterData).length > 0) {
            const labels = Object.keys(clusterData);
            const data = Object.values(clusterData);

            const colors = [
                'rgba(59,130,246,0.9)',
                'rgba(34,197,94,0.9)',
                'rgba(251,191,36,0.9)',
                'rgba(239,68,68,0.9)',
                'rgba(236,72,153,0.9)',
                'rgba(147,51,234,0.9)',
                'rgba(16,185,129,0.9)',
                'rgba(99,102,241,0.9)',
                'rgba(244,114,182,0.9)',
                'rgba(168,85,247,0.9)'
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
                        hoverOffset: 12
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: true,
                            backgroundColor: 'rgba(59,130,246,0.9)',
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

    <style>
        .gradient-text {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
        }
        
        .font-display {
            font-family: 'Playfair Display', serif;
        }
    </style>
@endsection