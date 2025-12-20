@extends('layouts.app')

@section('content')
    @php
        if (!isset($students)) {
            $students = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10);
        }

        $tracks = $tracks ?? collect();
        $clusters = $clusters ?? collect();
        $perPage = $perPage ?? 10;
        $prefix = $prefix ?? (auth()->user()->hasRole('admin') ? 'admin' : 'registrar');
    @endphp

<div class="w-full space-y-2">

    <!-- Dashboard Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0">
            <div class="flex items-center gap-2">
                <div class="bg-white/20 p-2 rounded-lg">
                    <i class="bi bi-file-earmark-text text-white"></i>
                </div>
                <div>
                    <h1 class="text-base sm:text-lg font-bold text-white">Enrollment Requests</h1>
                    <p class="text-blue-100 text-xs">Review and process student enrollment applications</p>
                </div>
            </div>
            <div class="text-left sm:text-right text-white">
                <p class="text-xs opacity-90">{{ now()->format('M j, Y') }}</p>
                <p class="text-xs opacity-75">{{ now()->format('g:i A') }}</p>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4" role="alert">
            <div class="flex items-center">
                <i class="bi bi-check-circle-fill mr-2"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4" role="alert">
            <div class="flex items-center">
                <i class="bi bi-exclamation-triangle-fill mr-2"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Quick Stats -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <!-- <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-3 border border-blue-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-blue-600">Total Requests</p>
                        <p class="text-lg sm:text-xl font-bold text-blue-900">{{ $totalRequests ?? 0 }}</p>
                    </div>
                    <div class="bg-blue-500 p-1.5 rounded">
                        <i class="bi bi-file-earmark-text text-white text-sm"></i>
                    </div>
                </div>
            </div> -->
            
            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-lg p-3 border border-yellow-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-yellow-600">Pending</p>
                        <p class="text-lg sm:text-xl font-bold text-yellow-900">{{ $pendingCount ?? 0 }}</p>
                    </div>
                    <div class="bg-yellow-500 p-1.5 rounded">
                        <i class="bi bi-clock text-white text-sm"></i>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-3 border border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-green-600">Enrolled</p>
                        <p class="text-lg sm:text-xl font-bold text-green-900">{{ $enrolledCount ?? 0 }}</p>
                    </div>
                    <div class="bg-green-500 p-1.5 rounded">
                        <i class="bi bi-person-check text-white text-sm"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg p-3 border border-red-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-red-600">Rejected</p>
                        <p class="text-lg sm:text-xl font-bold text-red-900">
                            {{ $rejectedCount ?? 0 }}
                        </p>
                    </div>
                    <div class="bg-red-500 p-1.5 rounded">
                        <i class="bi bi-x-circle text-white text-sm"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-lg p-3 border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-600">Unsubmitted</p>
                        <p class="text-lg sm:text-xl font-bold text-gray-900">{{ $unsubmittedCount ?? 0 }}</p>
                    </div>
                    <div class="bg-gray-500 p-1.5 rounded">
                        <i class="bi bi-inbox text-white text-sm"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 sm:p-4">
        <div class="flex flex-col gap-4">
            <!-- Top Row: Bulk Actions -->
            <div class="flex items-center gap-3">
                <button type="button" id="processBtn"
                    class="hidden bg-green-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium hover:bg-green-700 transition-all duration-200 shadow-md hover:shadow-lg flex items-center gap-2 text-sm">
                    <i class="bi bi-check-circle"></i>
                    <span class="hidden sm:inline">Pass Selected</span>
                    <span class="sm:hidden">Pass</span>
                </button>
                <a href="{{ route('admin.enrollment.history') }}"
                   class="bg-purple-600 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium hover:bg-purple-700 transition-all duration-200 shadow-md hover:shadow-lg flex items-center gap-2 text-sm">
                    <i class="bi bi-clock-history"></i>
                    <span class="hidden sm:inline">History</span>
                    <span class="sm:hidden">History</span>
                </a>
            </div>

            <!-- Bottom Row: Filters + Search -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">

                <!-- Rows per page -->
                <form method="GET" id="rowsPerPageForm" class="flex items-center gap-2">
                    <label for="per_page" class="text-sm font-medium text-gray-700">Rows:</label>
                    <select id="per_page" name="per_page" onchange="this.form.submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @foreach ([5, 10, 20, 50, 100] as $pp)
                            <option value="{{ $pp }}" @selected($pp == ($perPage ?? 10))>{{ $pp }}</option>
                        @endforeach
                    </select>
                    @foreach (request()->except(['per_page', 'page']) as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                </form>

                <div class="flex flex-wrap justify-end items-center gap-3 w-full sm:w-auto"></div>

                <!-- Status Filter -->
                <form method="GET" id="statusFilterForm" class="flex items-center gap-2">
                    <label for="status" class="text-sm font-medium text-gray-700">Status:</label>
                    <select id="status" name="status" onchange="this.form.submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="" @selected(request('status') === null)>All</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                        <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                        <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                        <option value="enrolled" @selected(request('status') === 'enrolled')>Enrolled</option>
                        <option value="unsubmitted" @selected(request('status') === 'unsubmitted')>Not Submitted</option>
                    </select>
                    @foreach (request()->except(['status', 'page']) as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                </form>
                <!-- Gender Filter -->
                <form method="GET" id="genderFilterForm" class="flex items-center gap-2">
                    <label for="gender" class="text-sm font-medium text-gray-700">Gender:</label>
                    <select id="gender" name="gender" onchange="this.form.submit()"
                        class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="" @selected(request('gender') === null || request('gender') === '')>All</option>
                        <option value="Male" @selected(request('gender') === 'Male')>Male</option>
                        <option value="Female" @selected(request('gender') === 'Female')>Female</option>
                    </select>
                    @foreach (request()->except(['gender', 'page']) as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                </form>
                <!-- Search -->
                <div class="relative flex items-center w-full sm:w-80">
                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                        <i class="bi bi-search text-gray-400 text-sm"></i>
                    </div>
                    <input type="text" id="studentSearch" placeholder="Search students..."
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 placeholder-gray-400"
                        oninput="
                                    window._studentQ=this.value.toLowerCase();
                                    document.querySelectorAll('[data-student-row]').forEach(tr=>{
                                        const txt = tr.getAttribute('data-key') || '';
                                        tr.style.display = (!window._studentQ || txt.includes(window._studentQ)) ? '' : 'none';
                                    });
                                    const anyVisible = Array.from(document.querySelectorAll('[data-student-row]')).some(tr => tr.style.display !== 'none');
                                    document.getElementById('noResultsRow')?.classList.toggle('hidden', anyVisible);
                                ">
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <form id="enrollmentForm" method="POST" action="{{ route('admin.students.bulkPassRequirements') }}">
            @csrf
            <input type="hidden" name="bulk_password" id="bulkPasswordField">
            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 bg-gray-50">
                            <th class="text-center py-2 px-2 font-medium text-gray-900">
                                <input type="checkbox" id="selectAll" class="h-3 w-3 text-blue-600 rounded focus:ring-blue-500">
                            </th>
                            <th class="text-left py-2 px-2 font-medium text-gray-900">Student</th>
                            <th class="text-left py-2 px-2 font-medium text-gray-900">Track / Cluster</th>
                            <th class="text-left py-2 px-2 font-medium text-gray-900">DOB</th>
                            <th class="text-left py-2 px-2 font-medium text-gray-900">Sex</th>
                            <th class="text-left py-2 px-2 font-medium text-gray-900">Status</th>
                            <th class="text-center py-2 px-2 font-medium text-gray-900">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($students as $student)
                                            @php
                                                $totalReqs = $student->total_requirements_count;
                                                $passedReqs = $student->passed_requirements_count;
                                                $progressPct = $totalReqs > 0 ? round((100 * $passedReqs) / $totalReqs) : 0;
                                                $allRequirementsPassed = $totalReqs > 0 && $passedReqs == $totalReqs;

                                                // Status logic - new registrations should be Pending by default
                                                if ($student->is_passed === 1) {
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

                                            <tr class="hover:bg-blue-50 transition-all duration-200" data-student-row data-key="{{ strtolower(
                                ($student->first_name ?? '') . ' ' .
                                ($student->last_name ?? '') . ' ' .
                                ($student->LRN ?? '') . ' ' .
                                ($student->track->name ?? '') . ' ' .
                                ($student->cluster->name ?? '') . ' ' .
                                ($student->sex ?? '')
                            ) }}">
                                                <td class="px-6 py-4 text-center">
                                                    <input type="checkbox" name="student_ids[]" class="student-checkbox h-4 w-4 text-blue-600 rounded focus:ring-blue-500"
                                                        value="{{ $student->id }}" @if ($allRequirementsPassed) disabled @endif>
                                                </td>

                                                <!-- Full Name + LRN -->
                                                <td class="py-2 px-2">
                                                    <div class="flex items-center gap-2">
                                                        <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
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

                                                <!-- Track + Cluster -->
                                                <td class="py-2 px-2">
                                                    @php
                                                        $trackName = $student->currentEnrollment->track->name
                                                            ?? $student->track->name
                                                            ?? '-';
                                                        $clusterName = $student->currentEnrollment->cluster->name
                                                            ?? $student->cluster->name
                                                            ?? '-';
                                                    @endphp
                                                    <div class="space-y-1">
                                                        <span class="bg-blue-100 text-blue-800 px-1 py-0.5 rounded text-xs font-medium">
                                                            Academic
                                                        </span>
                                                        <div class="text-xs text-gray-600">{{ Str::limit($clusterName, 20) }}</div>
                                                    </div>
                                                </td>

                                                {{-- <!-- Section(s) -->
                                                <td class="px-4 py-3">
                                                    @if ($student->section->count())
                                                        @foreach ($student->section as $section)
                                                            <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                                                {{ $section->name }}
                                                            </span>
                                                        @endforeach
                                                    @else
                                                        <span class="text-gray-400 italic text-xs">-</span>
                                                    @endif
                                                </td> --}}

                                                                <td class="py-2 px-2 text-xs text-gray-900">{{ $student->date_of_birth ?? '-' }}</td>
                                                <td class="py-2 px-2">
                                                    @if($student->sex == 'Male')
                                                        <span class="bg-blue-100 text-blue-800 px-1 py-0.5 rounded text-xs">
                                                            {{ $student->sex }}
                                                        </span>
                                                    @elseif($student->sex == 'Female')
                                                        <span class="bg-pink-100 text-pink-800 px-1 py-0.5 rounded text-xs">
                                                            {{ $student->sex }}
                                                        </span>
                                                    @else
                                                        <span class="text-gray-500 text-xs">-</span>
                                                    @endif
                                                </td>

                                                {{-- <!-- Progress -->
                                                <td class="px-4 py-3 min-w-[110px]">
                                                    <div class="text-xs font-medium">{{ $passedReqs }}/{{ $totalReqs }}
                                                        <span class="text-gray-500">passed</span>
                                                    </div>
                                                    @if ($totalReqs)
                                                    <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                                        <div class="h-2 rounded-full
                                                                                                            {{ $allRequirementsPassed ? 'bg-green-500' : ($totalReqs > 0 ? 'bg-yellow-500' : 'bg-gray-300') }}"
                                                            style="width: {{ $progressPct }}%"></div>
                                                    </div>
                                                    @endif
                                                </td> --}}

                                                <!-- Status -->
                                                <td class="py-2 px-2">
                                                    <span class="{{ $statusClasses }} px-2 py-1 rounded text-xs font-medium inline-block">
                                                        {{ $statusLabel }}
                                                    </span>
                                                </td>
                                                
                                                <!-- Actions -->
                                                <td class="py-2 px-2 text-center">
                                                    <div class="flex items-center justify-center gap-1">
                                                        @if($student->is_passed != 1)
                                                            <!-- Approve Button -->
                                                            <button type="button"
                                                                onclick="approveStudent({{ $student->id }})"
                                                                class="p-1 text-green-600 hover:text-white hover:bg-green-600 rounded transition-all duration-200 border border-green-200 hover:border-green-600"
                                                                title="Approve">
                                                                <i class="bi bi-check text-xs"></i>
                                                            </button>
                                                            
                                                            <!-- Reject Button -->
                                                           <button type="button"
                                                                onclick="rejectStudent({{ $student->id }})"
                                                                class="p-1 text-red-600 hover:text-white hover:bg-red-600 rounded"
                                                                title="Reject">
                                                                <i class="bi bi-x text-xs"></i>
                                                            </button>
                                                        @endif
                                                        
                                                        @if($student->is_passed == 1)
                                                            @php
                                                                $isEnrolled = $student->enrollments()->where('academic_year_id', \App\Models\AcademicYear::getCurrentAcademicYear()?->id)->exists();
                                                            @endphp
                                                            
                                                            @if(!$isEnrolled)
                                                                <!-- Enroll Button -->
                                                                <button type="button"
                                                                    onclick="enrollStudent({{ $student->id }})"
                                                                    class="px-2 py-1 text-xs text-white bg-purple-600 hover:bg-purple-700 rounded transition-all duration-200 shadow-sm"
                                                                    title="Enroll Student">
                                                                    <i class="bi bi-person-plus mr-1"></i>Enroll
                                                                </button>
                                                            @else
                                                                <span class="px-2 py-1 text-xs text-green-700 bg-green-100 rounded border border-green-200" title="Already Enrolled">
                                                                    <i class="bi bi-check2-all mr-1"></i>Enrolled
                                                                </span>
                                                            @endif
                                                        @endif
                                                        
                                                        <!-- View Profile -->
                                                        <a href="{{ route('admin.enrollment.profile', $student->id) }}"
                                                            class="p-1 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded transition-all duration-200"
                                                            title="View">
                                                            <i class="bi bi-eye text-xs"></i>
                                                        </a>
                                                    </div>
                                                </td>


                                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 text-center text-gray-400 text-xs">
                                    <i class="bi bi-inbox mb-1"></i>
                                    <p>No enrollment requests found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>

            <!-- Delete Confirmation Modal -->
<div id="deleteModal"
    class="hidden fixed inset-0 bg-gray-900/70 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity duration-300 ease-out p-4">
    <div
        class="bg-white rounded-2xl shadow-2xl p-4 sm:p-6 w-full max-w-sm sm:max-w-md transform scale-95 transition-transform duration-300 ease-out">
        <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3">Confirm Deletion</h2>
        <p class="text-sm text-gray-600 mb-4">Are you sure you want to delete <span id="deleteStudentName" class="font-medium"></span>?</p>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" id="cancelDeleteBtn"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg transition">Cancel</button>
                <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg shadow-md transition">Delete</button>
            </div>
        </form>
    </div>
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

    <!-- Password Verification Modal -->
    <div id="passwordModal"
        class="hidden fixed inset-0 bg-gray-900/70 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity duration-300 ease-out p-4">
        <div
            class="bg-white rounded-2xl shadow-2xl p-4 sm:p-6 w-full max-w-sm sm:max-w-md transform scale-95 transition-transform duration-300 ease-out">
            <h2 class="text-lg sm:text-xl font-semibold text-gray-800 mb-3">Confirm Action</h2>
            <!-- <p class="text-sm text-gray-600 mb-4">Please enter your password to continue.</p> -->

            <form id="passwordConfirmForm" class="space-y-4">
                <input type="password" id="modalPassword"
                    class="hidden w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none"
                    placeholder="Enter password">
                <p id="passwordError" class="text-red-500 text-sm hidden"></p>

                <input type="hidden" id="modalMode">
                <input type="hidden" id="pendingReqId">
                <input type="hidden" id="pendingReqUrl">

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" id="cancelModalBtn"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg transition">Cancel</button>
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow-md transition">Confirm</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Approve Confirmation Modal -->
    <div id="approveModal"
        class="hidden fixed inset-0 bg-gray-900/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div
            class="bg-white rounded-2xl shadow-2xl p-5 w-full max-w-sm transform scale-95 transition-all">
            
            <h2 class="text-lg font-semibold text-gray-800 mb-2">
                Approve Enrollment
            </h2>

            <p class="text-sm text-gray-600 mb-4">
                Are you sure you want to approve this enrollment request?
            </p>

            <form id="approveForm" method="POST">
                @csrf
                <input type="hidden" id="approveStudentId">

                <div class="flex justify-end gap-3">
                    <button type="button"
                        onclick="closeApproveModal()"
                        class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-gray-800 transition">
                        Cancel
                    </button>

                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white shadow transition">
                        OK
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reject Confirmation Modal -->
    <div id="rejectModal"
        class="hidden fixed inset-0 bg-gray-900/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl p-5 w-full max-w-sm">

            <h2 class="text-lg font-semibold text-gray-800 mb-2">
                Reject Enrollment
            </h2>

            <p class="text-sm text-gray-600 mb-4">
                Are you sure you want to reject this enrollment request?
            </p>

            <form id="rejectForm" method="POST">
                @csrf

                <div class="flex justify-end gap-3">
                    <button type="button"
                        onclick="closeRejectModal()"
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg">
                        Cancel
                    </button>

                    <button type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow">
                        Reject
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.student-checkbox');
            const processBtn = document.getElementById('processBtn');

            function updateButtonVisibility() {
                const anyChecked = Array.prototype.some.call(checkboxes, cb => cb.checked && !cb.disabled);
                processBtn.style.display = anyChecked ? 'inline-block' : 'none';
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    checkboxes.forEach(cb => {
                        if (!cb.disabled) cb.checked = selectAll.checked;
                    });
                    updateButtonVisibility();
                });
            }

            checkboxes.forEach(cb => cb.addEventListener('change', updateButtonVisibility));
            updateButtonVisibility();

            processBtn.addEventListener('click', () => {
                document.getElementById('modalMode').value = 'bulk';
                document.getElementById('modalPassword').value = '';
                document.getElementById('passwordError').classList.add('hidden');
                document.getElementById('passwordModal').classList.remove('hidden');
            });

            document.getElementById('cancelModalBtn').addEventListener('click', () => {
                document.getElementById('passwordModal').classList.add('hidden');
            });

            document.getElementById('passwordConfirmForm').addEventListener('submit', function (e) {
                e.preventDefault();
                const mode = document.getElementById('modalMode').value;
                const password = document.getElementById('modalPassword').value;

                if (mode === 'bulk') {
                    document.getElementById('bulkPasswordField').value = password;
                    document.getElementById('enrollmentForm').submit();
                }
            });
        });
    </script>

    <script>
        function openDeleteModal(enrollmentId, studentName) {
    document.getElementById('deleteStudentName').innerText = studentName;
    
    // Set form action dynamically
    document.getElementById('deleteForm').action = 
        "{{ route('admin.enrollment.destroy', ':id') }}".replace(':id', enrollmentId);

    document.getElementById('deleteModal').classList.remove('hidden');
}


document.getElementById('cancelDeleteBtn').addEventListener('click', () => {
    document.getElementById('deleteModal').classList.add('hidden');
});

    </script>

    <script>
        function approveStudent(studentId) {
            const modal = document.getElementById('approveModal');
            const form = document.getElementById('approveForm');

            form.action = `{{ url('admin/enrollment') }}/${studentId}/approve`;
            document.getElementById('approveStudentId').value = studentId;

            modal.classList.remove('hidden');
        }

        function closeApproveModal() {
            document.getElementById('approveModal').classList.add('hidden');
        }

        function rejectStudent(studentId) {
            const modal = document.getElementById('rejectModal');
            const form = document.getElementById('rejectForm');

            form.action = `{{ url('admin/enrollment') }}/${studentId}/reject`;
            modal.classList.remove('hidden');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
        }

        function enrollStudent(studentId) {
            if (confirm('Enroll this student?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `{{ url('admin/enrollment') }}/${studentId}/enroll`;
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endsection