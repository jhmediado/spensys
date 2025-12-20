@extends('layouts.app')

@section('content')
    <div class="container mx-auto mt-8">
        @if (session('passwords'))
            <div id="flash-passwords" class="mb-4 bg-green-200 text-green-900 px-4 py-3 rounded relative">
                <button onclick="document.getElementById('flash-passwords').style.display='none'"
                    class="absolute right-2 top-1 text-2xl font-bold text-green-800">&times;</button>
                <div class="font-bold mb-1">Password(s) updated:</div>
                <ul class="list-disc ml-6">
                    @foreach (session('passwords') as $info)
                        <li>
                            <span class="font-bold">{{ $info['student']->enrollment_number }}</span>
                            ({{ $info['student']->first_name }} {{ $info['student']->last_name }})
                            :
                            <span class="font-mono bg-white border px-2 py-1 rounded">{{ $info['new_password'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-4 flex flex-wrap gap-3 justify-between items-center">
            <!-- Search -->
            <form method="GET" action="" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by name, LRN, ENR, or cluster"
                    class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-200" />
                <button type="submit" class="bg-blue-700 text-white px-3 py-2 rounded">Search</button>
                @if (request('search'))
                    <a href="{{ route('admin.students.settings') }}" class="text-sm underline ml-2">Clear</a>
                @endif
                <!-- Keep per page on new search -->
                <input type="hidden" name="per_page" value="{{ request('per_page', $perPage ?? 10) }}" />
            </form>
            <!-- Items Per Page Selector -->
            <form method="GET" action="" class="flex items-center gap-2">
                @if (request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}" />
                @endif
                <label for="per_page" class="text-sm text-gray-700">Rows per page:</label>
                <select name="per_page" id="per_page" class="border rounded p-1" onchange="this.form.submit()">
                    @foreach ([10, 20, 50, 100] as $pp)
                        <option value="{{ $pp }}" @selected($pp == ($perPage ?? 10))>{{ $pp }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <form id="resetPassForm" method="POST" action="{{ route('admin.students.settings.reset-passwords') }}">
            @csrf
            <div class="mb-4 flex flex-wrap gap-4 justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">Student Password Settings</h1>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.students.index') }}"
                        class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 transition">
                        ← Back
                    </a>
                    <button type="submit" id="multiResetBtn"
                        class="hidden px-4 py-2 bg-green-700 text-white rounded hover:bg-green-800 transition">
                        Regenerate Password(s)
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto shadow border border-gray-300 rounded-lg">
                <table class="min-w-full bg-white border border-gray-300 rounded-lg shadow divide-y divide-gray-300">
                    <thead class="bg-gray-100 sticky-header">
                        <tr>
                            <th class="py-2 px-3 border border-gray-300 whitespace-nowrap text-center"><input
                                    type="checkbox" id="selectAll" /></th>
                            <th class="py-2 px-3 border border-gray-300 whitespace-nowrap">Enrollment #</th>
                            <th class="py-2 px-3 border border-gray-300 whitespace-nowrap">LRN</th>
                            <th class="py-2 px-3 border border-gray-300 whitespace-nowrap">First Name</th>
                            <th class="py-2 px-3 border border-gray-300 whitespace-nowrap">Middle Name</th>
                            <th class="py-2 px-3 border border-gray-300 whitespace-nowrap">Last Name</th>
                            <th class="py-2 px-3 border border-gray-300 whitespace-nowrap">Suffix</th>
                            <th class="py-2 px-3 border border-gray-300 whitespace-nowrap">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-300">
                        @forelse ($students as $student)
                            <tr class="hover:bg-gray-50">
                                <td class="py-2 px-3 border border-gray-300 text-center">
                                    <input type="checkbox" name="students[]" value="{{ $student->id }}"
                                        class="selectSingle" />
                                </td>
                                <td class="py-2 px-3 border border-gray-300">{{ $student->enrollment_number }}</td>
                                <td class="py-2 px-3 border border-gray-300">{{ $student->LRN }}</td>
                                <td class="py-2 px-3 border border-gray-300 ellipsis" title="{{ $student->first_name }}">
                                    {{ $student->first_name }}</td>
                                <td class="py-2 px-3 border border-gray-300 ellipsis" title="{{ $student->middle_name }}">
                                    {{ $student->middle_name }}</td>
                                <td class="py-2 px-3 border border-gray-300 ellipsis" title="{{ $student->last_name }}">
                                    {{ $student->last_name }}</td>
                                <td class="py-2 px-3 border border-gray-300 ellipsis" title="{{ $student->suffix }}">
                                    {{ $student->suffix }}</td>
                                <td class="py-2 px-3 border border-gray-300 text-center">
                                    <button type="button"
                                        class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 resetSingleBtn"
                                        data-student-id="{{ $student->id }}"
                                        data-student-name="{{ $student->first_name . ' ' . $student->last_name }}">
                                        Reset Password
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-5 text-center text-gray-400 border border-gray-300">No students
                                    found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination, below the table -->
            <div class="mt-4 flex justify-end">
                {{ $students->links('pagination::tailwind') }}
            </div>

            <!-- Single reset password form - modal -->
            <div id="singleResetModal"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden">
                <div class="relative bg-white rounded-lg shadow-2xl max-w-sm w-full p-6 animate-fadeIn">
                    <button onclick="closeSingleResetModal()"
                        class="absolute right-4 top-3 text-gray-500 hover:text-gray-700 text-2xl font-bold focus:outline-none"
                        aria-label="Close modal">&times;
                    </button>
                    <div id="resetModalContent"></div>
                </div>
            </div>
        </form>
    </div>

    <style>
        .sticky-header th {
            position: sticky;
            top: 0;
            background: #f3f4f6;
            z-index: 10;
        }

        .ellipsis {
            max-width: 130px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.25s ease;
        }
    </style>

    <script>
        document.getElementById('selectAll').addEventListener('change', function() {
            document.querySelectorAll('.selectSingle').forEach(el => {
                el.checked = this.checked;
            });
            updateMultiResetBtn();
        });
        document.querySelectorAll('.selectSingle').forEach(cb =>
            cb.addEventListener('change', updateMultiResetBtn)
        );

        function updateMultiResetBtn() {
            const checked = document.querySelectorAll('.selectSingle:checked');
            document.getElementById('multiResetBtn').classList.toggle('hidden', checked.length < 2);
            document.getElementById('resetPassForm').onsubmit = function(e) {
                if (checked.length == 1) {
                    e.preventDefault();
                    showSingleResetModal(checked[0].value, checked[0].closest('tr').querySelector('td:nth-child(4)')
                        .textContent.trim() + ' ' + checked[0].closest('tr').querySelector('td:nth-child(6)')
                        .textContent.trim());
                    return false;
                }
            };
        }

        document.querySelectorAll('.resetSingleBtn').forEach(btn => {
            btn.addEventListener('click', function() {
                showSingleResetModal(this.dataset.studentId, this.dataset.studentName);
            });
        });

        function showSingleResetModal(id, name) {
            document.getElementById('singleResetModal').classList.remove('hidden');
            document.getElementById('resetModalContent').innerHTML =
                `<form method="POST" action="{{ route('admin.students.settings.reset-passwords') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="students[]" value="${id}">
                <div>
                    <label for="custom_password" class="block font-bold mb-1">Set a new password for <span class="text-blue-700">${name}</span>:</label>
                    <input type="text" name="custom_password" class="border px-3 py-2 rounded w-full" placeholder="Enter new password" required />
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeSingleResetModal()" class="px-4 py-1 rounded bg-gray-400 text-white">Cancel</button>
                    <button type="submit" class="px-4 py-1 rounded bg-blue-700 text-white">Save</button>
                </div>
            </form>`;
        }

        function closeSingleResetModal() {
            document.getElementById('singleResetModal').classList.add('hidden');
            document.getElementById('resetModalContent').innerHTML = "";
        }

        updateMultiResetBtn();
    </script>
@endsection
