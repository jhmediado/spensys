@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-blue-800">Student Profile</h1>
        <a href="{{ route('student.profiling.pdf') }}" 
           class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
            <i class="bi bi-download mr-2"></i>Export PDF
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
            @if(session('debug'))
                <div class="mt-2 text-sm">
                    <strong>Debug Info:</strong> {{ json_encode(session('debug')) }}
                </div>
            @endif
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('student.profiling.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Profile Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Profile Photo -->
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <div class="relative mb-4">
                    <img id="profile-photo-preview"
                         src="{{ $student->profile_photo_url ? Storage::url($student->profile_photo_url) : asset('image/nnhslogo.png') }}"
                         alt="Profile Photo"
                         class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-blue-200">
                    <button type="button" 
                            onclick="document.getElementById('profile_photo').click()"
                            class="absolute bottom-0 right-1/2 transform translate-x-1/2 bg-blue-600 text-white px-3 py-1 rounded-full text-sm hover:bg-blue-700">
                        Change
                    </button>
                </div>
                <h3 class="text-xl font-semibold text-gray-800">{{ $student->first_name }} {{ $student->last_name }}</h3>
                <p class="text-gray-600">LRN: {{ $student->LRN }}</p>
                <input type="file" id="profile_photo" name="profile_photo" accept="image/*" class="hidden" onchange="previewPhoto(event)">
            </div>

            <!-- Basic Info -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-blue-800 mb-4">Personal Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $student->first_name) }}" 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $student->last_name) }}" 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Middle Name</label>
                        <input type="text" name="middle_name" value="{{ old('middle_name', $student->middle_name) }}" 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth *</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth) }}" 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sex *</label>
                        <select name="sex" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">Select Sex</option>
                            <option value="Male" {{ old('sex', $student->sex) == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('sex', $student->sex) == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contact Number</label>
                        <input type="text" name="contact_number" value="{{ old('contact_number', $student->contact_number) }}" 
                               placeholder="09XXXXXXXXX" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- Address Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-2xl font-bold text-blue-800 mb-4">Address Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">House Address</label>
                    <input type="text" name="house_address" value="{{ old('house_address', $student->house_address) }}" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Barangay</label>
                    <input type="text" name="barangay" value="{{ old('barangay', $student->barangay) }}" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">City/Municipality</label>
                    <input type="text" name="city" value="{{ old('city', $student->city) }}" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Province</label>
                    <input type="text" name="province" value="{{ old('province', $student->province) }}" 
                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <!-- Parent/Guardian Section -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-2xl font-bold text-blue-800 mb-4">Parent/Guardian Information</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Father -->
                <div class="bg-blue-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-blue-700 mb-3">Father</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Father's Name</label>
                            <input type="text" name="fa_full_name" value="{{ old('fa_full_name', $student->parents->fa_full_name ?? '') }}" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Father's Contact</label>
                            <input type="text" name="fa_contact_num" value="{{ old('fa_contact_num', $student->parents->fa_contact_num ?? '') }}" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Mother -->
                <div class="bg-pink-50 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-pink-700 mb-3">Mother</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mother's Name</label>
                            <input type="text" name="ma_maiden_name" value="{{ old('ma_maiden_name', $student->parents->ma_maiden_name ?? '') }}" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mother's Contact</label>
                            <input type="text" name="ma_contact_number" value="{{ old('ma_contact_number', $student->parents->ma_contact_number ?? '') }}" 
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Requirements Upload -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-2xl font-bold text-blue-800 mb-4">Upload Requirements</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @php
                    $requirements = [
                        ['sf9', 'SF9 (Report Card)'],
                        ['birthcertificate', 'Birth Certificate'],
                        ['completion_certificate', 'Completion Certificate'],
                        ['photo', '2x2 Photo']
                    ];
                @endphp

                @foreach($requirements as [$type, $label])
                    @php
                        $file = $student->requirements->firstWhere('type', $type);
                    @endphp
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $label }}</label>
                        @if($file)
                            <div class="mb-2">
                                <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Uploaded</span>
                                <a href="{{ Storage::url($file->file_path) }}" target="_blank" class="text-blue-600 hover:underline text-sm ml-2">View File</a>
                            </div>
                        @endif
                        <input type="file" name="{{ $type }}" accept=".pdf,.jpg,.jpeg,.png" 
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                <i class="bi bi-save mr-2"></i>Update Information
            </button>
        </div>
    </form>
</div>

<script>
function previewPhoto(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById('profile-photo-preview').src = reader.result;
        };
        reader.readAsDataURL(file);
        console.log('Profile photo selected:', file.name);
    }
}

// Add form submission logging
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            console.log('Form submitted');
            const formData = new FormData(form);
            console.log('Form data:', Object.fromEntries(formData));
        });
    }
});
</script>
@endsection