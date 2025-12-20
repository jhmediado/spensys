@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Page Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">System Settings</h1>
                    <p class="text-gray-600">Configure academic periods, admission schedules, and system preferences</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-3 h-3 bg-blue-400 rounded-full"></div>
                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                    <div class="w-3 h-3 bg-purple-400 rounded-full"></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden" x-data="{ editing: false }" x-cloak>
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-6">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="bi bi-gear-fill text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">Configuration Panel</h2>
                            <p class="text-blue-100 text-sm">Manage academic settings and system preferences</p>
                        </div>
                    </div>
                    <button 
                        type="button" 
                        x-show="!editing" 
                        @click="editing = true"
                        class="inline-flex items-center px-4 py-2 bg-white/20 hover:bg-white/30 text-white text-sm font-medium rounded-lg transition-all duration-200 backdrop-blur-sm border border-white/20"
                    >
                        <i class="bi bi-pencil-square mr-2"></i>
                        Edit Settings
                    </button>
                </div>
            </div>

            <!-- Flash Messages -->
            <div class="p-6">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-400 rounded-r-lg">
                        <div class="flex items-center">
                            <i class="bi bi-check-circle-fill text-green-400 mr-3"></i>
                            <span class="text-green-800 font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-400 rounded-r-lg">
                        <div class="flex items-start">
                            <i class="bi bi-exclamation-triangle-fill text-red-400 mr-3 mt-0.5"></i>
                            <div>
                                <h4 class="text-red-800 font-medium mb-2">Please correct the following errors:</h4>
                                <ul class="text-red-700 text-sm space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li class="flex items-center">
                                            <i class="bi bi-dot text-red-400 mr-1"></i>
                                            {{ $error }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Settings Form -->
                <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
                    @csrf

                    <!-- Basic Configuration -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Room Count Card -->
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="bi bi-building text-blue-600"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Room Configuration</h3>
                                    <p class="text-sm text-gray-600">Total available rooms</p>
                                </div>
                            </div>
                            <input 
                                type="number" 
                                id="room_count" 
                                name="room_count"
                                value="{{ old('room_count', $settings->room_count) }}" 
                                min="0" 
                                x-bind:readonly="!editing"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                                :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'"
                                placeholder="Enter total room count"
                            >
                        </div>

                        <!-- Section Naming Template Card -->
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200" x-data="{ template: '{{ old('section_naming_template', $settings->section_naming_template) }}' }">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="bi bi-tag text-green-600"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Section Naming</h3>
                                    <p class="text-sm text-gray-600">Template for section names</p>
                                </div>
                            </div>
                            <input 
                                type="text" 
                                id="section_naming_template" 
                                name="section_naming_template" 
                                x-model="template" 
                                x-bind:readonly="!editing"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors mb-3"
                                :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'"
                                placeholder="Enter section naming template"
                            >
                            <div class="bg-white rounded-lg p-3 border border-gray-200 mb-3">
                                <p class="text-xs text-gray-600 mb-2">Available placeholders:</p>
                                <div class="flex flex-wrap gap-2">
                                    <code class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">{cluster}</code>
                                    <code class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">{number}</code>
                                    <code class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">{year}</code>
                                    <code class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">{grade}</code>
                                </div>
                            </div>
                            <div class="bg-blue-50 rounded-lg p-3 border border-blue-200">
                                <p class="text-sm text-blue-800 flex items-center">
                                    <i class="bi bi-eye mr-2"></i>
                                    Preview: 
                                    <span class="font-mono font-semibold ml-2"
                                        x-text="template
                                            .replace('{cluster}', 1)
                                            .replace('{number}', 1)
                                            .replace('{year}', {{ date('Y') }})
                                            .replace('{grade}', 11)">
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Admission Period Card -->
                    <div class="bg-gradient-to-br from-purple-50 to-indigo-50 rounded-xl p-6 border border-purple-200">
                        <div class="flex items-center mb-6">
                            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mr-4">
                                <i class="bi bi-calendar-range text-purple-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-900">Admission Period</h3>
                                <p class="text-sm text-gray-600">Configure enrollment timeline and deadlines</p>
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Admission Start</label>
                                <input type="datetime-local" name="admission_start"
                                    value="{{ old('admission_start', optional($settings->admission_start)->format('Y-m-d\TH:i')) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Admission End</label>
                                <input type="datetime-local" name="admission_end"
                                    value="{{ old('admission_end', optional($settings->admission_end)->format('Y-m-d\TH:i')) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-colors"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                        </div>
                    </div>

                    <!-- Academic Calendar Section -->
                    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                    <i class="bi bi-calendar3 text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-white">Academic Calendar</h3>
                                    <p class="text-indigo-100 text-sm">Configure semesters and quarters</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-6">

                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                <!-- Semester 1 Card -->
                                <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                                    <div class="flex items-center mb-4">
                                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="bi bi-1-circle-fill text-blue-600"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900">First Semester</h4>
                                            <p class="text-sm text-gray-600">Quarters 1 & 2</p>
                                        </div>
                                    </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-2">
                            <div>
                                <label class="block text-sm font-medium">Start Date</label>
                                <input type="date" name="sem1_start_date"
                                    value="{{ old('sem1_start_date', optional($academicYear)->sem1_start_date) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border rounded px-3 py-2"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">End Date</label>
                                <input type="date" name="sem1_end_date"
                                    value="{{ old('sem1_end_date', optional($academicYear)->sem1_end_date) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border rounded px-3 py-2"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                        </div>

                        <h5 class="mt-4 text-gray-600 font-semibold">Quarters inside Semester 1</h5>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-2">
                            <div>
                                <label class="block text-sm font-medium">Q1 Start</label>
                                <input type="date" name="q1_start"
                                    value="{{ old('q1_start', optional($settings->q1_start)->format('Y-m-d')) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border rounded px-3 py-2"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Q1 End</label>
                                <input type="date" name="q1_end"
                                    value="{{ old('q1_end', optional($settings->q1_end)->format('Y-m-d')) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border rounded px-3 py-2"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Q2 Start</label>
                                <input type="date" name="q2_start"
                                    value="{{ old('q2_start', optional($settings->q2_start)->format('Y-m-d')) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border rounded px-3 py-2"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Q2 End</label>
                                <input type="date" name="q2_end"
                                    value="{{ old('q2_end', optional($settings->q2_end)->format('Y-m-d')) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border rounded px-3 py-2"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                        </div>
                    </div>

                                <!-- Semester 2 Card -->
                                <div class="bg-green-50 border border-green-200 rounded-xl p-6">
                                    <div class="flex items-center mb-4">
                                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                            <i class="bi bi-2-circle-fill text-green-600"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900">Second Semester</h4>
                                            <p class="text-sm text-gray-600">Quarters 3 & 4</p>
                                        </div>
                                    </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-2">
                            <div>
                                <label class="block text-sm font-medium">Start Date</label>
                                <input type="date" name="sem2_start_date"
                                    value="{{ old('sem2_start_date', optional($academicYear)->sem2_start_date) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border rounded px-3 py-2"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">End Date</label>
                                <input type="date" name="sem2_end_date"
                                    value="{{ old('sem2_end_date', optional($academicYear)->sem2_end_date) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border rounded px-3 py-2"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                        </div>

                        <h5 class="mt-4 text-gray-600 font-semibold">Quarters inside Semester 2</h5>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-2">
                            <div>
                                <label class="block text-sm font-medium">Q3 Start</label>
                                <input type="date" name="q3_start"
                                    value="{{ old('q3_start', optional($settings->q3_start)->format('Y-m-d')) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border rounded px-3 py-2"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Q3 End</label>
                                <input type="date" name="q3_end"
                                    value="{{ old('q3_end', optional($settings->q3_end)->format('Y-m-d')) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border rounded px-3 py-2"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Q4 Start</label>
                                <input type="date" name="q4_start"
                                    value="{{ old('q4_start', optional($settings->q4_start)->format('Y-m-d')) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border rounded px-3 py-2"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Q4 End</label>
                                <input type="date" name="q4_end"
                                    value="{{ old('q4_end', optional($settings->q4_end)->format('Y-m-d')) }}"
                                    x-bind:readonly="!editing"
                                    class="w-full border rounded px-3 py-2"
                                    :class="editing ? 'bg-white' : 'bg-gray-100 cursor-not-allowed'">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- {{-- Confirm Password --}}
            <div x-show="editing" x-transition>
                <label for="password" class="block font-medium text-gray-700 mb-1">🔑 Confirm Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div> -->

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                        <button 
                            type="button" 
                            x-show="editing" 
                            @click="editing = false"
                            class="inline-flex items-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition-colors"
                        >
                            <i class="bi bi-x-lg mr-2"></i>
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            x-show="editing"
                            class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors shadow-sm hover:shadow-md"
                        >
                            <i class="bi bi-check-lg mr-2"></i>
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/alpinejs" defer></script>
@endsection
