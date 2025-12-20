@extends('layouts.app')

@section('content')
    <div class="container mx-auto mt-8 max-w-lg">
        <h1 class="text-xl font-bold mb-4">Edit Teacher</h1>

        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-5">
                <strong class="font-bold">Whoops!</strong>
                <ul class="mt-2 list-disc px-6">
                    @foreach ($errors->all() as $error)
                        <li class="text-red-700">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.teachers.update', $teacher) }}" method="POST"
            class="space-y-4 bg-white p-6 rounded shadow">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium mb-1">Employee Code</label>
                <input type="text" value="{{ $teacher->employee_code }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100 text-gray-500" readonly
                    tabindex="-1">
                <span class="text-xs text-gray-500">Employee code cannot be changed.</span>
            </div>

            <div>
                <label class="block font-medium mb-1">First Name <span class="text-red-500">*</span></label>
                <input type="text" name="fname" value="{{ old('fname', $teacher->first_name) }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 @error('fname') border-red-500 @enderror"
                    required pattern="^[\p{L}\s.\-ñÑ]+$" minlength="2" maxlength="50"
                    title="Letters only, including hyphen, dot, space, or enye">
                <span class="text-xs text-gray-500">2-50 letters (letters, space, hyphen, dot, and enye allowed).</span>
                @error('fname')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block font-medium mb-1">Middle Name</label>
                <input type="text" name="mname" value="{{ old('mname', $teacher->middle_name) }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 @error('mname') border-red-500 @enderror"
                    pattern="^[\p{L}\s.\-ñÑ]+$" minlength="2" maxlength="50"
                    title="Letters only, including hyphen, dot, space, or enye">
                <span class="text-xs text-gray-500">Optional. 2-50 letters (letters, space, hyphen, dot, and enye
                    allowed).</span>
                @error('mname')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block font-medium mb-1">Last Name <span class="text-red-500">*</span></label>
                <input type="text" name="lname" value="{{ old('lname', $teacher->last_name) }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 @error('lname') border-red-500 @enderror"
                    required pattern="^[\p{L}\s.\-ñÑ]+$" minlength="2" maxlength="50"
                    title="Letters only, including hyphen, dot, space, or enye">
                <span class="text-xs text-gray-500">2-50 letters (letters, space, hyphen, dot, and enye allowed).</span>
                @error('lname')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block font-medium mb-1">Suffix</label>
                <input type="text" name="suf" value="{{ old('suf', $teacher->suffix) }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 @error('suf') border-red-500 @enderror"
                    pattern="^[\p{L}\s]+$" maxlength="10" title="Letters only">
                <span class="text-xs text-gray-500">Optional. Letters only, max 10 characters.</span>
                @error('suf')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block font-medium mb-1">Specialization</label>
                <input type="text" name="specialization" value="{{ old('specialization', $teacher->specialization) }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 @error('specialization') border-red-500 @enderror"
                    maxlength="100" placeholder="e.g., Mathematics, English, Science">
                <span class="text-xs text-gray-500">Optional. Subject area or field of expertise.</span>
                @error('specialization')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block font-medium mb-1">Track Assignment</label>
                <select name="track_id" class="w-full border border-gray-300 rounded px-3 py-2 @error('track_id') border-red-500 @enderror">
                    <option value="">-- None --</option>
                    <option value="1" {{ old('track_id', $teacher->track_id) == '1' ? 'selected' : '' }}>Academic Track</option>
                    <option value="2" {{ old('track_id', $teacher->track_id) == '2' ? 'selected' : '' }}>Technical-Professional Track (TechPro)</option>
                </select>
                <span class="text-xs text-gray-500">Optional. Assign teacher to a specific track.</span>
                @error('track_id')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block font-medium mb-1">Cluster Assignment</label>
                <select name="cluster_id" class="w-full border border-gray-300 rounded px-3 py-2 @error('cluster_id') border-red-500 @enderror">
                    <option value="">-- None --</option>
                    @if(isset($clusters) && $clusters->count() > 0)
                        @foreach($clusters as $cluster)
                            <option value="{{ $cluster->id }}" {{ old('cluster_id', $teacher->cluster_id) == $cluster->id ? 'selected' : '' }}>
                                {{ $cluster->name }} @if($cluster->track) ({{ $cluster->track->name }}) @endif
                            </option>
                        @endforeach
                    @else
                        <option value="" disabled>No clusters available</option>
                    @endif
                </select>
                <span class="text-xs text-gray-500">Optional. Assign teacher to a specific cluster.</span>
                @error('cluster_id')
                    <span class="text-red-600 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="block font-medium mb-1">Email</label>
                <input type="email" value="{{ $teacher->user->email }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100 text-gray-500 cursor-not-allowed"
                    readonly tabindex="-1">
                <span class="text-xs text-gray-500">Email cannot be changed.</span>
            </div>

            <div class="flex justify-end space-x-2">
                <a href="{{ route('admin.teachers.index') }}"
                    class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 text-gray-800">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white hover:bg-blue-700">Update
                    Teacher</button>
            </div>
        </form>
    </div>
@endsection
