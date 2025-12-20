@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto mt-10 p-6 bg-white shadow-lg rounded-lg">
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Add Teacher</h1>

        {{-- Error messages --}}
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

        <form action="{{ route('admin.teachers.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Employee Code:
                    <span class="text-xs text-gray-500 block">
                        Required, alphanumeric, max 25 characters.
                    </span>
                </label>
                <input type="text" name="empcode" value="{{ old('empcode') }}" required pattern="^[a-zA-Z0-9]{1,25}$"
                    maxlength="25"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Letters and numbers only, max 25 characters">
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    First Name:
                    <span class="text-xs text-gray-500 block">
                        Required, 2-50 letters (letters, space, hyphen, dot, and enye allowed).
                    </span>
                </label>
                <input type="text" name="fname" value="{{ old('fname') }}" required minlength="2" maxlength="50"
                    pattern="^[\p{L}\s.\-ñÑ]+$"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Letters only, including hyphen, dot, space, or enye">
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Middle Name:
                    <span class="text-xs text-gray-500 block">
                        Optional, 2-50 letters (letters, space, hyphen, dot, and enye allowed).
                    </span>
                </label>
                <input type="text" name="mname" value="{{ old('mname') }}" minlength="2" maxlength="50"
                    pattern="^[\p{L}\s.\-ñÑ]+$"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Letters only, including hyphen, dot, space, or enye">
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Last Name:
                    <span class="text-xs text-gray-500 block">
                        Required, 2-50 letters (letters, space, hyphen, dot, and enye allowed).
                    </span>
                </label>
                <input type="text" name="lname" value="{{ old('lname') }}" required minlength="2" maxlength="50"
                    pattern="^[\p{L}\s.\-ñÑ]+$"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Letters only, including hyphen, dot, space, or enye">
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Suffix:
                    <span class="text-xs text-gray-500 block">
                        Optional, letters only, max 10 characters.
                    </span>
                </label>
                <input type="text" name="suf" value="{{ old('suf') }}" maxlength="10" pattern="^[\p{L}\s]+$"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Letters only">
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Specialization:
                    <span class="text-xs text-gray-500 block">
                        Optional, subject area or field of expertise.
                    </span>
                </label>
                <input type="text" name="specialization" value="{{ old('specialization') }}" maxlength="100"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="e.g., Mathematics, English, Science">
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Track Assignment:
                    <span class="text-xs text-gray-500 block">
                        Optional, assign teacher to a specific track.
                    </span>
                </label>
                <select name="track_id" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- None --</option>
                    <option value="1" {{ old('track_id') == '1' ? 'selected' : '' }}>Academic Track</option>
                    <option value="2" {{ old('track_id') == '2' ? 'selected' : '' }}>Technical-Professional Track (TechPro)</option>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Cluster Assignment:
                    <span class="text-xs text-gray-500 block">
                        Optional, assign teacher to a specific cluster.
                    </span>
                </label>
                <select name="cluster_id" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- None --</option>
                    @if(isset($clusters) && $clusters->count() > 0)
                        @foreach($clusters as $cluster)
                            <option value="{{ $cluster->id }}" {{ old('cluster_id') == $cluster->id ? 'selected' : '' }}>
                                {{ $cluster->name }} @if($cluster->track) ({{ $cluster->track->name }}) @endif
                            </option>
                        @endforeach
                    @else
                        <option value="" disabled>No clusters available</option>
                    @endif
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Email:
                    <span class="text-xs text-gray-500 block">
                        Required, must end with <b>@gmail.com</b>
                    </span>
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    pattern="^[a-zA-Z0-9._%+-]+@gmail\.com$"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Email must end with @gmail.com">
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Password:
                    <span class="text-xs text-gray-500 block">
                        Default: <strong>Teacher123</strong> (can be changed later)
                    </span>
                </label>
                <input type="password" name="password" value="Teacher123" minlength="8"
                    pattern="^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50"
                    title="Minimum 8 characters, at least one letter and one number">
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Confirm Password:
                </label>
                <input type="password" name="password_confirmation" value="Teacher123"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
            </div>

           <div class="flex justify-center space-x-4">
                <a href="{{ route('admin.teachers.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-6 rounded shadow-md inline-block">
                    ← Back
                </a>

                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded shadow-md">
                    Save Teacher
                </button>
            </div>
        </form>
    </div>
@endsection
