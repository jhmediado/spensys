@extends('layouts.app')

@section('content')
    @php
        $isAdmin = request()->routeIs('admin.*');
        $routePrefix = $isAdmin ? 'admin.students.' : 'registrar.students.';
    @endphp

    <div class="max-w-3xl mx-auto mt-10 p-6 bg-white rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Add Student</h1>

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

        <form action="{{ route($routePrefix . 'store') }}" method="POST" class="space-y-5" id="student-form">
            @csrf

            {{-- Enrollment Number
            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Enrollment Number:
                    <span class="text-xs text-gray-500 block">Required, numbers only, up to 25 digits.</span>
                </label>
                <input type="text" name="enumber" value="{{ old('enumber') }}" required pattern="^\d{1,25}$"
                    maxlength="25"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Numbers only">
            </div> --}}

            {{-- LRN --}}
            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    LRN:
                    <span class="text-xs text-gray-500 block">Required, exactly 12 digits.</span>
                </label>
                <input type="text" name="lrn" value="{{ old('lrn') }}" required pattern="^\d{12}$" maxlength="12"
                    minlength="12"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="12 digits only">
            </div>

            {{-- First Name --}}
            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    First Name:
                    <span class="text-xs text-gray-500 block">Required, 2-50 letters (letters, space, hyphen, dot, and enye
                        allowed).</span>
                </label>
                <input type="text" name="fname" value="{{ old('fname') }}" required minlength="2" maxlength="50"
                    pattern="^[\p{L}\s.\-ñÑ]+$"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Letters only, including hyphen, dot, space, or enye">
            </div>
            {{-- Middle Name --}}
            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Middle Name:
                    <span class="text-xs text-gray-500 block">Optional, 2-50 letters (letters, space, hyphen, dot, and enye
                        allowed).</span>
                </label>
                <input type="text" name="mname" value="{{ old('mname') }}" minlength="2" maxlength="50"
                    pattern="^[\p{L}\s.\-ñÑ]+$"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Letters only, including hyphen, dot, space, or enye">
            </div>
            {{-- Last Name --}}
            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Last Name:
                    <span class="text-xs text-gray-500 block">Required, 2-50 letters (letters, space, hyphen, dot, and enye
                        allowed).</span>
                </label>
                <input type="text" name="lname" value="{{ old('lname') }}" required minlength="2" maxlength="50"
                    pattern="^[\p{L}\s.\-ñÑ]+$"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Letters only, including hyphen, dot, space, or enye">
            </div>
            {{-- Suffix --}}
            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Suffix:
                    <span class="text-xs text-gray-500 block">Optional, letters only, max 10 characters.</span>
                </label>
                <select name="suffix" id="suffix"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">-- None --</option>
                    <option value="Jr." {{ old('suffix') == 'Jr.' ? 'selected' : '' }}>Jr.</option>
                    <option value="Sr." {{ old('suffix') == 'Sr.' ? 'selected' : '' }}>Sr.</option>
                    <option value="II" {{ old('suffix') == 'II' ? 'selected' : '' }}>II</option>
                    <option value="III" {{ old('suffix') == 'III' ? 'selected' : '' }}>III</option>
                    <option value="IV" {{ old('suffix') == 'IV' ? 'selected' : '' }}>IV</option>
                    <option value="Other" {{ old('suffix') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            {{-- Sex --}}
            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Sex:
                    <span class="text-xs text-gray-500 block">Required, select sex.</span>
                </label>
                <select name="sex" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled {{ old('sex') ? '' : 'selected' }}>-- Select Sex --</option>
                    <option value="Male" {{ old('sex') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('sex') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            {{-- TRACK --}}
            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Track:
                    <span class="text-xs text-gray-500 block">Required, select a track.</span>
                </label>
                <select name="track_id" id="track_id" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled {{ old('track_id') ? '' : 'selected' }}>Select Track</option>
                    @foreach ($tracks as $track)
                        <option value="{{ $track->id }}" {{ old('track_id') == $track->id ? 'selected' : '' }}>
                            {{ $track->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- CLUSTER --}}
            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Cluster:
                    <span class="text-xs text-gray-500 block">Required, select a cluster.</span>
                </label>
                <select name="cluster_id" id="cluster_id" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled {{ old('cluster_id') ? '' : 'selected' }}>Select Cluster</option>
                    @foreach ($clusters as $cluster)
                        @php
                            // Only 2 tracks: clusters 1-4 => track 1, clusters 5-15 => track 2
                            $clusterTrackId = $cluster->id >= 1 && $cluster->id <= 4 ? 1 : 2;
                        @endphp
                        <option value="{{ $cluster->id }}" data-track="{{ $clusterTrackId }}"
                            {{ old('cluster_id') == $cluster->id ? 'selected' : '' }}>
                            {{ $cluster->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Grade Level:
                    <span class="text-xs text-gray-500 block">Required, select a grade level. e.g. 11 or 12.</span>
                </label>
                <select name="grade_level" required
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled {{ old('grade_level') ? '' : 'selected' }}>-- Select Grade Level --
                    </option>
                    <option value="11" {{ old('grade_level') == '11' ? 'selected' : '' }}>11</option>
                    <option value="12" {{ old('grade_level') == '12' ? 'selected' : '' }}>12</option>
                </select>
            </div>


            {{-- Email --}}
            <div>
                <label class="block mb-1 font-medium text-gray-700">
                    Email:
                    <span class="text-xs text-gray-500 block">Required, must end with <b>@gmail.com</b>.</span>
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    pattern="^[a-zA-Z0-9._%+-]+@gmail\.com$"
                    class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    title="Email must end with @gmail.com">
            </div>


            @php
                $prefix = $prefix ?? (auth()->user()->hasRole('admin') ? 'admin' : 'registrar');
            @endphp

            <div class="flex justify-center space-x-4">
                <a href="{{ route($prefix . '.students.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-6 rounded shadow">
                    ← Back
                </a>

                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded shadow">
                    Save Student
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const trackSelect = document.getElementById('track_id');
            const clusterSelect = document.getElementById('cluster_id');
            const initialTrack = "{{ old('track_id') }}";
            const initialCluster = "{{ old('cluster_id') }}";

            function filterClusters() {
                const selectedTrack = trackSelect.value;
                Array.from(clusterSelect.options).forEach(option => {
                    if (!option.value) return;
                    if (option.getAttribute('data-track') === selectedTrack) {
                        option.style.display = '';
                    } else {
                        option.style.display = 'none';
                    }
                });
                clusterSelect.selectedIndex = 0;
            }

            trackSelect.addEventListener('change', filterClusters);

            // On load
            if (initialTrack) {
                filterClusters();
                if (initialCluster) {
                    Array.from(clusterSelect.options).forEach((option, idx) => {
                        if (option.value === initialCluster && option.style.display !== "none") {
                            clusterSelect.selectedIndex = idx;
                        }
                    });
                }
            } else {
                Array.from(clusterSelect.options).forEach(option => {
                    if (!option.value) return;
                    option.style.display = 'none';
                });
                clusterSelect.selectedIndex = 0;
            }
        });
    </script>
@endsection
