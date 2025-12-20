@extends('layouts.app')

@section('content')
<div class="w-full space-y-2">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 to-purple-700 rounded-lg shadow-lg p-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0">
            <div class="flex items-center gap-2">
                <div class="bg-white/20 p-2 rounded-lg">
                    <i class="bi bi-clock-history text-white"></i>
                </div>
                <div>
                    <h1 class="text-base sm:text-lg font-bold text-black">Enrollment History</h1>
                    <p class="text-gray-700 text-xs">View processed enrollment requests</p>
                </div>
            </div>
            <div class="text-left sm:text-right text-black">
                <p class="text-xs opacity-90">{{ now()->format('M j, Y') }}</p>
                <p class="text-xs opacity-75">{{ now()->format('g:i A') }}</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <form method="GET" class="flex flex-wrap gap-4 items-end">
            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 mb-1">Date From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" 
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500">
            </div>
            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 mb-1">Date To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" 
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500">
            </div>
            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500">
                    <option value="">All</option>
                    <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                    <option value="enrolled" @selected(request('status') === 'enrolled')>Enrolled</option>
                </select>
            </div>
            <div class="flex flex-col">
                <label class="text-sm font-medium text-gray-700 mb-1">Rows</label>
                <select name="per_page" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-purple-500">
                    @foreach ([10, 25, 50, 100] as $pp)
                        <option value="{{ $pp }}" @selected($pp == ($perPage ?? 10))>{{ $pp }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                <i class="bi bi-funnel mr-1"></i> Filter
            </button>
            <a href="{{ route('admin.enrollment.history') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                <i class="bi bi-arrow-clockwise mr-1"></i> Reset
            </a>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50">
                        <th class="text-left py-2 px-2 font-medium text-gray-900">Student</th>
                        <th class="text-left py-2 px-2 font-medium text-gray-900">Track / Cluster</th>
                        <th class="text-left py-2 px-2 font-medium text-gray-900">Status</th>
                        <th class="text-left py-2 px-2 font-medium text-gray-900">Date Processed</th>
                        <th class="text-center py-2 px-2 font-medium text-gray-900">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($students as $student)
                       @php
                            $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();

                            $isEnrolled = $student->enrollments()
                                ->where('academic_year_id', $currentYear?->id)
                                ->where('is_enrolled', true) // ✅ CRITICAL FIX
                                ->exists();

                            if ($isEnrolled) {
                                $statusLabel = 'Enrolled';
                                $statusClasses = 'bg-purple-100 text-purple-700';
                            } elseif ($student->is_passed === 1) {
                                $statusLabel = 'Approved';
                                $statusClasses = 'bg-green-100 text-green-700';
                            } elseif ($student->is_passed === 0) {
                                $statusLabel = 'Rejected';
                                $statusClasses = 'bg-red-100 text-red-700';
                            } else {
                                $statusLabel = 'Pending';
                                $statusClasses = 'bg-yellow-100 text-yellow-700';
                            }
                        @endphp
                        
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 px-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 bg-purple-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                        {{ substr($student->first_name ?? 'N', 0, 1) }}{{ substr($student->last_name ?? 'A', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900 text-xs">
                                            {{ $student->full_name ?? $student->last_name . ', ' . $student->first_name }}
                                        </div>
                                        <div class="text-xs text-gray-500">{{ $student->LRN ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            @php
                                $enrollment =
                                    $student->currentEnrollment
                                    ?? $student->enrollments->sortByDesc('created_at')->first();

                                $trackName = $enrollment?->track?->name ?? '—';
                                $clusterName = $enrollment?->cluster?->name ?? '—';
                            @endphp
                            <td class="py-2 px-2">
                                <div class="space-y-1">
                                    <span class="bg-blue-100 text-blue-800 px-1 py-0.5 rounded text-xs font-medium">
                                       {{ $trackName }}
                                    </span>
                                    <div class="text-xs text-gray-600">{{ $clusterName }}</div>
                                </div>
                            </td>
                            <td class="py-2 px-2">
                                <span class="{{ $statusClasses }} px-2 py-1 rounded text-xs font-medium inline-block">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="py-2 px-2 text-xs text-gray-900">
                                {{ $student->updated_at->format('M j, Y g:i A') }}
                            </td>
                            <td class="py-2 px-2 text-center">
                                <a href="{{ route('admin.enrollment.profile', $student->id) }}" 
                                   class="p-1 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded transition-all duration-200" 
                                   title="View Profile">
                                    <i class="bi bi-eye text-xs"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-gray-400 text-xs">
                                <i class="bi bi-inbox mb-1"></i>
                                <p>No enrollment history found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="text-sm text-gray-600">
                    Showing {{ $students->firstItem() ?? 0 }} - {{ $students->lastItem() ?? 0 }} of {{ $students->total() ?? 0 }} results
                </div>
                <div class="flex justify-center">
                    {{ $students->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection