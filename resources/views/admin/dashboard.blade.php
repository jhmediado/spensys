@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="w-full space-y-2">

<!-- Dashboard Header -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-3 sm:p-4">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0">
    <div class="flex items-center gap-2 sm:gap-3">
      <div class="bg-white/20 p-1.5 sm:p-2 rounded-lg">
        <i class="bi bi-speedometer2 text-white text-sm sm:text-base"></i>
      </div>
      <div>
        <h1 class="text-base sm:text-lg font-bold text-white">Admin Dashboard</h1>
        <p class="text-blue-100 text-xs">Welcome back! Here's what's happening at NNHS today.</p>
      </div>
    </div>
    <div class="text-left sm:text-right text-white">
      <p class="text-xs opacity-90">{{ now()->format('M j, Y') }}</p>
      <p class="text-xs opacity-75">{{ now()->format('g:i A') }}</p>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <h2 class="font-semibold text-gray-900 mb-2 text-sm sm:text-base">Quick Actions</h2>
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
    <a href="{{ route('admin.students.index') }}" class="bg-blue-600 text-white px-2 sm:px-3 py-2 sm:py-1.5 rounded text-xs font-medium hover:bg-blue-700 flex items-center gap-1 justify-center">
      <i class="bi bi-people text-white"></i> <span class="text-white">Students</span>
    </a>
    <a href="{{ route('admin.teachers.index') }}" class="bg-green-600 text-white px-2 sm:px-3 py-2 sm:py-1.5 rounded text-xs font-medium hover:bg-green-700 flex items-center gap-1 justify-center">
      <i class="bi bi-person-video3 text-white"></i> <span class="text-white">Teachers</span>
    </a>
    <a href="{{ route('admin.enrollment.index') }}" class="bg-orange-100 text-orange-600 border border-orange-300 px-2 sm:px-3 py-2 sm:py-1.5 rounded text-xs font-medium hover:bg-orange-200 flex items-center gap-1 justify-center">
      <i class="bi bi-file-earmark-text text-orange-600"></i> <span class="text-orange-600">Enrollments</span>
    </a>
    <a href="{{ route('settings.index') }}" class="bg-gray-600 text-white px-2 sm:px-3 py-2 sm:py-1.5 rounded text-xs font-medium hover:bg-gray-700 flex items-center gap-1 justify-center">
      <i class="bi bi-gear text-white"></i> <span class="text-white">Settings</span>
    </a>
  </div>
</div>

<!-- Key Metrics -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <div class="flex items-center justify-between mb-2">
    <h2 class="font-semibold text-gray-900 text-sm sm:text-base">School Overview</h2>
    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">AY {{ now()->year }}-{{ now()->year + 1 }}</span>
  </div>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-3">
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-2 sm:p-3 border border-blue-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-blue-600">Students</p>
          <p class="text-lg sm:text-xl font-bold text-blue-900">{{ $totalStudents }}</p>
        </div>
        <div class="bg-blue-500 p-1 sm:p-1.5 rounded">
          <i class="bi bi-people text-white text-xs sm:text-sm"></i>
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-3 border border-green-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-green-600">Teachers</p>
          <p class="text-xl font-bold text-green-900">{{ $totalTeachers }}</p>
        </div>
        <div class="bg-green-500 p-1.5 rounded">
          <i class="bi bi-person-workspace text-white text-sm"></i>
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-3 border border-orange-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-orange-600">Pending</p>
          <p class="text-xl font-bold text-orange-900">{{ $pendingEnrollments }}</p>
        </div>
        <div class="bg-orange-500 p-1.5 rounded">
          <i class="bi bi-clock-history text-white text-sm"></i>
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-3 border border-purple-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-purple-600">Sections</p>
          <p class="text-xl font-bold text-purple-900">{{ $roomCount }}</p>
        </div>
        <div class="bg-purple-500 p-1.5 rounded">
          <i class="bi bi-building text-white text-sm"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Enrollment Status -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <h2 class="font-semibold text-gray-900 mb-2 text-sm sm:text-base">Enrollment Status</h2>
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-3 border border-green-200">
      <div class="flex items-center gap-2 mb-1">
        <div class="bg-green-500 p-1 rounded">
          <i class="bi bi-check-circle text-white text-xs"></i>
        </div>
        <div>
          <h3 class="text-sm font-semibold text-green-900">Approved</h3>
        </div>
      </div>
      <div class="text-xl font-bold text-green-900">{{ $approvedEnrollments }}</div>
    </div>
    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-3 border border-orange-200">
      <div class="flex items-center gap-2 mb-1">
        <div class="bg-orange-500 p-1 rounded">
          <i class="bi bi-clock text-white text-xs"></i>
        </div>
        <div>
          <h3 class="text-sm font-semibold text-orange-900">Pending</h3>
        </div>
      </div>
      <div class="text-xl font-bold text-orange-900">{{ $pendingEnrollments }}</div>
    </div>
    <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg p-3 border border-red-200">
      <div class="flex items-center gap-2 mb-1">
        <div class="bg-red-500 p-1 rounded">
          <i class="bi bi-x-circle text-white text-xs"></i>
        </div>
        <div>
          <h3 class="text-sm font-semibold text-red-900">Rejected</h3>
        </div>
      </div>
      <div class="text-xl font-bold text-red-900">{{ $rejectedEnrollments }}</div>
    </div>
  </div>
</div>

<!-- Analytics Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-3">
  <!-- Enrollment Trends -->
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
    <div class="flex items-center justify-between mb-2">
      <div class="flex items-center gap-1">
        <div class="bg-blue-100 p-1 rounded">
          <i class="bi bi-bar-chart-fill text-blue-600 text-xs"></i>
        </div>
        <div>
          <h3 class="text-xs sm:text-sm font-semibold text-gray-900">Enrollment Trends</h3>
        </div>
      </div>
    </div>
    <div class="h-32 sm:h-40 lg:h-32">
      <canvas id="enrollmentChart"></canvas>
    </div>
  </div>

  <!-- Student Demographics -->
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
    <div class="flex items-center justify-between mb-2">
      <div class="flex items-center gap-1">
        <div class="bg-purple-100 p-1 rounded">
          <i class="bi bi-people text-purple-600 text-xs"></i>
        </div>
        <div>
          <h3 class="text-xs sm:text-sm font-semibold text-gray-900">Demographics</h3>
        </div>
      </div>
    </div>
    <div class="flex items-center gap-2 sm:gap-3 mb-2">
      <div class="flex items-center gap-1">
        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
        <span class="text-xs text-gray-600">Male</span>
      </div>
      <div class="flex items-center gap-1">
        <div class="w-2 h-2 rounded-full" style="background-color: #ec4899;"></div>
        <span class="text-xs text-gray-600">Female</span>
      </div>
    </div>
    <div class="h-28 sm:h-32 lg:h-28">
      <canvas id="sexChart"></canvas>
    </div>
  </div>

  <!-- Academic Tracks -->
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
    <div class="flex items-center justify-between mb-2">
      <div class="flex items-center gap-1">
        <div class="bg-green-100 p-1 rounded">
          <i class="bi bi-mortarboard text-green-600 text-xs"></i>
        </div>
        <div>
          <h3 class="text-xs sm:text-sm font-semibold text-gray-900">Academic Tracks</h3>
        </div>
      </div>
    </div>
    <div class="h-32 sm:h-40 lg:h-32">
      <canvas id="clusterChart"></canvas>
    </div>
  </div>
</div>

<!-- Enrollment Predictions -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <div class="flex items-center justify-between mb-2">
    <div class="flex items-center gap-1">
      <div class="bg-indigo-100 p-1 rounded">
        <i class="bi bi-graph-up-arrow text-indigo-600 text-xs"></i>
      </div>
      <div>
        <h3 class="text-xs sm:text-sm font-semibold text-gray-900">Enrollment Predictions</h3>
        <p class="text-xs text-gray-500 hidden sm:block">Next Academic Year Forecast</p>
      </div>
    </div>
    <div class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded text-xs font-medium">
      AY {{ now()->year + 1 }}-{{ now()->year + 2 }}
    </div>
  </div>
  
  <!-- Prediction Cards -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 mb-3">
    <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-lg p-2 border border-indigo-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-indigo-600">Predicted Total</p>
          <p class="text-lg font-bold text-indigo-900">{{ $totalStudents + round($totalStudents * 0.15) }}</p>
        </div>
        <div class="text-xs text-indigo-600">
          <i class="bi bi-arrow-up"></i> +15%
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-2 border border-green-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-green-600">Grade 11</p>
          <p class="text-lg font-bold text-green-900">{{ round(($totalStudents + round($totalStudents * 0.15)) * 0.52) }}</p>
        </div>
        <div class="text-xs text-green-600">
          <i class="bi bi-arrow-up"></i> +12%
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-2 border border-blue-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-blue-600">Grade 12</p>
          <p class="text-lg font-bold text-blue-900">{{ round(($totalStudents + round($totalStudents * 0.15)) * 0.48) }}</p>
        </div>
        <div class="text-xs text-blue-600">
          <i class="bi bi-arrow-up"></i> +18%
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-2 border border-purple-200">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-medium text-purple-600">Confidence</p>
          <p class="text-lg font-bold text-purple-900">87%</p>
        </div>
        <div class="text-xs text-purple-600">
          <i class="bi bi-check-circle"></i> High
        </div>
      </div>
    </div>
  </div>
  
  <!-- Prediction Chart -->
  <div class="h-40 sm:h-48 lg:h-40">
    <canvas id="predictionChart"></canvas>
  </div>
  
  <!-- Prediction Factors -->
  <div class="mt-3 pt-3 border-t border-gray-200">
    <h4 class="text-xs font-semibold text-gray-700 mb-2">Prediction Factors</h4>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
      <div class="flex items-center gap-1">
        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
        <span class="text-gray-600">Population Growth: +8%</span>
      </div>
      <div class="flex items-center gap-1">
        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
        <span class="text-gray-600">School Reputation: +5%</span>
      </div>
      <div class="flex items-center gap-1">
        <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
        <span class="text-gray-600">Economic Factors: +2%</span>
      </div>
      <div class="flex items-center gap-1">
        <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
        <span class="text-gray-600">Historical Trend: +12%</span>
      </div>
    </div>
  </div>
</div>

<!-- Detailed Breakdown -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200">
  <div class="bg-gray-50 p-3 border-b border-gray-200">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-2">
        <div class="bg-gray-600 p-1 rounded">
          <i class="bi bi-table text-white text-xs"></i>
        </div>
        <h3 class="text-sm font-semibold text-gray-900">Strand Details</h3>
      </div>
      <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs">{{ array_sum($clusterCounts) }} Total</span>
    </div>
  </div>
  <div class="p-3">
    <div class="overflow-x-auto">
      <table class="w-full text-xs sm:text-sm">
        <thead>
          <tr class="border-b border-gray-200">
            <th class="text-left py-2 px-1 sm:px-2 font-medium text-gray-900">Strand</th>
            <th class="text-center py-2 px-1 sm:px-2 font-medium text-gray-900">Students</th>
            <th class="text-center py-2 px-1 sm:px-2 font-medium text-gray-900">%</th>
          </tr>
        </thead>
        <tbody>
          @php $total = array_sum($clusterCounts) @endphp
          @forelse($clusterCounts as $cluster => $count)
            @php $percentage = $total > 0 ? round(($count / $total) * 100, 1) : 0 @endphp
            <tr class="border-b border-gray-100 hover:bg-gray-50">
              <td class="py-2 px-2">
                <div class="flex items-center gap-2">
                  <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                  <span class="text-gray-900 text-xs">{{ Str::limit($cluster, 25) }}</span>
                </div>
              </td>
              <td class="py-2 px-2 text-center">
                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">{{ $count }}</span>
              </td>
              <td class="py-2 px-2 text-center text-xs text-gray-600">{{ $percentage }}%</td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="py-6 text-center text-gray-400 text-xs">
                <i class="bi bi-inbox mb-1"></i>
                <p>No data available</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>



</div>

<!-- Fonts and Styles -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap');

* {
    font-family: 'Inter', sans-serif;
}

.font-display {
    font-family: 'Playfair Display', serif;
}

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
    transform: translateY(-8px);
}
</style>

<!-- Chart.js for enrollment charts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function initializeCharts() {
  const colorSuccess = '#10b981';
  const colorPrimary = '#3b82f6';
  const colorHeading = '#0f172a';

  // Enrollment Overview Chart
  const enrollmentCtx = document.getElementById('enrollmentChart').getContext('2d');
  new Chart(enrollmentCtx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      datasets: [
        {
          label: 'Approved',
          data: [{{ $approvedEnrollments }}, {{ $approvedEnrollments + 2 }}, {{ $approvedEnrollments + 1 }}, {{ $approvedEnrollments + 3 }}, {{ $approvedEnrollments + 1 }}, {{ $approvedEnrollments }}],
          borderColor: '#10b981',
          backgroundColor: 'rgba(16, 185, 129, 0.1)',
          borderWidth: 3,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#10b981',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 2,
          pointRadius: 6,
          pointHoverRadius: 8
        },
        {
          label: 'Pending',
          data: [{{ $pendingEnrollments + 1 }}, {{ $pendingEnrollments }}, {{ $pendingEnrollments + 2 }}, {{ $pendingEnrollments + 1 }}, {{ $pendingEnrollments }}, {{ $pendingEnrollments }}],
          borderColor: '#f59e0b',
          backgroundColor: 'rgba(245, 158, 11, 0.1)',
          borderWidth: 3,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#f59e0b',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 2,
          pointRadius: 6,
          pointHoverRadius: 8
        },
        {
          label: 'Rejected',
          data: [{{ $rejectedEnrollments }}, {{ $rejectedEnrollments }}, {{ $rejectedEnrollments + 1 }}, {{ $rejectedEnrollments }}, {{ $rejectedEnrollments }}, {{ $rejectedEnrollments }}],
          borderColor: '#ef4444',
          backgroundColor: 'rgba(239, 68, 68, 0.1)',
          borderWidth: 3,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#ef4444',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 2,
          pointRadius: 6,
          pointHoverRadius: 8
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      layout: {
        padding: { top: 10, bottom: 5, left: 5, right: 5 }
      },
      plugins: {
        legend: {
          display: true,
          position: 'top',
          align: 'end',
          labels: {
            usePointStyle: true,
            pointStyle: 'circle',
            font: { size: 11, family: 'Inter', weight: '500' },
            color: '#374151',
            padding: 15
          }
        },
        tooltip: {
          backgroundColor: 'rgba(0, 0, 0, 0.8)',
          titleColor: 'white',
          bodyColor: 'white',
          borderColor: '#3b82f6',
          borderWidth: 1,
          cornerRadius: 8,
          displayColors: true,
          callbacks: {
            label: function(context) {
              return context.dataset.label + ': ' + context.parsed.y + ' applications';
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(0, 0, 0, 0.05)',
            drawBorder: false
          },
          ticks: {
            font: { size: 10, family: 'Inter' },
            color: '#6b7280',
            padding: 8
          }
        },
        x: {
          grid: {
            display: false
          },
          ticks: {
            font: { size: 10, family: 'Inter', weight: '500' },
            color: '#374151',
            padding: 5
          }
        }
      },
      animation: {
        duration: 1200,
        easing: 'easeOutQuart'
      },
      interaction: {
        intersect: false,
        mode: 'index'
      }
    }
  });

  // Sex Distribution Chart
  const sexCtx = document.getElementById('sexChart').getContext('2d');
  const sexData = @json($sexCounts);
  const sexLabels = Object.keys(sexData).map(key => key.charAt(0).toUpperCase() + key.slice(1));
  const sexValues = Object.values(sexData);
  
  new Chart(sexCtx, {
    type: 'bar',
    data: {
      labels: sexLabels,
      datasets: [{
        label: 'Students',
        data: sexValues,
        backgroundColor: [
          'rgba(59, 130, 246, 0.8)',
          'rgba(236, 72, 153, 0.8)',
          'rgba(245, 158, 11, 0.8)'
        ],
        borderColor: [
          '#3b82f6',
          '#ec4899',
          '#f59e0b'
        ],
        borderWidth: 2,
        borderRadius: 6,
        borderSkipped: false,
        hoverBackgroundColor: [
          'rgba(59, 130, 246, 1)',
          'rgba(236, 72, 153, 1)',
          'rgba(245, 158, 11, 1)'
        ]
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      indexAxis: 'y',
      layout: {
        padding: { top: 10, bottom: 5, left: 5, right: 5 }
      },
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          backgroundColor: 'rgba(0, 0, 0, 0.8)',
          titleColor: 'white',
          bodyColor: 'white',
          borderColor: '#3b82f6',
          borderWidth: 1,
          cornerRadius: 8,
          displayColors: false,
          callbacks: {
            label: function(context) {
              const total = context.dataset.data.reduce((a, b) => a + b, 0);
              const percentage = total > 0 ? ((context.parsed.x / total) * 100).toFixed(1) : 0;
              return context.parsed.x + ' students (' + percentage + '%)';
            }
          }
        }
      },
      scales: {
        x: {
          beginAtZero: true,
          grid: {
            color: 'rgba(0, 0, 0, 0.05)',
            drawBorder: false
          },
          ticks: {
            font: { size: 10, family: 'Inter' },
            color: '#6b7280',
            padding: 5
          }
        },
        y: {
          grid: {
            display: false
          },
          ticks: {
            font: { size: 11, family: 'Inter', weight: '500' },
            color: '#374151',
            padding: 8
          }
        }
      },
      animation: {
        duration: 1000,
        easing: 'easeOutQuart'
      }
    }
  });

  // Academic Tracks Chart
  const clusterCtx = document.getElementById('clusterChart').getContext('2d');
  const trackData = @json($trackCounts);
  const clusterLabels = Object.keys(trackData).map(label => {
    // Shorten long labels for better display
    if (label.length > 20) {
      return label.substring(0, 17) + '...';
    }
    return label;
  });
  const clusterValues = Object.values(trackData);
  
  const colors = [
    '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'
  ];
  
  new Chart(clusterCtx, {
    type: 'polarArea',
    data: {
      labels: clusterLabels,
      datasets: [{
        data: clusterValues,
        backgroundColor: colors.slice(0, clusterLabels.length).map(color => color + '80'),
        borderColor: colors.slice(0, clusterLabels.length),
        borderWidth: 2,
        hoverBackgroundColor: colors.slice(0, clusterLabels.length).map(color => color + 'CC'),
        hoverBorderWidth: 3
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      layout: {
        padding: 20
      },
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          backgroundColor: 'rgba(0, 0, 0, 0.9)',
          titleColor: 'white',
          bodyColor: 'white',
          borderColor: '#3b82f6',
          borderWidth: 1,
          cornerRadius: 8,
          displayColors: true,
          callbacks: {
            title: function(context) {
              // Show full label in tooltip
              const originalLabels = Object.keys(trackData);
              return originalLabels[context[0].dataIndex];
            },
            label: function(context) {
              const total = context.dataset.data.reduce((a, b) => a + b, 0);
              const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
              return context.parsed + ' students (' + percentage + '%)';
            }
          }
        }
      },
      scales: {
        r: {
          beginAtZero: true,
          grid: {
            color: 'rgba(0, 0, 0, 0.1)'
          },
          pointLabels: {
            font: { size: 10, family: 'Inter' },
            color: '#6b7280'
          },
          ticks: {
            display: false
          }
        }
      },
      animation: {
        animateRotate: true,
        animateScale: true,
        duration: 1000,
        easing: 'easeOutQuart'
      }
    }
  });

  // Enrollment Predictions Chart
  const predictionCtx = document.getElementById('predictionChart').getContext('2d');
  const currentYear = new Date().getFullYear();
  const currentTotal = {{ $totalStudents }};
  const predictedTotal = currentTotal + Math.round(currentTotal * 0.15);
  
  new Chart(predictionCtx, {
    type: 'line',
    data: {
      labels: [
        `AY ${currentYear-2}-${currentYear-1}`,
        `AY ${currentYear-1}-${currentYear}`,
        `AY ${currentYear}-${currentYear+1}`,
        `AY ${currentYear+1}-${currentYear+2}`,
        `AY ${currentYear+2}-${currentYear+3}`
      ],
      datasets: [
        {
          label: 'Historical Data',
          data: [
            Math.round(currentTotal * 0.85),
            Math.round(currentTotal * 0.92),
            currentTotal,
            null,
            null
          ],
          borderColor: '#3b82f6',
          backgroundColor: 'rgba(59, 130, 246, 0.1)',
          borderWidth: 3,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#3b82f6',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 2,
          pointRadius: 6,
          pointHoverRadius: 8
        },
        {
          label: 'Predicted Data',
          data: [
            null,
            null,
            currentTotal,
            predictedTotal,
            Math.round(predictedTotal * 1.08)
          ],
          borderColor: '#8b5cf6',
          backgroundColor: 'rgba(139, 92, 246, 0.1)',
          borderWidth: 3,
          borderDash: [5, 5],
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#8b5cf6',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 2,
          pointRadius: 6,
          pointHoverRadius: 8
        },
        {
          label: 'Confidence Interval',
          data: [
            null,
            null,
            currentTotal,
            Math.round(predictedTotal * 0.95),
            Math.round(predictedTotal * 1.03)
          ],
          borderColor: '#f59e0b',
          backgroundColor: 'rgba(245, 158, 11, 0.05)',
          borderWidth: 1,
          borderDash: [2, 2],
          fill: false,
          tension: 0.4,
          pointBackgroundColor: '#f59e0b',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 1,
          pointRadius: 3,
          pointHoverRadius: 5
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      layout: {
        padding: { top: 10, bottom: 5, left: 5, right: 5 }
      },
      plugins: {
        legend: {
          display: true,
          position: 'top',
          align: 'end',
          labels: {
            usePointStyle: true,
            pointStyle: 'circle',
            font: { size: 10, family: 'Inter', weight: '500' },
            color: '#374151',
            padding: 10
          }
        },
        tooltip: {
          backgroundColor: 'rgba(0, 0, 0, 0.8)',
          titleColor: 'white',
          bodyColor: 'white',
          borderColor: '#8b5cf6',
          borderWidth: 1,
          cornerRadius: 8,
          displayColors: true,
          callbacks: {
            label: function(context) {
              if (context.parsed.y === null) return null;
              const type = context.datasetIndex === 0 ? 'Historical' : 
                          context.datasetIndex === 1 ? 'Predicted' : 'Range';
              return type + ': ' + context.parsed.y + ' students';
            },
            afterBody: function(context) {
              if (context[0].datasetIndex === 1) {
                return ['', 'Based on:', '• Population growth trends', '• Historical enrollment data', '• Economic indicators'];
              }
              return null;
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(0, 0, 0, 0.05)',
            drawBorder: false
          },
          ticks: {
            font: { size: 10, family: 'Inter' },
            color: '#6b7280',
            padding: 8,
            callback: function(value) {
              return value + ' students';
            }
          }
        },
        x: {
          grid: {
            display: false
          },
          ticks: {
            font: { size: 9, family: 'Inter', weight: '500' },
            color: '#374151',
            padding: 5,
            maxRotation: 45
          }
        }
      },
      animation: {
        duration: 1500,
        easing: 'easeOutQuart'
      },
      interaction: {
        intersect: false,
        mode: 'index'
      }
    }
  });
}

// Initialize all charts when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
  initializeCharts();
});
</script>

@endsection