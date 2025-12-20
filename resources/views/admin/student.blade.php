@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <div class="flex items-center mb-2">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <strong>Please fix the following errors:</strong>
            </div>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">All Students</h1>
        <p class="text-gray-600">Manage student records, import lists, or add new students.</p>
    </div>

    <!-- Stats and Actions -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <!-- Stats -->
            <div class="flex items-center gap-6">
                <div class="text-sm text-gray-600">
                    Total Students: <span class="font-semibold text-gray-900">{{ $students->total() }}</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap items-center gap-3">
                <button onclick="openAddStudentModal()" 
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Add Student
                </button>

                <a href="{{ route('admin.students.archived') }}" 
                    class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8l6 6 6-6"></path>
                    </svg>
                    View Archived
                </a>

                <a href="{{ route('admin.students.exportPdff') }}" 
                    class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Export PDF
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mt-6">
            <form method="GET" class="space-y-3">
                <!-- First Row: Search -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                            <i class="bi bi-search text-gray-400 text-sm"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search students..." 
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 placeholder-gray-400" />
                    </div>
                    @if(request('search') || request('grade_level') || request('track_id') || request('cluster_id') || request('sex'))
                        <a href="{{ route('admin.students.index') }}" class="px-4 py-2 bg-red-50 text-red-600 border border-red-200 rounded-lg text-sm hover:bg-red-100 transition-all flex items-center gap-2 whitespace-nowrap">
                            <i class="bi bi-x-circle text-xs"></i>
                            Clear Filters
                        </a>
                    @endif
                </div>
                
                <!-- Second Row: Filter Dropdowns -->
                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-3">

                    
                    <!-- Grade Level -->
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 z-10">
                            <i class="bi bi-mortarboard text-gray-400 text-xs"></i>
                        </div>
                        <select name="grade_level" class="pl-9 pr-8 py-2 w-full border border-gray-200 rounded-lg text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all appearance-none" onchange="this.form.submit()">
                            <option value="">All Grades</option>
                            <option value="11" {{ request('grade_level') == 11 ? 'selected' : '' }}>Grade 11</option>
                            <option value="12" {{ request('grade_level') == 12 ? 'selected' : '' }}>Grade 12</option>
                        </select>
                        <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>
                    
                    <!-- Track Filter -->
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 z-10">
                            <i class="bi bi-compass text-gray-400 text-xs"></i>
                        </div>
                        <select name="track_id" class="pl-9 pr-8 py-2 w-full border border-gray-200 rounded-lg text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all appearance-none" onchange="this.form.submit()">
                            <option value="">All Tracks</option>
                            @foreach($tracks as $track)
                                <option value="{{ $track->id }}" {{ request('track_id') == $track->id ? 'selected' : '' }}>{{ $track->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>
                    
                    <!-- Cluster Filter -->
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 z-10">
                            <i class="bi bi-building text-gray-400 text-xs"></i>
                        </div>
                        <select name="cluster_id" class="pl-9 pr-8 py-2 w-full border border-gray-200 rounded-lg text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all appearance-none" onchange="this.form.submit()">
                            <option value="">All Clusters</option>
                            @foreach($clusters as $cluster)
                                <option value="{{ $cluster->id }}" {{ request('cluster_id') == $cluster->id ? 'selected' : '' }}>{{ $cluster->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>
                    
                    <!-- Gender Filter -->
                    <div class="relative">
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 z-10">
                            <i class="bi bi-gender-ambiguous text-gray-400 text-xs"></i>
                        </div>
                        <select name="sex" class="pl-9 pr-8 py-2 w-full border border-gray-200 rounded-lg text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all appearance-none" onchange="this.form.submit()">
                            <option value="">All Genders</option>
                            <option value="Male" {{ request('sex') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ request('sex') == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                        <div class="absolute right-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-400 text-xs"></i>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Students Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gender</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Age</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($students as $student)
                        <tr class="hover:bg-gray-50">
                            <!-- Student Info -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center text-white font-medium text-sm">
                                        {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }} {{ $student->suffix }}
                                        </div>
                                        <div class="text-sm text-gray-500">LRN: {{ $student->LRN }}</div>
                                        <div class="text-sm text-gray-500">{{ optional($student->user)->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Grade -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    Grade {{ $student->current_grade_level ?? '-' }}
                                </span>
                            </td>

                            <!-- Gender -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($student->sex == 'Male')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $student->sex }}
                                    </span>
                                @elseif($student->sex == 'Female')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-pink-100 text-pink-800">
                                        {{ $student->sex }}
                                    </span>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>

                            <!-- Age -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $student->age ?? '-' }}
                            </td>



                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <!-- View -->
                                    <a href="{{ route('admin.students.show', $student) }}" 
                                        class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-full transition-colors" 
                                        title="View Student">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>

                                    <!-- Download PDF -->
                                    <a href="{{ route('admin.students.pdf', $student) }}" 
                                        class="p-2 text-green-600 hover:text-green-800 hover:bg-green-50 rounded-full transition-colors" 
                                        title="Download PDF">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </a>

                                    <!-- Archive -->
                                    <button onclick="confirmArchive({{ $student->id }}, '{{ $student->first_name }} {{ $student->last_name }}')" 
                                        class="p-2 text-yellow-600 hover:text-yellow-800 hover:bg-yellow-50 rounded-full transition-colors" 
                                        title="Archive Student">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4a2 2 0 012-2h10a2 2 0 012 2v14l-5-2.5L9 18V4z"></path>
                                        </svg>
                                    </button>

                                    <!-- Delete -->
                                    <button onclick="confirmDelete({{ $student->id }}, '{{ $student->first_name }} {{ $student->last_name }}', {{ $student->is_passed ? 'true' : 'false' }})" 
                                        class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-full transition-colors" 
                                        title="Delete Student">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <p class="text-lg font-medium">No students found</p>
                                    <p class="text-sm">Get started by adding your first student.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($students->hasPages())
            <div class="bg-white px-6 py-4 border-t border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }} results
                    </div>
                    <div>
                        {{ $students->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Add Student Modal -->
    <div id="addStudentModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Add Student</h2>

                <form action="{{ route('admin.students.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- LRN -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">LRN</label>
                        <input type="text" name="lrn" value="{{ old('lrn') }}" required pattern="^\d{12}$" maxlength="12"
                            class="w-full border border-gray-300 rounded-md px-3 py-2"
                            placeholder="Enter 12-digit LRN">
                    </div>

                    <!-- Name Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                            <input type="text" name="fname" value="{{ old('fname') }}" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Middle Name (optional)</label>
                            <input type="text" name="mname" value="{{ old('mname') }}"
                                class="w-full border border-gray-300 rounded-md px-3 py-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                            <input type="text" name="lname" value="{{ old('lname') }}" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2">
                        </div>
                    </div>

                    <!-- Suffix -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Suffix (optional)</label>
                        <select name="suffix" class="w-full border border-gray-300 rounded-md px-3 py-2">
                            <option value="">Select a suffix (optional)</option>
                            <option value="Jr">Jr.</option>
                            <option value="Sr">Sr.</option>
                            <option value="III">III</option>
                            <option value="II">II</option>
                            <option value="IV">IV</option>
                        </select>
                    </div>

                    <!-- Sex & Grade -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Sex</label>
                            <select name="sex" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2">
                                <option value="">-- Select Sex --</option>
                                <option value="Male" {{ old('sex')=='Male'?'selected':'' }}>Male</option>
                                <option value="Female" {{ old('sex')=='Female'?'selected':'' }}>Female</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Grade Level</label>
                            <select name="grade_level" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2">
                                <option value="">-- Select Grade --</option>
                                <option value="11">Grade 11</option>
                                <option value="12">Grade 12</option>
                            </select>
                        </div>
                    </div>

                    <!-- Track & Cluster -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Track</label>
                            <select name="track_id" id="track_select" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2">
                                <option value="">-- Select Track --</option>
                                @foreach(App\Models\Track::all() as $track)
                                    <option value="{{ $track->id }}">{{ $track->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cluster</label>
                            <select name="cluster_id" id="cluster_select" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2">
                                <option value="">-- Select Cluster --</option>
                                @foreach($clusters as $cluster)
                                    <option value="{{ $cluster->id }}" data-track="{{ $cluster->track_id }}">
                                        {{ $cluster->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Date of Birth + Age -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                            <input type="date" name="date_of_birth" id="dob_input" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Age</label>
                            <input type="number" name="age" id="age_input" required min="1" max="100"
                                class="w-full border border-gray-300 rounded-md px-3 py-2">
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" required
                            class="w-full border border-gray-300 rounded-md px-3 py-2">
                    </div>

                    <!-- Password + Confirm -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <input type="password" name="password" required minlength="8"
                                class="w-full border border-gray-300 rounded-md px-3 py-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                            <input type="password" name="password_confirmation" required minlength="8"
                                class="w-full border border-gray-300 rounded-md px-3 py-2">
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end gap-3 pt-6">
                        <button type="button" onclick="closeAddStudentModal()"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md">
                            Cancel
                        </button>

                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Add Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openAddStudentModal() {
    document.getElementById('addStudentModal').classList.remove('hidden');
}

function closeAddStudentModal() {
    document.getElementById('addStudentModal').classList.add('hidden');
}

function confirmArchive(id, name) {
    if (confirm(`Are you sure you want to archive ${name}? This will move the student to archived list.`)) {
        try {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `{{ url('admin/students') }}/${id}/archive`;
            form.style.display = 'none';
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'PATCH';
            form.appendChild(methodInput);
            
            document.body.appendChild(form);
            form.submit();
            
        } catch (error) {
            console.error('Archive error:', error);
            alert('An error occurred while archiving the student. Please try again.');
        }
    }
}

function confirmDelete(id, name, isEnrolled = false) {
    const message = isEnrolled 
        ? `⚠️ WARNING: ${name} is officially enrolled!\n\nDeleting this student will remove all their enrollment data, grades, and records.\n\nAre you absolutely sure you want to proceed? This action cannot be undone.`
        : `Are you sure you want to delete ${name}? This action cannot be undone.`;
    
    if (confirm(message)) {
        try {
            // Show loading state
            const button = event.target.closest('button');
            const originalHTML = button.innerHTML;
            button.innerHTML = '<div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>';
            button.disabled = true;
            
            // Create form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `{{ url('admin/students') }}/${id}`;
            form.style.display = 'none';
            
            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            // Add method field
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            // Submit form
            document.body.appendChild(form);
            
            // Add timeout fallback
            setTimeout(() => {
                if (button.disabled) {
                    button.innerHTML = originalHTML;
                    button.disabled = false;
                    alert('Delete request timed out. Please try again.');
                }
            }, 10000);
            
            form.submit();
            
        } catch (error) {
            console.error('Delete error:', error);
            alert('An error occurred while deleting the student. Please try again.');
        }
    }
}

document.getElementById('dob_input').addEventListener('change', function () {
    const dob = new Date(this.value);
    const today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    const m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
    document.getElementById('age_input').value = age;
});

// Track → Cluster filtering
document.getElementById('track_select').addEventListener('change', function () {
    const trackId = this.value;
    const clusters = document.querySelectorAll('#cluster_select option');

    clusters.forEach(opt => {
        if (!opt.value) return;
        opt.style.display = (opt.dataset.track == trackId) ? 'block' : 'none';
    });

    document.getElementById('cluster_select').value = '';
});

// Close modal when clicking outside
document.getElementById('addStudentModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddStudentModal();
    }
});
</script>
@endsection