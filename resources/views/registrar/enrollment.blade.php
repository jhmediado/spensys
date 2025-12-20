@extends('layouts.app')

@section('content')
    @php
        $prefix = $prefix ?? (auth()->user()->hasRole('admin') ? 'admin' : 'registrar');
    @endphp

    <div class="max-w-7xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-8 text-gray-800">Enrollment Requests</h1>

        <!-- Top Toolbar -->
        <div
            class="mb-6 flex flex-wrap gap-4 justify-between items-center bg-white p-4 rounded-lg shadow-sm border border-gray-200">

            <!-- Search -->
            <form method="GET" action="" class="flex items-center gap-2 w-full sm:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search"
                    class="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition" />

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg font-medium transition">
                    Search
                </button>

                @if (request('search'))
                    <a href="{{ request()->url() }}"
                        class="text-sm text-gray-500 hover:text-gray-700 ml-2 underline">Clear</a>
                @endif

                <input type="hidden" name="per_page" value="{{ request('per_page', $perPage ?? 10) }}">
            </form>

            <!-- Filter -->
            <form method="GET" action="" class="flex items-center gap-3">
                @if (request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}" />
                @endif
                
                 <button type="button" id="processBtn"
                        class="hidden bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow text-sm font-medium transition">
                        ✅ Pass Selected
                </button>

                <label for="per_page" class="text-sm text-gray-600">Rows:</label>
                <select name="per_page" id="per_page" class="border rounded-lg px-2 py-1 text-sm"
                    onchange="this.form.submit()">
                    @foreach ([5, 10, 20, 50, 100] as $pp)
                        <option value="{{ $pp }}" @selected($pp == ($perPage ?? 10))>{{ $pp }}</option>
                    @endforeach
                </select>

                <label for="status" class="text-sm text-gray-600">Status:</label>
                <select name="status" id="status" class="border rounded-lg px-2 py-1 text-sm"
                    onchange="this.form.submit()">
                    <option value="" @selected(request('status') === null)>All</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="passed" @selected(request('status') === 'passed')>Passed</option>
                    <option value="unsubmitted" @selected(request('status') === 'unsubmitted')>Not Submitted</option>
                </select>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto bg-white rounded-lg shadow border border-gray-200">
            <form id="enrollmentForm" method="POST" action="{{ route($prefix . '.students.bulkPassRequirements') }}">
                @csrf
                <input type="hidden" name="bulk_password" id="bulkPasswordField">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr class="text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">
                                <th class="px-4 py-3 text-center"><input type="checkbox" id="selectAll"
                                        class="h-4 w-4 text-blue-600"></th>
                                <!-- Full Name + LRN -->
                                <th class="px-4 py-3">Student</th>
                                <!-- Track + Cluster -->
                                <th class="px-4 py-3">Track / Cluster</th>
                                <th class="px-4 py-3">Section</th>
                                <th class="px-4 py-3">DOB</th>
                                <th class="px-4 py-3">Sex</th>
                                <th class="px-4 py-3">Progress</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Files</th>
                                <th class="px-4 py-3">Last Submitted</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($students as $student)
                                @php
                                    $allRequirementsPassed =
                                        $student->total_requirements_count > 0 &&
                                        $student->passed_requirements_count == $student->total_requirements_count;

                                    $totalReqs = $student->total_requirements_count;
                                    $passedReqs = $student->passed_requirements_count;
                                    $progressPct = $totalReqs > 0 ? round((100 * $passedReqs) / $totalReqs) : 0;
                                @endphp

                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 text-center">
                                        <input type="checkbox" name="selected_students[]"
                                            class="student-checkbox h-4 w-4 text-blue-600" value="{{ $student->id }}"
                                            @if ($allRequirementsPassed) disabled @endif>
                                    </td>

                                    <!-- Full Name + LRN -->
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-800">
                                            {{ $student->full_name ?? $student->last_name . ', ' . $student->first_name }}
                                        </div>
                                        <div class="text-xs text-gray-500">LRN: {{ $student->LRN ?? '-' }}</div>
                                    </td>

                                    <!-- Track + Cluster -->
                                    <td class="px-4 py-3">
                                        <div>{{ $student->track->name ?? '-' }}</div>
                                        <div class="text-xs text-gray-500">Cluster: {{ $student->cluster->name ?? '-' }}</div>
                                    </td>

                                    <!-- Section(s) -->
                                    <td class="px-4 py-3">
                                        @if ($student->section->count())
                                            @foreach ($student->section as $section)
                                                <span
                                                    class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                                                    {{ $section->name }}
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="text-gray-400 italic text-xs">-</span>
                                        @endif
                                    </td>

                                    <!-- DOB -->
                                    <td class="px-4 py-3">{{ $student->date_of_birth ?? '-' }}</td>

                                    <!-- Sex -->
                                    <td class="px-4 py-3">{{ $student->sex ?? '-' }}</td>

                                    <!-- Progress -->
                                    <td class="px-4 py-3 min-w-[110px]">
                                        <div class="text-xs font-medium">{{ $passedReqs }}/{{ $totalReqs }} <span
                                                class="text-gray-500">passed</span></div>
                                        @if ($totalReqs)
                                            <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                                <div class="bg-green-500 h-2 rounded-full" style="width: {{ $progressPct }}%"></div>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Status -->
                                    <td class="px-4 py-3">
                                        @if ($allRequirementsPassed)
                                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-semibold">
                                                Passed
                                            </span>
                                        @else
                                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-semibold">
                                                Pending
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Files -->
                                    <td class="px-4 py-3">
                                        @if ($student->requirements->count())
                                            <ul class="space-y-1">
                                                @foreach ($student->requirements as $req)
                                                    <li class="flex items-center gap-2 text-xs">
                                                        <span class="font-medium text-gray-600">{{ ucfirst($req->type) }}:</span>
                                                        <a href="{{ asset('storage/' . $req->file_path) }}"
                                                            class="text-blue-600 hover:underline" target="_blank">View</a>
                                                        <button type="button"
                                                            class="pass-btn px-2 py-1 text-white rounded text-xs
                                                            {{ $req->is_passed ? 'bg-gray-400 hover:bg-red-500' : 'bg-green-600 hover:bg-green-700' }}"
                                                            data-id="{{ $req->id }}"
                                                            data-url="{{ route($prefix . '.requirements.togglePass', $req->id) }}">
                                                            {{ $req->is_passed ? 'Passed!' : 'Not Passed' }}
                                                        </button>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="italic text-gray-400 text-xs">No files</span>
                                        @endif
                                    </td>

                                    <!-- Last Submitted -->
                                    <td class="px-4 py-3 text-xs text-gray-500">
                                        {{ $student->last_submission_at ? \Carbon\Carbon::parse($student->last_submission_at)->format('M d, Y h:i A') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="px-4 py-6 text-center text-gray-500 italic">
                                        No pending requests.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                <!-- Bulk Action Button -->
                <!-- <div class="p-4 border-t bg-gray-50">
                    <button type="button" id="processBtn"
                        class="hidden bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow text-sm font-medium transition">
                        ✅ Pass Selected
                    </button>
                </div> -->
            </form>

            <!-- Pagination -->
            <div class="p-4 text-sm text-gray-600">
                <div class="flex justify-between items-center">
                    <span>
                        Showing {{ $students->firstItem() ?? 0 }} - {{ $students->lastItem() ?? 0 }} of
                        {{ $students->total() }}
                    </span>
                </div>

                <div class="mt-2 flex justify-center">
                    {{ $students->links('pagination::tailwind') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Password Verification Modal -->
    <div id="passwordModal"
        class="hidden fixed inset-0 bg-gray-900/70 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity duration-300 ease-out">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-[380px] transform scale-95 transition-transform duration-300 ease-out">
            <h2 class="text-xl font-semibold text-gray-800 mb-3">Confirm Action</h2>
            <p class="text-sm text-gray-600 mb-4">Please enter your password to continue.</p>

            <form id="passwordConfirmForm" class="space-y-4">
                <input type="password" id="modalPassword"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none"
                    placeholder="Enter password" required>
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


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var selectAll = document.getElementById('selectAll');
            var checkboxes = document.querySelectorAll('.student-checkbox');
            var processBtn = document.getElementById('processBtn');

            function updateButtonVisibility() {
                var anyChecked = Array.prototype.some.call(checkboxes, cb => cb.checked && !cb.disabled);
                processBtn.style.display = anyChecked ? 'inline-block' : 'none';
            }

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    checkboxes.forEach(cb => {
                        if (!cb.disabled) cb.checked = selectAll.checked;
                    });
                    updateButtonVisibility();
                });
            }
            checkboxes.forEach(cb => cb.addEventListener('change', updateButtonVisibility));
            updateButtonVisibility();

            // Bulk pass → show modal
            processBtn.addEventListener('click', function() {
                document.getElementById('modalMode').value = 'bulk';
                document.getElementById('modalPassword').value = '';
                document.getElementById('passwordError').classList.add('hidden');
                document.getElementById('passwordModal').classList.remove('hidden');
            });

            // Individual pass/unpass → show modal
            document.querySelectorAll('.pass-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    document.getElementById('modalMode').value = 'individual';
                    document.getElementById('pendingReqId').value = btn.getAttribute('data-id');
                    document.getElementById('pendingReqUrl').value = btn.getAttribute('data-url');
                    document.getElementById('modalPassword').value = '';
                    document.getElementById('passwordError').classList.add('hidden');
                    document.getElementById('passwordModal').classList.remove('hidden');
                });
            });

            // Cancel modal
            document.getElementById('cancelModalBtn').addEventListener('click', () => {
                document.getElementById('passwordModal').classList.add('hidden');
            });

            // Submit confirm
            document.getElementById('passwordConfirmForm').addEventListener('submit', function(e) {
                e.preventDefault();
                var mode = document.getElementById('modalMode').value;
                var password = document.getElementById('modalPassword').value;

                if (mode === 'bulk') {
                    document.getElementById('bulkPasswordField').value = password;
                    document.getElementById('enrollmentForm').submit();

                } else if (mode === 'individual') {
                    var url = document.getElementById('pendingReqUrl').value;
                    var requirementId = document.getElementById('pendingReqId').value;

                    fetch(url, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                password: password
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                document.getElementById('passwordModal').classList.add('hidden');
                                var btn = document.querySelector('.pass-btn[data-id="' + requirementId +
                                    '"]');
                                if (btn) {
                                    if (data.is_passed) {
                                        btn.textContent = 'Passed!';
                                        btn.classList.remove('bg-green-600', 'hover:bg-green-700');
                                        btn.classList.add('bg-gray-400', 'hover:bg-red-500');
                                    } else {
                                        btn.textContent = 'Not Passed';
                                        btn.classList.remove('bg-gray-400', 'hover:bg-red-500');
                                        btn.classList.add('bg-green-600', 'hover:bg-green-700');
                                    }
                                }
                            } else if (data.msg === 'invalid_password') {
                                var errorEl = document.getElementById('passwordError');
                                errorEl.textContent = 'Incorrect password';
                                errorEl.classList.remove('hidden');
                            } else {
                                var errorEl = document.getElementById('passwordError');
                                errorEl.textContent = 'Something went wrong.';
                                errorEl.classList.remove('hidden');
                            }
                        })
                        .catch(() => {
                            var errorEl = document.getElementById('passwordError');
                            errorEl.textContent = 'Something went wrong.';
                            errorEl.classList.remove('hidden');
                        });
                }
            });
        });
    </script>
@endsection
