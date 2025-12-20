@extends('layouts.app')

@section('content')
    @if (session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-2">{{ session('error') }}</div>
    @endif

    @if (session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-2">{{ session('success') }}</div>
    @endif

    @if (session('passwords'))
        <div id="flash-passwords" class="mb-4 bg-green-200 text-green-900 px-4 py-3 rounded relative">
            <button onclick="document.getElementById('flash-passwords').style.display='none'"
                class="absolute right-2 top-1 text-2xl font-bold text-green-800">&times;</button>
            <div class="font-bold mb-1">Password(s) updated:</div>
            <ul class="list-disc ml-6">
                @foreach (session('passwords') as $info)
                    <li>
                        <span class="font-bold">{{ $info['employee']->employee_code }}</span>
                        ({{ $info['employee']->first_name }} {{ $info['employee']->last_name }})
                        :
                        <span class="font-mono bg-white border px-2 py-1 rounded">{{ $info['new_password'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="container mx-auto mt-8">

        <!-- Search Form -->
        <form method="GET" action="{{ route('admin.employees.settings') }}" class="mb-6 flex items-center space-x-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or code..."
                class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-200" />
            <button type="submit" class="bg-blue-700 text-white px-3 py-2 rounded">Search</button>
            @if (request('search'))
                <a href="{{ route('admin.employees.settings') }}" class="text-sm underline ml-2">Clear</a>
            @endif
        </form>

        <form id="resetPassForm" method="POST" action="{{ route('admin.employees.settings.reset-password') }}">
            @csrf
            <div class="mb-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">Teacher Password Settings</h1>
                <div>
                    <button type="submit" id="multiResetBtn"
                        class="hidden px-4 py-2 bg-green-700 text-white rounded hover:bg-green-800 transition mr-2">
                        Regenerate Password(s)
                    </button>
                </div>
            </div>
            <div class="overflow-x-auto rounded-lg shadow">
                <table class="min-w-full bg-white border border-gray-300 divide-y divide-gray-300">
                    <thead class="bg-gray-100 sticky-header">
                        <tr>
                            <th class="py-2 px-3 border border-gray-300"><input type="checkbox" id="selectAll" /></th>
                            <th class="py-2 px-3 border border-gray-300">Employee Code</th>
                            <th class="py-2 px-3 border border-gray-300">First Name</th>
                            <th class="py-2 px-3 border border-gray-300">Middle Name</th>
                            <th class="py-2 px-3 border border-gray-300">Last Name</th>
                            <th class="py-2 px-3 border border-gray-300">Suffix</th>
                            <th class="py-2 px-3 border border-gray-300">Role</th>
                            <th class="py-2 px-3 border border-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($employees as $employee)
                            <tr>
                                <td class="py-2 px-3 border border-gray-300 text-center">
                                    <input type="checkbox" name="employees[]" value="{{ $employee->id }}"
                                        class="selectSingle" />
                                </td>
                                <td class="py-2 px-3 border border-gray-300">{{ $employee->employee_code }}</td>
                                <td class="py-2 px-3 border border-gray-300">{{ $employee->first_name }}</td>
                                <td class="py-2 px-3 border border-gray-300">{{ $employee->middle_name }}</td>
                                <td class="py-2 px-3 border border-gray-300">{{ $employee->last_name }}</td>
                                <td class="py-2 px-3 border border-gray-300">{{ $employee->suffix }}</td>
                                <td class="py-2 px-3 border border-gray-300" id="role-form-{{ $employee->id }}"></td>
                                <td class="py-2 px-3 border border-gray-300 text-center">
                                    <button type="button"
                                        class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 resetSingleBtn"
                                        data-employee-id="{{ $employee->id }}"
                                        data-employee-name="{{ $employee->first_name . ' ' . $employee->last_name }}">
                                        Reset Password
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-6 text-center text-gray-500">No employees found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>

        <!-- PAGINATION LINKS WORK PERFECTLY NOW! -->
        <div class="mt-4 flex justify-end">
            {{ $employees->links('pagination::tailwind') }}
        </div>

        {{-- Render each role update form OUTSIDE the bulk reset form --}}
        @foreach ($employees as $employee)
            <form method="POST" action="{{ route('admin.employees.settings.update-role', $employee->id) }}"
                class="absolute" id="real-role-form-{{ $employee->id }}" style="display:none">
                @csrf
                @method('PUT')
                <select name="role_id" class="px-2 py-1 border rounded role-select"
                    data-current-role="{{ isset($employee->user) ? $employee->user->role_id : '' }}"
                    data-employee-id="{{ $employee->id }}">
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}"
                            {{ isset($employee->user) && $employee->user->role_id == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                <button type="button"
                    class="px-3 py-1 rounded text-white transition update-role-btn bg-blue-700 hover:bg-blue-800"
                    data-employee-id="{{ $employee->id }}" disabled>
                    Update
                </button>
            </form>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    var td = document.getElementById('role-form-{{ $employee->id }}');
                    var form = document.getElementById('real-role-form-{{ $employee->id }}');
                    if (td && form) {
                        td.appendChild(form);
                        form.style.display = '';
                        form.classList.remove('absolute');
                    }
                });
            </script>
        @endforeach

        {{-- Single reset password form - modal --}}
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
    </div>

    <style>
        .sticky-header th {
            position: sticky;
            top: 0;
            background: #f3f4f6;
            z-index: 10;
        }

        .ellipsis {
            max-width: 140px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>

    <script>
        document.getElementById('selectAll') && document.getElementById('selectAll').addEventListener('change', function() {
            const checks = document.querySelectorAll('.selectSingle');
            checks.forEach(el => {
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
                    showSingleResetModal(checked[0].value, checked[0].closest('tr')
                        .querySelector('td:nth-child(3)').textContent.trim() +
                        ' ' +
                        checked[0].closest('tr').querySelector('td:nth-child(5)').textContent.trim()
                    );
                    return false;
                }
            };
        }

        document.querySelectorAll('.resetSingleBtn').forEach(btn => {
            btn.addEventListener('click', function() {
                showSingleResetModal(this.dataset.employeeId, this.dataset.employeeName);
            });
        });

        function showSingleResetModal(id, name) {
            document.getElementById('singleResetModal').classList.remove('hidden');
            document.getElementById('resetModalContent').innerHTML =
                `<form method="POST" action="{{ route('admin.employees.settings.reset-password') }}" class="space-y-4">
    @csrf
    <input type="hidden" name="employees[]" value="${id}">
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.role-select').forEach(function(select) {
                const employeeId = select.dataset.employeeId;
                const button = document.querySelector('.update-role-btn[data-employee-id="' + employeeId +
                    '"]');
                const currentRole = select.dataset.currentRole;

                function updateBtnState() {
                    if (select.value === currentRole) {
                        button.disabled = true;
                        button.classList.remove('bg-blue-700', 'hover:bg-blue-800', 'cursor-pointer',
                            'text-white');
                        button.classList.add('bg-gray-400', 'text-gray-200', 'cursor-not-allowed');
                    } else {
                        button.disabled = false;
                        button.classList.remove('bg-gray-400', 'text-gray-200', 'cursor-not-allowed');
                        button.classList.add('bg-blue-700', 'hover:bg-blue-800', 'cursor-pointer',
                            'text-white');
                    }
                }
                select.addEventListener('change', updateBtnState);
                updateBtnState();

                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    showRoleUpdateModal(employeeId, select.value, select);
                });
            });
        });

        function showRoleUpdateModal(employeeId, newRoleId, selectElem) {
            if (document.getElementById('verifyRoleModal')) document.getElementById('verifyRoleModal').remove();
            const modal = document.createElement('div');
            modal.id = "verifyRoleModal";
            modal.className =
                "fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50";
            modal.innerHTML = `
<div class="bg-white rounded shadow-lg max-w-xs p-5 relative">
    <button class="absolute right-3 top-2 text-gray-500 hover:text-gray-800" onclick="document.getElementById('verifyRoleModal').remove()">×</button>
    <form id="submitRoleUpdateForm" autocomplete="off">
        <div class="mb-3">
            <label class="font-bold">Confirmation Required</label>
            <div class="text-sm mb-1">To update the role, please enter your account password for verification:</div>
            <input type="password" name="user_password" class="border rounded w-full px-2 py-1 mt-1" required autocomplete="current-password" />
        </div>
        <div class="flex justify-end gap-2">
            <button type="button" onclick="document.getElementById('verifyRoleModal').remove()" 
                class="px-3 py-1 bg-gray-400 text-white rounded">Cancel</button>
            <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded">Confirm</button>
        </div>
    </form>
</div>
`;
            document.body.appendChild(modal);

            document.getElementById("submitRoleUpdateForm").addEventListener('submit', function(e) {
                e.preventDefault();
                let password = e.target.user_password.value;
                let form = document.getElementById('real-role-form-' + employeeId);

                let passwordInput = form.querySelector('input[name="user_password"]');
                if (passwordInput) {
                    passwordInput.value = password;
                } else {
                    passwordInput = document.createElement('input');
                    passwordInput.type = 'hidden';
                    passwordInput.name = 'user_password';
                    passwordInput.value = password;
                    form.appendChild(passwordInput);
                }
                form.querySelector('select[name="role_id"]').value = newRoleId;
                document.getElementById('verifyRoleModal').remove();
                form.submit();
            });
        }
    </script>
@endsection
