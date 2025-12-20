@extends('layouts.app')
@section('content')
    <div class="container mx-auto py-10 px-4 max-w-auto">

        <h1 class="text-3xl font-extrabold tracking-tight text-gray-800 mb-8 flex items-center">
            <svg class="w-8 h-8 mr-2 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M4 19V6a1 1 0 0 1 1-1h2M6 5h7a1 1 0 0 1 1 1v13M6 5v2a1 1 0 0 0 1 1h7"></path>
            </svg>
            Academic Years <span class="ml-2 text-base font-light text-gray-500">(K12 SHS)</span>
        </h1>

        {{-- Success/Error Feedback --}}
        @if (session('success'))
            <div class="mb-4 bg-green-100 border-l-4 border-green-700 text-green-900 px-5 py-3 rounded shadow">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 bg-red-100 border-l-4 border-red-700 text-red-900 px-5 py-3 rounded shadow">
                {{ session('error') }}
            </div>
        @endif

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded shadow-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Add Academic Year Form --}}
        <div class="mb-10">
            <div class="p-6 bg-white rounded-xl shadow border border-blue-100">
                <h2 class="text-xl font-semibold mb-3 text-blue-700">Add Academic Year</h2>
                <form method="POST" action="{{ route('admin.academicyear.store') }}"
                    class="grid md:grid-cols-6 gap-3 items-end">
                    @csrf
                    <div class="flex flex-col">
                        <label for="year_label" class="text-xs font-medium text-gray-700 mb-1">Year Label</label>
                        <input type="text" name="year_label" id="year_label" placeholder="e.g. 2024-2025"
                            value="{{ old('year_label') }}"
                            class="border-gray-300 rounded px-2 py-1 focus:ring-2 focus:ring-blue-300" required>
                    </div>
                    <div class="flex flex-col">
                        <label for="sem1_start_date" class="text-xs font-medium text-gray-700 mb-1">Sem 1 Start</label>
                        <input type="date" name="sem1_start_date" id="sem1_start_date"
                            value="{{ old('sem1_start_date') }}"
                            class="border-gray-300 rounded px-2 py-1 focus:ring-2 focus:ring-blue-300" required>
                    </div>
                    <div class="flex flex-col">
                        <label for="sem1_end_date" class="text-xs font-medium text-gray-700 mb-1">Sem 1 End</label>
                        <input type="date" name="sem1_end_date" id="sem1_end_date" value="{{ old('sem1_end_date') }}"
                            class="border-gray-300 rounded px-2 py-1 focus:ring-2 focus:ring-blue-300" required>
                    </div>
                    <div class="flex flex-col">
                        <label for="sem2_start_date" class="text-xs font-medium text-gray-700 mb-1">Sem 2 Start</label>
                        <input type="date" name="sem2_start_date" id="sem2_start_date"
                            value="{{ old('sem2_start_date') }}"
                            class="border-gray-300 rounded px-2 py-1 focus:ring-2 focus:ring-blue-300" required>
                    </div>
                    <div class="flex flex-col">
                        <label for="sem2_end_date" class="text-xs font-medium text-gray-700 mb-1">Sem 2 End</label>
                        <input type="date" name="sem2_end_date" id="sem2_end_date" value="{{ old('sem2_end_date') }}"
                            class="border-gray-300 rounded px-2 py-1 focus:ring-2 focus:ring-blue-300" required>
                    </div>
                    <button
                        class="bg-blue-600 text-white rounded-lg px-4 py-2 h-10 hover:bg-blue-700 font-semibold transition"
                        type="submit">Add</button>
                </form>
            </div>
        </div>

        {{-- Academic Years Table --}}
        <div class="overflow-x-auto rounded-xl shadow border border-gray-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="sticky top-0 bg-gray-50 z-10">
                    <tr>
                        <th class="px-3 py-3 text-left font-semibold">Year</th>
                        <th class="px-3 py-3 font-semibold">Sem 1 Start</th>
                        <th class="px-3 py-3 font-semibold">Sem 1 End</th>
                        <th class="px-3 py-3 font-semibold">Sem 2 Start</th>
                        <th class="px-3 py-3 font-semibold">Sem 2 End</th>
                        <th class="px-3 py-3 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($years as $year)
                        <tr class="border-t hover:bg-blue-50 transition">
                            <form method="POST" action="{{ route('admin.academicyear.update', $year) }}">
                                @csrf @method('PUT')
                                <td class="px-3 py-2 font-medium">
                                    <input type="text" name="year_label" value="{{ $year->year_label }}"
                                        class="border-gray-300 rounded px-2 py-1 w-28 focus:ring-blue-300 focus:ring-2 text-sm"
                                        required>
                                </td>
                                <td class="px-3 py-2">
                                    <input type="date" name="sem1_start_date" value="{{ $year->sem1_start_date }}"
                                        class="border-gray-300 rounded px-2 py-1 w-36 focus:ring-blue-300 focus:ring-2"
                                        required>
                                </td>
                                <td class="px-3 py-2">
                                    <input type="date" name="sem1_end_date" value="{{ $year->sem1_end_date }}"
                                        class="border-gray-300 rounded px-2 py-1 w-36 focus:ring-blue-300 focus:ring-2"
                                        required>
                                </td>
                                <td class="px-3 py-2">
                                    <input type="date" name="sem2_start_date" value="{{ $year->sem2_start_date }}"
                                        class="border-gray-300 rounded px-2 py-1 w-36 focus:ring-blue-300 focus:ring-2"
                                        required>
                                </td>
                                <td class="px-3 py-2">
                                    <input type="date" name="sem2_end_date" value="{{ $year->sem2_end_date }}"
                                        class="border-gray-300 rounded px-2 py-1 w-36 focus:ring-blue-300 focus:ring-2"
                                        required>
                                </td>
                                <td class="px-3 py-2 text-right flex gap-2 justify-end">
                                    <button type="submit" title="Save"
                                        class="bg-green-500 hover:bg-green-600 text-white rounded px-3 py-1 font-semibold hover:shadow transition flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Save
                                    </button>
                            </form>
                            <form method="POST" action="{{ route('admin.academicyear.destroy', $year) }}"
                                onsubmit="return confirm('Delete this academic year?');">
                                @csrf @method('DELETE')
                                <button type="submit" title="Delete"
                                    class="bg-red-500 hover:bg-red-600 text-white rounded px-3 py-1 font-semibold hover:shadow transition flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                    Delete
                                </button>
                            </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-gray-600">No academic years found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-xs text-gray-400 mt-6">Tip: Edit in-table and press <span
                class="font-mono bg-gray-200 px-1 rounded">Save</span>. Delete only if you are sure.</div>
    </div>
@endsection
