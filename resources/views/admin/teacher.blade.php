@extends('layouts.app')

@section('content')
    <div class="container mx-auto mt-8">
        <!-- Progress Bar Container -->
        <div id="uploadProgressBar" class="w-full bg-gray-200 rounded h-4 mb-2 hidden">
            <div id="uploadProgressBarValue" class="bg-green-500 h-4 rounded transition-all duration-200" style="width: 0%">
            </div>
            <div id="uploadProgressText" class="absolute right-2 top-0 text-green-800 text-xs font-semibold"></div>
        </div>
        <!-- Page Header -->
        <div class="mb-4">
            <h1 class="text-2xl font-bold text-gray-800">All Teachers</h1>
            <p class="text-gray-600">Manage teacher records, import lists, or add new faculty members.</p>
        </div>

        <!-- Actions + Total Teachers -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4">
            <!-- Left side: Total Teachers -->
            <div>
                <p class="text-gray-600 text-sm font-medium">
                    Total Teachers: <span class="font-bold">{{ $teachers->total() }}</span>
                </p>
            </div>

            <!-- Right side: Action Buttons + Search -->
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <!-- Add Teacher -->
                <button onclick="openAddTeacherModal()"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg shadow-sm
                            hover:bg-blue-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-1 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" />
                        </svg>
                        Add Teacher
                </button>

                <!-- Add Teacher Modal -->
                <div id="add-teacher-modal" 
                    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-transparent/30 backdrop-blur-sm"
                    onclick="closeAddTeacherModal(event)">
                    
                    <!-- Modal Content (stop propagation so inside clicks don't close modal) -->
                    <div class="bg-white/60 backdrop-blur-md rounded-xl shadow-2xl max-w-2xl w-full p-6 relative animate-fadeIn overflow-y-auto max-h-[90vh]"
                        onclick="event.stopPropagation()">

                        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Add Teacher</h1>

                        <form action="{{ route('admin.teachers.store') }}" method="POST" class="space-y-5">
                            @csrf

                            {{-- Employee Code --}}
                            <div>
                                <label class="block mb-1 font-medium text-gray-700">
                                    Employee Code:
                                    <span class="text-xs text-gray-500 block">Required, alphanumeric, max 25 characters.</span>
                                </label>
                                <input type="text" name="empcode" value="{{ old('empcode') }}" required
                                    pattern="^[a-zA-Z0-9]{1,25}$" maxlength="25"
                                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            {{-- First Name --}}
                            <div>
                                <label class="block mb-1 font-medium text-gray-700">First Name:</label>
                                <input type="text" name="fname" value="{{ old('fname') }}" required minlength="2"
                                    maxlength="50" pattern="^[\p{L}\s.\-ñÑ]+$"
                                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            {{-- Middle Name --}}
                            <div>
                                <label class="block mb-1 font-medium text-gray-700">Middle Name (optional):</label>
                                <input type="text" name="mname" value="{{ old('mname') }}" minlength="2" maxlength="50"
                                    pattern="^[\p{L}\s.\-ñÑ]+$"
                                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            {{-- Last Name --}}
                            <div>
                                <label class="block mb-1 font-medium text-gray-700">Last Name:</label>
                                <input type="text" name="lname" value="{{ old('lname') }}" required minlength="2"
                                    maxlength="50" pattern="^[\p{L}\s.\-ñÑ]+$"
                                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            {{-- Suffix --}}
                            <div>
                                <label class="block mb-1 font-medium text-gray-700">Suffix:</label>
                                <select name="suf"
                                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="" selected>-- None --</option>
                                    <option value="Jr." {{ old('suf') == 'Jr.' ? 'selected' : '' }}>Jr.</option>
                                    <option value="Sr." {{ old('suf') == 'Sr.' ? 'selected' : '' }}>Sr.</option>
                                    <option value="III" {{ old('suf') == 'III' ? 'selected' : '' }}>III</option>
                                    <option value="IV" {{ old('suf') == 'IV' ? 'selected' : '' }}>IV</option>
                                </select>
                            </div>

                            {{-- Specialization --}}
                            <div>
                                <label class="block mb-1 font-medium text-gray-700">Specialization:</label>
                                <input type="text" name="specialization" value="{{ old('specialization') }}" maxlength="100"
                                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="e.g., Mathematics, English, Science">
                            </div>

                            {{-- Track Assignment --}}
                            <!-- <div>
                                <label class="block mb-1 font-medium text-gray-700">Track Assignment:</label>
                                <select name="track_id" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">-- None --</option>
                                    @foreach(\App\Models\Track::all() as $track)
                                        <option value="{{ $track->id }}" {{ old('track_id') == $track->id ? 'selected' : '' }}>
                                            {{ $track->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div> -->

                            {{-- Cluster Assignment --}}
                            <div>
                                <label class="block mb-1 font-medium text-gray-700">Cluster Assignment:</label>
                                <select name="cluster_id" class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">-- None --</option>
                                    @foreach($clusters as $cluster)
                                        <option value="{{ $cluster->id }}" {{ old('cluster_id') == $cluster->id ? 'selected' : '' }}>
                                            {{ $cluster->name }} ({{ $cluster->track->name ?? 'No Track' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Email --}}
                            <div>
                                <label class="block mb-1 font-medium text-gray-700">Email:</label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            {{-- Password --}}
                            <div>
                                <label class="block mb-1 font-medium text-gray-700">
                                    Password:
                                    <span class="text-xs text-gray-500 block">Required, min 8 characters.</span>
                                </label>
                                <div class="relative">
                                    <input type="password" id="teacher_password" name="password" required minlength="8"
                                        class="w-full px-4 py-2 pr-12 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <button type="button" onclick="toggleTeacherPassword('teacher_password', 'teacherPasswordToggle')"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                        <svg id="teacherPasswordToggle" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Confirm Password --}}
                            <div>
                                <label class="block mb-1 font-medium text-gray-700">Confirm Password:</label>
                                <div class="relative">
                                    <input type="password" id="teacher_password_confirmation" name="password_confirmation" required
                                        class="w-full px-4 py-2 pr-12 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <button type="button" onclick="toggleTeacherPassword('teacher_password_confirmation', 'teacherConfirmToggle')"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                        <svg id="teacherConfirmToggle" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="flex justify-end gap-4 pt-4">
                                <button type="button" onclick="closeAddTeacherModal()"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-6 rounded shadow">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded shadow">
                                    Save Teacher
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Import Teachers -->
                <button onclick="document.getElementById('import-form').classList.toggle('hidden')"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-gray-700 text-white text-sm font-medium rounded-lg shadow-sm
                        hover:bg-gray-800 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-1 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                        <path d="M3 3a1 1 0 011-1h12a1 1 0 011 1v8a1 1 0 11-2 0V4H5v12h5a1 1 0 110 2H4a1 1 0 01-1-1V3zm11.293 9.293a1 1 0 011.414 0L19 15.586V13a1 1 0 112 0v5a1 1 0 01-1 1h-5a1 1 0 110-2h2.586l-3.293-3.293a1 1 0 010-1.414z"/>
                    </svg>
                    Import Teachers
                </button>

                <!-- Settings Button -->
                <!-- <a href="{{ route('admin.employees.settings') }}" title="Settings"
                            class="p-2 rounded-full bg-gray-200 hover:bg-gray-300 border border-gray-300 transition focus:outline-none flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11.25 4.5l.25-2a1 1 0 011.003-1h.494a1 1 0 011 1l.254 2A7.501 7.501 0 0120.5 12a7.49 7.49 0 01-1.999 5.113l1.429 1.428a1 1 0 010 1.414l-.347.347a1 1 0 01-1.414 0l-1.428-1.429A7.501 7.501 0 0112 20.5a7.49 7.49 0 01-5.113-1.999l-1.428 1.429a1 1 0 01-1.414 0l-.347-.347a1 1 0 010-1.414l1.429-1.428A7.501 7.501 0 013.5 12a7.49 7.49 0 011.999-5.113l-1.429-1.428a1 1 0 010-1.414l.347-.347a1 1 0 011.414 0l1.428 1.429A7.501 7.501 0 0112 3.5a7.49 7.49 0 015.113 1.999l1.428-1.429a1 1 0 011.414 0l.347.347a1 1 0 010 1.414l-1.429 1.428A7.501 7.501 0 0120.5 12z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </a> -->

                <!-- Search and Filters -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3 w-full sm:w-auto">
                    <form method="GET" action="{{ route('admin.teachers.index') }}" class="flex flex-col sm:flex-row gap-2">
                        <!-- Search Input -->
                        <div class="relative flex-1 sm:flex-none">
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                <i class="bi bi-search text-gray-400 text-sm"></i>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search teachers..." 
                                class="w-full sm:w-64 pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 placeholder-gray-400" />
                        </div>
                        
                        <!-- Track Filter -->
                        <!-- <div class="relative">
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                <i class="bi bi-compass text-gray-400 text-xs"></i>
                            </div>
                            <select name="track_id" class="pl-9 pr-8 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all appearance-none" onchange="this.form.submit()">
                                <option value="">All Tracks</option>
                                @foreach($tracks as $track)
                                    <option value="{{ $track->id }}" {{ request('track_id') == $track->id ? 'selected' : '' }}>{{ $track->name }}</option>
                                @endforeach
                            </select>
                            <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                <i class="bi bi-chevron-down text-gray-400 text-xs"></i>
                            </div>
                        </div> -->
                        
                        <!-- Cluster Filter -->
                        <div class="relative">
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                <i class="bi bi-building text-gray-400 text-xs"></i>
                            </div>
                            <select name="cluster_id" class="pl-9 pr-8 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all appearance-none" onchange="this.form.submit()">
                                <option value="">All Clusters</option>
                                @foreach($clusters as $cluster)
                                    <option value="{{ $cluster->id }}" {{ request('cluster_id') == $cluster->id ? 'selected' : '' }}>{{ $cluster->name }}</option>
                                @endforeach
                            </select>
                            <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                                <i class="bi bi-chevron-down text-gray-400 text-xs"></i>
                            </div>
                        </div>
                        
                        <!-- Clear Filters Button -->
                        @if(request('search') || request('track_id') || request('cluster_id'))
                            <a href="{{ route('admin.teachers.index') }}" class="px-3 py-2 bg-red-50 text-red-600 border border-red-200 rounded-lg text-sm hover:bg-red-100 transition-all flex items-center gap-1">
                                <i class="bi bi-x-circle text-xs"></i>
                                Clear
                            </a>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded">
                <!-- Table head & body here -->
            </table>
        </div>

        {{-- Display any session messages --}}

        {{-- Hidden Import Form --}}
        <div id="import-form" class="mb-6 p-4 bg-gray-50 rounded shadow border border-gray-200 hidden">
            <form action="{{ route('admin.teachers.import.submit') }}" method="POST" enctype="multipart/form-data"
                onsubmit="return startUpload(event)">
                @csrf
                <div class="flex flex-col
                        sm:flex-row sm:space-x-4 items-center">
                    <input type="file" name="file" accept=".xlsx,.csv,.xls" required
                        class="mb-2 sm:mb-0 border border-gray-300 rounded px-3 py-1 w-full sm:w-auto" />

                    <button type="submit" class="px-4 py-1 bg-green-600 text-white rounded hover:bg-green-700 transition">
                        Import
                    </button>

                    <button type="button" onclick="document.getElementById('import-form').classList.add('hidden')"
                        class="px-4 py-1 bg-gray-400 text-white rounded hover:bg-gray-500 transition">
                        Cancel
                    </button>

                    <a href="{{ asset('templates/teacher_import_template.xlsx') }}" download
                        class="px-4 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                        Download Template
                    </a>

                    <button type="button" onclick="openModal()"
                        class="px-4 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
                        Guidelines
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-2">Only .xlsx, .xls, or .csv files are accepted.</p>
            </form>
        </div>

        <!-- Guidelines Modal -->
        <div id="guidelines-modal" class="fixed inset-0 z-50 flex items-center justify-center transition duration-200"
            style="display: none;">
            <!-- translucent overlay: very light/dimmed + optional blur effect -->
            <div class="absolute inset-0 bg-gray-200 bg-opacity-60 backdrop-blur-sm transition-opacity"
                onclick="closeModal()" tabindex="-1" aria-hidden="true">
            </div>
            <!-- modal dialog -->
            <div class="relative bg-white rounded-lg shadow-2xl max-w-md w-full z-10 animate-fadeIn">
                <button onclick="closeModal()"
                    class="absolute right-2 top-2 text-gray-400 hover:text-gray-700 text-2xl font-bold focus:outline-none"
                    aria-label="Close modal">&times;
                </button>
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-3 text-gray-900">Guidelines for Importing Teachers</h3>
                    <ul class="list-disc pl-5 text-gray-700 text-base mb-6 space-y-1">
                        <li>Only <span class="font-semibold text-black">.xlsx, .xls, or .csv</span> files are accepted.</li>
                        <li>Download and use the provided template for best results.</li>
                        <li>Do not remove or change the header row (first row).</li>
                        <li>
                            <span class="font-semibold text-black">Required columns:</span>
                            <span class="font-mono">employee_code, first_name, middle_name, last_name, suffix, email</span>
                        </li>
                        <li>Each row should represent one teacher.</li>
                        <li>Double check your data before importing.</li>
                    </ul>
                    <div class="flex justify-end">
                        <button onclick="closeModal()"
                            class="px-4 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto bg-white shadow-md rounded-lg p-4">
            {{-- Search + Filter bar --}}
            <table class="min-w-full divide-y divide-gray-200 rounded-lg">
                @php
                    // Helper for sort
                    function sort_url_teacher($column)
                    {
                        $direction = request('sort') === $column && request('direction') === 'asc' ? 'desc' : 'asc';
                        return request()->fullUrlWithQuery(['sort' => $column, 'direction' => $direction]);
                    }
                    function sort_icon_teacher($column)
                    {
                        if (request('sort') !== $column) {
                            return '';
                        }
                        return request('direction') === 'asc'
                            ? '<span class="ml-1">&#9650;</span>' // ▲
                            : '<span class="ml-1">&#9660;</span>'; // ▼
                    }
                @endphp
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                            User Name
                        </th>
                        <!-- <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                        Last Active
                                    </th> -->
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                            Date Added
                        </th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($teachers as $teacher)
                        @php
                            $key = strtolower(trim(($teacher->first_name ?? '') . ' ' . ($teacher->last_name ?? '') . ' ' . ($teacher->user->email ?? '') . ' ' . ($teacher->employee_code ?? '')));
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors duration-150" data-teacher-row data-key="{{ $key }}">
                            <!-- User -->
                            <td class="px-4 py-3 text-sm text-gray-700">
                                <div class="font-medium">{{ $teacher->first_name }} {{ $teacher->last_name }}
                                    {{ $teacher->suffix }}
                                </div>
                                <div class="text-gray-500 text-xs">Employee Code: {{ $teacher->employee_code }}</div>
                                <div class="text-gray-500 text-xs">Email: {{ optional($teacher->user)->email }}</div>
                                @if($teacher->specialization)
                                    <div class="text-blue-600 text-xs font-medium">Specialization: {{ $teacher->specialization }}</div>
                                @endif
                                @if($teacher->track)
                                    <div class="text-green-600 text-xs font-medium">Track: {{ $teacher->track->name }}</div>
                                @endif
                                @if($teacher->cluster)
                                    <div class="text-purple-600 text-xs font-medium">Cluster: {{ $teacher->cluster->name }}</div>
                                @endif
                            </td>

                            <!-- Last Active -->
                            <!-- <td class="px-4 py-3 text-sm text-gray-600">
                                                {{ $teacher->last_active ? $teacher->last_active->diffForHumans() : 'Never' }}
                                            </td> -->

                            <!-- Date Added -->
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $teacher->created_at->format('F j, Y') }}
                            </td>

                            <!-- Settings -->
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-start space-x-3">
                                    <button type="button"
                                        class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-full transition-all duration-200 flex items-center justify-center"
                                        onclick="openResetPasswordModal({{ $teacher->id }}, '{{ $teacher->first_name }} {{ $teacher->last_name }}')"
                                        title="Reset Password">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </button>

                                <!-- Reset Password Modal -->
                                            <div id="reset-password-modal"
                                                class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm">
                                                <div class="bg-white/90 rounded-xl shadow-2xl w-full max-w-sm p-6 text-center animate-fadeIn relative">
                                                    <!-- Close Button -->
                                                    <button onclick="closeResetPasswordModal()"
                                                        class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>

                                                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Reset Password</h2>

                                                    <p class="text-gray-600 text-sm mb-4">
                                                        Enter a new password for <span id="resetTeacherName" class="font-semibold"></span>.
                                                    </p>

                                            <form id="resetPasswordForm" method="POST" action="{{ route('admin.teachers.reset-password') }}">
                                                        @csrf
                                                        <input type="hidden" name="teacher_id" id="resetTeacherId">
                                                        
                                                        <div class="mb-3 text-left">
                                                            <label for="new_password" class="block text-sm font-semibold mb-1">New Password</label>
                                                            <input type="password" name="new_password" id="new_password" required minlength="8"
                                                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                        </div>

                                                        <div class="mb-4 text-left">
                                                            <label for="confirm_password" class="block text-sm font-semibold mb-1">Confirm Password</label>
                                                            <input type="password" name="new_password_confirmation" id="confirm_password" required minlength="8"
                                                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                            <p id="resetPasswordError" class="text-red-600 text-sm mt-1 hidden">Passwords do not match.</p>
                                                        </div>

                                                        <div class="flex justify-end gap-3">
                                                            <button type="button" onclick="closeResetPasswordModal()"
                                                                class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 text-gray-800 transition">
                                                                Cancel
                                                            </button>
                                                            <button type="submit"
                                                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                                                                Confirm
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                    <button type="button"
                                        class="p-2 text-green-600 hover:text-green-800 hover:bg-green-50 rounded-full transition-all duration-200 flex items-center justify-center"
                                        onclick="openEditTeacherModal({{ $teacher->id }})"
                                        title="Edit Teacher">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536M9 11l3 3L4 21H1v-3l8-8z" />
                                        </svg>
                                    </button>

                                 <!-- Edit Teacher Modal -->
                                            <div id="edit-teacher-modal-{{ $teacher->id }}"
                                                class="hidden fixed inset-0 z-50 flex items-center justify-center bg-transparent/30 backdrop-blur-sm">
                                                <div
                                                    class="bg-white/60 backdrop-blur-md rounded-xl shadow-2xl max-w-2xl w-full p-6 relative animate-fadeIn overflow-y-auto max-h-[90vh]">

                                                    <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Edit Teacher
                                                    </h1>

                                                    {{-- Error Messages --}}
                                                    @if ($errors->any())
                                                        <div
                                                            class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-5">
                                                            <strong class="font-bold">Whoops!</strong>
                                                            <ul class="mt-2 list-disc px-6">
                                                                @foreach ($errors->all() as $error)
                                                                    <li class="text-red-700">{{ $error }}</li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif

                                                    <form action="{{ route('admin.teachers.update', $teacher) }}" method="POST"
                                                        class="space-y-4">
                                                        @csrf
                                                        @method('PUT')

                                                        <!-- Employee Code -->
                                                        <div>
                                                            <label class="block font-medium mb-1">Employee Code</label>
                                                            <input type="text" value="{{ $teacher->employee_code }}" readonly
                                                                class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100 text-gray-500"
                                                                tabindex="-1">
                                                            <span class="text-xs text-gray-500">Employee code cannot be
                                                                changed.</span>
                                                        </div>

                                                        <!-- First Name -->
                                                        <div>
                                                            <label class="block font-medium mb-1">First Name <span
                                                                    class="text-red-500">*</span></label>
                                                            <input type="text" name="fname"
                                                                value="{{ old('fname', $teacher->first_name) }}"
                                                                class="w-full border border-gray-300 rounded px-3 py-2 @error('fname') border-red-500 @enderror"
                                                                required pattern="^[\p{L}\s.\-ñÑ]+$" minlength="2"
                                                                maxlength="50">
                                                        </div>

                                                        <!-- Middle Name -->
                                                        <div>
                                                            <label class="block font-medium mb-1">Middle Name</label>
                                                            <input type="text" name="mname"
                                                                value="{{ old('mname', $teacher->middle_name) }}"
                                                                class="w-full border border-gray-300 rounded px-3 py-2 @error('mname') border-red-500 @enderror"
                                                                pattern="^[\p{L}\s.\-ñÑ]+$" minlength="2" maxlength="50">
                                                        </div>

                                                        <!-- Last Name -->
                                                        <div>
                                                            <label class="block font-medium mb-1">Last Name <span
                                                                    class="text-red-500">*</span></label>
                                                            <input type="text" name="lname"
                                                                value="{{ old('lname', $teacher->last_name) }}"
                                                                class="w-full border border-gray-300 rounded px-3 py-2 @error('lname') border-red-500 @enderror"
                                                                required pattern="^[\p{L}\s.\-ñÑ]+$" minlength="2"
                                                                maxlength="50">
                                                        </div>

                                                        <!-- Suffix -->
                                                        <div>
                                                            <label class="block font-medium mb-1">Suffix</label>
                                                            <select name="suf"
                                                                class="w-full border border-gray-300 rounded px-3 py-2 @error('suf') border-red-500 @enderror">
                                                                <option value="" {{ old('suf', $teacher->suffix) == '' ? 'selected' : '' }}>None</option>
                                                                <option value="Jr." {{ old('suf', $teacher->suffix) == 'Jr.' ? 'selected' : '' }}>Jr.</option>
                                                                <option value="Sr." {{ old('suf', $teacher->suffix) == 'Sr.' ? 'selected' : '' }}>Sr.</option>
                                                                <option value="III" {{ old('suf', $teacher->suffix) == 'III' ? 'selected' : '' }}>III</option>
                                                                <option value="IV" {{ old('suf', $teacher->suffix) == 'IV' ? 'selected' : '' }}>IV</option>
                                                            </select>
                                                        </div>

                                                        <!-- Specialization -->
                                                        <div>
                                                            <label class="block font-medium mb-1">Specialization</label>
                                                            <input type="text" name="specialization" value="{{ old('specialization', $teacher->specialization) }}"
                                                                class="w-full border border-gray-300 rounded px-3 py-2 @error('specialization') border-red-500 @enderror"
                                                                maxlength="100" placeholder="e.g., Mathematics, English, Science">
                                                        </div>

                                                        <!-- Track Assignment -->
                                                        <!-- <div>
                                                            <label class="block font-medium mb-1">Track Assignment</label>
                                                            <select name="track_id" class="w-full border border-gray-300 rounded px-3 py-2 @error('track_id') border-red-500 @enderror">
                                                                <option value="" {{ old('track_id', $teacher->track_id) == '' ? 'selected' : '' }}>-- None --</option>
                                                                @foreach(\App\Models\Track::all() as $track)
                                                                    <option value="{{ $track->id }}" {{ old('track_id', $teacher->track_id) == $track->id ? 'selected' : '' }}>
                                                                        {{ $track->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div> -->

                                                        <!-- Cluster Assignment -->
                                                        <div>
                                                            <label class="block font-medium mb-1">Cluster Assignment</label>
                                                            <select name="cluster_id" class="w-full border border-gray-300 rounded px-3 py-2 @error('cluster_id') border-red-500 @enderror">
                                                                <option value="" {{ old('cluster_id', $teacher->cluster_id) == '' ? 'selected' : '' }}>-- None --</option>
                                                                @foreach($clusters as $cluster)
                                                                    <option value="{{ $cluster->id }}" {{ old('cluster_id', $teacher->cluster_id) == $cluster->id ? 'selected' : '' }}>
                                                                        {{ $cluster->name }} ({{ $cluster->track->name ?? 'No Track' }})
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <!-- Email -->
                                                        <div>
                                                            <label class="block font-medium mb-1">Email</label>
                                                            <input type="email" value="{{ $teacher->user->email }}" readonly
                                                                class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100 text-gray-500 cursor-not-allowed"
                                                                tabindex="-1">
                                                        </div>

                                                        <!-- Buttons -->
                                                       <div class="flex justify-end gap-4 pt-4">
                                                            <button type="button" onclick="closeEditTeacherModal({{ $teacher->id }})"
                                                                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-6 rounded shadow-md">
                                                                                Cancel
                                                                            </button>

                                                            <button type="submit"
                                                                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded shadow-md">
                                                                Update Teacher
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                    <button type="button"
                                        class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-full transition-all duration-200 flex items-center justify-center"
                                        onclick="openDeleteModal({{ $teacher->id }}, '{{ $teacher->first_name }} {{ $teacher->last_name }}')"
                                        title="Delete Teacher">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-400 text-sm italic">
                                @if(!empty($search))
                                    No teachers found for "<strong>{{ $search }}</strong>".
                                @else
                                    No teachers available.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="mt-4 flex justify-center">
                <nav class="inline-flex space-x-2">
                    @php
                        $perPageWindow = 5; // Show 5 pages at a time
                        $totalPages = $teachers->lastPage();
                        $current = $teachers->currentPage();

                        // Calculate start and end page of the current window
                        $start = floor(($current - 1) / $perPageWindow) * $perPageWindow + 1;
                        $end = min($start + $perPageWindow - 1, $totalPages);
                    @endphp

                    {{-- Previous button --}}
                    @if($teachers->currentPage() > 1)
                        <a href="{{ $teachers->previousPageUrl() }}"
                            class="px-3 py-1 rounded-md text-sm font-medium bg-gray-200 text-gray-700 hover:bg-gray-300 transition">
                            Prev
                        </a>
                    @endif

                    {{-- Page numbers --}}
                    @for ($page = $start; $page <= $end; $page++)
                        <a href="{{ $teachers->url($page) }}"
                            class="px-3 py-1 rounded-md text-sm font-medium {{ $teachers->currentPage() == $page ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300 transition' }}">
                            {{ $page }}
                        </a>
                    @endfor

                    {{-- Next button --}}
                    @if($teachers->currentPage() < $totalPages)
                        <a href="{{ $teachers->nextPageUrl() }}"
                            class="px-3 py-1 rounded-md text-sm font-medium bg-gray-200 text-gray-700 hover:bg-gray-300 transition">
                            Next
                        </a>
                    @endif
                </nav>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="delete-modal"
            class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm">
            <div
                class="bg-white/80 backdrop-blur-md rounded-xl shadow-2xl w-full max-w-sm p-6 text-center animate-fadeIn relative">
                <!-- Close Button -->
                <button onclick="closeDeleteModal()" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="flex flex-col items-center space-y-4">
                    <!-- Icon -->
                    <div class="bg-red-100 p-3 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-red-600" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <!-- Title -->
                    <h2 class="text-lg font-semibold text-gray-800">Delete Teacher</h2>

                    <!-- Message -->
                    <p class="text-gray-600 text-sm" id="deleteMessage">
                        Are you sure you want to delete this teacher? This action cannot be undone.
                    </p>

                    <!-- Action Buttons -->
                    <div class="flex justify-center gap-4 mt-4">
                        <button onclick="closeDeleteModal()"
                            class="px-4 py-2 rounded-md bg-gray-300 text-gray-700 hover:bg-gray-400 transition">
                            Cancel
                        </button>
                        <form id="deleteForm" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-4 py-2 rounded-md bg-red-600 text-white hover:bg-red-700 shadow transition">
                                Yes, Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Script -->
        <script>
            function openModal() {
                document.getElementById('guidelines-modal').style.display = 'flex';
            }

            function closeModal() {
                document.getElementById('guidelines-modal').style.display = 'none';
            }

            function startUpload(event) {
                event.preventDefault();
                var form = event.target;
                var formData = new FormData(form);

                // Show bar
                var bar = document.getElementById('uploadProgressBar');
                var barValue = document.getElementById('uploadProgressBarValue');
                var barText = document.getElementById('uploadProgressText');
                bar.classList.remove('hidden');
                barValue.style.width = '0%';
                barText.textContent = 'Uploading 0%';

                var xhr = new XMLHttpRequest();
                xhr.open('POST', form.action, true);

                xhr.upload.onprogress = function (e) {
                    if (e.lengthComputable) {
                        var percent = Math.round((e.loaded / e.total) * 100);
                        barValue.style.width = percent + '%';
                        barText.textContent = 'Uploading ' + percent + '%';
                    }
                };

                xhr.onload = function () {
                    if (xhr.status === 200) {
                        barValue.style.width = '100%';
                        barText.textContent = 'Processing...';

                        try {
                            const response = JSON.parse(xhr.responseText);
                            let message = `<div class="mt-2 p-3 rounded bg-green-100 text-green-800 text-sm">`;
                            message += `<strong>${response.message}</strong><br>`;
                            message += `✅ Successfully imported: <b>${response.success_count}</b> rows<br>`;
                            message += `❌ Failed to import: <b>${response.failed_count}</b> rows<br>`;
                            if (response.error_file) {
                                message +=
                                    `<a href="${response.error_file}" class="underline text-blue-600" download>Download failed rows</a>`;
                            }
                            message += `</div>`;
                            document.getElementById('uploadProgressText').innerHTML = message;
                        } catch (e) {
                            // This happens when the response is not valid JSON
                            console.log(xhr.responseText); // Log for debugging
                            barText.textContent = 'Import completed, but failed to parse response.';
                        }
                        setTimeout(function () {
                            bar.classList.add('hidden');
                            barValue.style.width = '0%';
                            barText.textContent = '';
                            form.reset();
                        }, 4000);
                    } else {
                        barValue.style.background = 'red';
                        barText.textContent = 'Upload failed';
                        setTimeout(function () {
                            bar.classList.add('hidden');
                            barValue.style.width = '0%';
                            barText.textContent = '';
                        }, 4000);
                    }
                };

                xhr.onerror = function () {
                    barValue.style.background = 'red';
                    barText.textContent = 'Connection error';
                    setTimeout(function () {
                        bar.classList.add('hidden');
                        barValue.style.width = '0%';
                        barText.textContent = '';
                    }, 4000);
                };

                xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('input[name="_token"]').value);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest'); // <-- CRITICAL FIX

                xhr.send(formData);

                return false; // Prevent normal form submit
            }

            function toggleDropdown(id, event) {
                const dropdown = document.getElementById(`dropdown-${id}`);
                const rect = event.currentTarget.getBoundingClientRect();

                dropdown.style.top = rect.bottom + "px";   // align below button
                dropdown.style.left = rect.right - dropdown.offsetWidth + "px"; // right-align
                dropdown.classList.toggle('hidden');
            }


            // Close dropdown if clicked outside
            document.addEventListener('click', function (event) {
                document.querySelectorAll('[id^="dropdown-"]').forEach(dropdown => {
                    const button = dropdown.previousElementSibling;
                    if (!dropdown.contains(event.target) && !button.contains(event.target)) {
                        dropdown.classList.add('hidden');
                    }
                });
            });

            let searchTimeout;
            function autoSubmit(form) {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => form.submit(), 500); // 500ms debounce
            }

            function openAddTeacherModal() {
                document.getElementById('add-teacher-modal').classList.remove('hidden');
            }

            function closeAddTeacherModal() {
                document.getElementById('add-teacher-modal').classList.add('hidden');
            }

            // Optional: Close modal on clicking outside
            document.getElementById('add-teacher-modal').addEventListener('click', function (e) {
                if (e.target === this) {
                    closeAddTeacherModal();
                }
            });


            function openEditTeacherModal(id) {
                document.getElementById(`edit-teacher-modal-${id}`).classList.remove('hidden');
            }

            function closeEditTeacherModal(id) {
                document.getElementById(`edit-teacher-modal-${id}`).classList.add('hidden');
            }
            document.addEventListener('click', function (e) {
                if (e.target.classList.contains('backdrop-blur-sm')) {
                    e.target.classList.add('hidden');
                }
            });

            // Delete Modal Logic
            function openDeleteModal(teacherId, teacherName) {
                const modal = document.getElementById('delete-modal');
                const form = document.getElementById('deleteForm');
                const message = document.getElementById('deleteMessage');

                // Update message with teacher’s name
                message.textContent = `Are you sure you want to delete ${teacherName}? This action cannot be undone.`;

                // Update form action dynamically
                form.action = `/admin/teachers/${teacherId}`;

                modal.classList.remove('hidden');
            }

            function closeDeleteModal() {
                document.getElementById('delete-modal').classList.add('hidden');
            }

            // Optional: close on backdrop click
            document.getElementById('delete-modal').addEventListener('click', function (e) {
                if (e.target === this) closeDeleteModal();
            });

            // Open reset modal
        function openResetPasswordModal(id, name) {
            document.getElementById('reset-password-modal').classList.remove('hidden');
            document.getElementById('resetTeacherName').innerText = name;
            document.getElementById('resetTeacherId').value = id;
            document.getElementById('resetPasswordError').classList.add('hidden');
            document.getElementById('new_password').value = '';
            document.getElementById('confirm_password').value = '';
        }

        // Close reset modal
        function closeResetPasswordModal() {
            document.getElementById('reset-password-modal').classList.add('hidden');
        }

        // Password match validation
        document.getElementById('confirm_password').addEventListener('input', () => {
            const pass = document.getElementById('new_password').value;
            const confirm = document.getElementById('confirm_password').value;
            const error = document.getElementById('resetPasswordError');

            if (pass && confirm && pass !== confirm) {
                error.classList.remove('hidden');
            } else {
                error.classList.add('hidden');
            }
        });

        // AJAX form submit for password reset
        document.getElementById('resetPasswordForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            const newPass = document.getElementById('new_password').value;
            const confirm = document.getElementById('confirm_password').value;

            if (newPass !== confirm) {
                document.getElementById('resetPasswordError').classList.remove('hidden');
                return;
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const result = await response.json();
                if (response.ok) {
                    closeResetPasswordModal();
                    alert(`Password successfully reset for ${document.getElementById('resetTeacherName').innerText}.`);
                } else {
                    alert(result.message || 'Error resetting password.');
                }
            } catch (error) {
                console.error(error);
                alert('An error occurred. Please try again.');
            }
        });

            function closeAddTeacherModal(event = null) {
                if (!event || event.target === document.getElementById('add-teacher-modal')) {
                    document.getElementById('add-teacher-modal').classList.add('hidden');
                }
            }

            function toggleTeacherPassword(inputId, iconId) {
                const input = document.getElementById(inputId);
                const icon = document.getElementById(iconId);
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.innerHTML = `
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                    `;
                } else {
                    input.type = 'password';
                    icon.innerHTML = `
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    `;
                }
            }
        </script>

        <!-- Optional fade-in animation for modal -->
        <style>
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
                animation: fadeIn 0.2s ease;
            }
        </style>

        <script>
            document.addEventListener('alpine:init', () => {
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        showToast(@json($error), 'error');
                    @endforeach
                @endif

                @if (session('error'))
                    showToast(@json(session('error')), 'error');
                @endif

                @if (session('success'))
                    showToast(@json(session('success')), 'success');
                @endif

                @if (session('error_file'))
                    showToast(
                        `<div>Some entries failed to import.<br><a href='{{ session('error_file') }}' class='underline text-white font-semibold' download>Download failed rows</a></div>`,
                        'error'
                    );
                @endif
                });
        </script>


@endsection