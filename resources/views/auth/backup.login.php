<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login | Nabua National High School</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-yellow-300 via-white to-blue-700">
    <div class="flex w-full max-w-5xl bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Left Panel -->
        <div class="w-1/2 p-12 bg-gradient-to-br from-yellow-400 via-white to-blue-600 text-white">
            <h1 class="text-3xl font-bold mb-4 text-black">Welcome to</h1>
            <h2 class="text-4xl font-extrabold mb-6 text-black">Nabua National High School</h2>
            <p class="text-xl mb-4 text-black">Enrollment Management System</p>
            <p class="text-sm text-black">
                Please log in to continue. This portal is for students, parents, and staff to access enrollment records,
                schedules, and announcements.
            </p>
        </div>

        <!-- Right Panel -->
        <div class="w-1/2 p-10 flex flex-col justify-center items-center">
            <img src="{{ asset('image/nnhslogo.png') }}" alt="Logo" class="h-20 mb-6">

            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-4 mb-4 rounded">{{ session('success') }}</div>
            @endif
            @php
                use Carbon\Carbon;
                $now = Carbon::now();
                $settings = \App\Models\Setting::first();
                $admissionOpen = $settings
                    && $settings->admission_start
                    && $settings->admission_end
                    && $now->between($settings->admission_start, $settings->admission_end);
            @endphp
            @if ($errors->any())
                <div class="bg-red-100 text-red-800 p-4 mb-4 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('login.submit') }}" class="w-full max-w-sm space-y-4">
                @csrf
                <div>
                    <label for="user_code" class="block text-sm font-medium pb-2">Login</label>
                    <input type="text" id="user_code" name="user_code" value="{{ old('user_code') }}" required autofocus
                        class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring focus:ring-blue-400">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium pb-2">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring focus:ring-blue-400">
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-2 rounded hover:bg-blue-700 transition">
                    Sign in
                </button>

                <div class="w-full border-t border-gray-300 my-4"></div>

                <!-- Enroll Now Button -->
                <button type="button" id="enrollBtn"
                    class="w-full font-semibold py-2 rounded transition
            {{ $admissionOpen ? 'bg-yellow-400 hover:bg-yellow-500 text-white' : 'bg-gray-400 text-gray-700 cursor-not-allowed' }}" {{ $admissionOpen ? '' : 'disabled' }}>
                    {{ $admissionOpen ? 'Admission Form' : 'Admission Closed' }}
                </button>
            </form>

            <!-- Input Area (Hidden by default) -->
            <form method="POST" action="{{ route('admission.submit') }}" class="w-full max-w-sm mt-6 hidden"
                id="enrollmentForm">
                @csrf
                {{-- <!-- Enrollment Number -->
                <label for="enrollment_number" class="block text-sm font-semibold mb-1">Enrollment Number</label>
                <input type="text" name="enrollment_number" id="enrollment_number" required
                    class="w-full mb-4 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                --}}

                <!-- LRN -->
                <label for="lrn" class="block text-sm font-semibold mb-1">LRN</label>
                <input type="text" name="lrn" id="lrn" required
                    class="w-full mb-4 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">

                <!-- First Name -->
                <label for="first_name" class="block text-sm font-semibold mb-1">First Name</label>
                <input type="text" name="first_name" id="first_name" required
                    class="w-full mb-4 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">

                <!-- Middle Name -->
                <label for="middle_name" class="block text-sm font-semibold mb-1">Middle Name</label>
                <input type="text" name="middle_name" id="middle_name"
                    class="w-full mb-4 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">

                <!-- Last Name -->
                <label for="last_name" class="block text-sm font-semibold mb-1">Last Name</label>
                <input type="text" name="last_name" id="last_name" required
                    class="w-full mb-4 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">

                <!-- Suffix -->
                <label for="suffix" class="block text-sm font-semibold mb-1">Suffix</label>
                <select name="suffix" id="suffix"
                    class="w-full mb-4 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Select Suffix --</option>
                    <option value="Jr.">Jr.</option>
                    <option value="Sr.">Sr.</option>
                    <option value="II">II</option>
                    <option value="III">III</option>
                    <option value="IV">IV</option>
                    <option value="V">V</option>
                </select>

                <!-- Sex -->
                <label for="sex" class="block text-sm font-semibold mb-1">Sex</label>
                <select name="sex" id="sex" required
                    class="w-full mb-4 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Select Sex --</option>
                    <option value="Male" {{ old('sex') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('sex') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>

                <!-- Date of Birth -->
                <label for="date_of_birth" class="block text-sm font-semibold mb-1">Date of Birth</label>
                <input type="date" name="date_of_birth" id="date_of_birth" required
                    class="w-full mb-4 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">

                <!-- Age (auto-calculated) -->
                <label for="age" class="block text-sm font-semibold mb-1">Age</label>
                <input type="number" name="age" id="age" readonly
                    class="w-full mb-4 px-4 py-2 border rounded-md bg-gray-100">

                <!-- Grade Level -->
                <label for="grade_level" class="block text-sm font-semibold mb-1">Grade Level</label>
                <select name="grade_level" id="grade_level" required
                    class="w-full mb-4 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Select Grade Level --</option>
                    <option value="11" {{ old('grade_level') == '11' ? 'selected' : '' }}>11</option>
                    <option value="12" {{ old('grade_level') == '12' ? 'selected' : '' }}>12</option>
                </select>

                <!-- Track Selection -->
                <label for="track" class="block text-sm font-semibold mb-1">Track</label>
                <select name="track" id="track" required
                    class="w-full mb-4 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Select Track --</option>
                    @foreach ($tracks as $track)
                        <option value="{{ $track->id }}">{{ $track->name }}</option>
                    @endforeach
                </select>

                <!-- Cluster Selection -->
                <label for="cluster" class="block text-sm font-semibold mb-1">Cluster</label>
                <select name="cluster" id="cluster" required
                    class="w-full mb-4 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Select Cluster --</option>
                </select>

                <script>
                    const tracks = @json($tracks);

                    document.getElementById('track').addEventListener('change', function () {
                        const selectedTrackId = parseInt(this.value);
                        const clusterSelect = document.getElementById('cluster');
                        clusterSelect.innerHTML = '<option value="">-- Select Cluster --</option>';

                        const track = tracks.find(t => t.id === selectedTrackId);
                        if (track && track.clusters && track.clusters.length > 0) {
                            track.clusters.forEach(cluster => {
                                const option = document.createElement('option');
                                option.value = cluster.id;
                                option.textContent = cluster.name;
                                clusterSelect.appendChild(option);
                            });
                        }
                    });
                </script>


                <!-- Email -->
                <label for="email" class="block text-sm font-semibold mb-1">Email</label>
                <input type="email" name="email" id="email" required
                    class="w-full mb-4 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">

                <!-- Password -->
                <label for="enpassword" class="block text-sm font-semibold mb-1">Password</label>
                <input type="password" name="enpassword" id="enpassword" required
                    class="w-full mb-6 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">

                <!-- Submit -->
                <button type="submit"
                    class="w-full bg-green-600 text-white font-semibold py-2 rounded-md hover:bg-green-700 transition duration-200">
                    Submit Admission Form
                </button>
            </form>

            <!-- JavaScript to show the form -->
            <script>
                document.getElementById('enrollBtn').addEventListener('click', function () {
                    const form = document.getElementById('enrollmentForm');
                    form.classList.toggle('hidden');
                });

                const dobInput = document.getElementById('date_of_birth');
                const ageInput = document.getElementById('age');

                dobInput.addEventListener('change', function() {
                    const dob = new Date(this.value);
                    const today = new Date();
                    let age = today.getFullYear() - dob.getFullYear();
                    const monthDiff = today.getMonth() - dob.getMonth();
                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                        age--;
                    }
                    ageInput.value = age;
                });

                 // 🔗 Bridge: Listen for chatbot "enroll" intent
                window.addEventListener("spensys:openEnrollmentForm", () => {
                    const form = document.getElementById('enrollmentForm');
                    const enrollBtn = document.getElementById('enrollBtn');
                    if (form.classList.contains('hidden')) {
                        form.classList.remove('hidden');
                    }
                    form.scrollIntoView({ behavior: "smooth", block: "center" });
                    enrollBtn.classList.add('bg-green-500');
                    setTimeout(() => enrollBtn.classList.remove('bg-green-500'), 2000);
                });
            </script>
        </div>
    </div>
<!-- Include the AI Chat Component -->
<x-ai-chat />
</body>
</html>