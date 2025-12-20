@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto mt-10 bg-white shadow rounded p-8">
        <h1 class="text-2xl font-bold mb-6">Create Cluster</h1>

        <form method="POST" action="{{ route('admin.clusters.store') }}">
            @csrf

            <div class="mb-5">
                <label for="name" class="block font-medium mb-1">Cluster Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                    class="w-full border rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('name') border-red-500 @enderror"
                    required>
                @error('name')
                    <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-5">
                <label for="track_id" class="block font-medium mb-1">Track</label>
                <select id="track_id" name="track_id"
                    class="w-full border rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('track_id') border-red-500 @enderror">
                    <option value="">-- Select Track --</option>
                    @foreach ($tracks as $track)
                        <option value="{{ $track->id }}" {{ old('track_id') == $track->id ? 'selected' : '' }}>
                            {{ $track->name }}
                        </option>
                    @endforeach
                </select>
                @error('track_id')
                    <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-5">
                <label for="academic_year_id" class="block font-medium mb-1">Academic Year</label>
                <select id="academic_year_id" name="academic_year_id"
                    class="w-full border rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('academic_year_id') border-red-500 @enderror"
                    required>
                    <option value="">-- Select Academic Year --</option>
                    @foreach ($academicYears as $year)
                        <option value="{{ $year->id }}"
                            {{ old('academic_year_id', optional($currentAcademicYear)->id) == $year->id ? 'selected' : '' }}>
                            {{ $year->year_label }}
                        </option>
                    @endforeach
                </select>
                @error('academic_year_id')
                    <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-5">
                <label for="is_active" class="block font-medium mb-1">Is Active</label>
                <select id="is_active" name="is_active"
                    class="w-full border rounded py-2 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('is_active') border-red-500 @enderror"
                    required>
                    <option value="1" {{ old('is_active') == '1' ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>No</option>
                </select>
                @error('is_active')
                    <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded">Create
                    Cluster</button>
                <a href="{{ route('admin.clusters.index') }}"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-900 font-semibold px-6 py-2 rounded">Back</a>
            </div>
        </form>
    </div>
@endsection
