@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-8">

    {{-- Header --}}
    <div class="mb-6">
        <div class="flex justify-between items-center mb-2">
            <h1 class="text-3xl font-bold text-gray-900">Student Profile</h1>
            <a href="{{ route('student.profiling.pdf') }}" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export PDF
            </a>
        </div>
        <p class="text-gray-600">Manage your profile information and upload requirements.</p>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="/student/profiling" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        {{-- Profile Card --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <img id="profilePhoto" src="{{ $student->profile_photo_url ? Storage::url($student->profile_photo_url) : asset('image/default-avatar.png') }}" alt="Profile" class="w-16 h-16 rounded-full border-2 border-white object-cover">
                        <button type="button" onclick="document.getElementById('photoInput').click()" class="absolute bottom-0 right-0 bg-white text-blue-600 rounded-full p-1 shadow-lg hover:bg-gray-50">
                            <i class="bi bi-camera text-xs"></i>
                        </button>
                        <input type="file" id="photoInput" name="profile_photo" accept="image/*" class="hidden" onchange="previewPhoto(event)">
                    </div>
                    <div class="text-white">
                        <h2 class="text-lg font-bold">{{ $student->first_name ?? 'Student' }} {{ $student->last_name ?? 'User' }}</h2>
                        <p class="text-blue-100 text-sm">LRN: {{ $student->LRN ?? '000000000000' }}</p>
                        <p class="text-blue-100 text-sm">Grade {{ $student->current_grade_level ?? '11' }} - {{ $student->track->name ?? 'Academic' }}</p>
                        <span class="bg-green-500 text-white px-2 py-1 rounded-full text-xs font-medium mt-1 inline-block">
                            <i class="bi bi-check-circle mr-1"></i>Enrolled
                        </span>
                    </div>
                </div>
            </div>

            {{-- Personal Information --}}
            <div class="p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Personal Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">First Name *</label>
                        <input type="text" name="first_name" value="{{ $student->first_name ?? '' }}" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Middle Name</label>
                        <input type="text" name="middle_name" value="{{ $student->middle_name ?? '' }}" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Last Name *</label>
                        <input type="text" name="last_name" value="{{ $student->last_name ?? '' }}" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth *</label>
                        <input type="date" name="date_of_birth" value="{{ $student->date_of_birth ?? '' }}" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sex *</label>
                        <select name="sex" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="Male" {{ ($student->sex ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ ($student->sex ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Contact Number</label>
                        <input type="text" name="contact_number" value="{{ $student->contact_number ?? '' }}" placeholder="09XXXXXXXXX" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>
        </div>

        {{-- Address Information --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Address Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">House/Street Address</label>
                    <input type="text" name="house_address" placeholder="123 Main Street" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Barangay</label>
                    <input type="text" name="barangay" placeholder="Sample Barangay" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">City/Municipality</label>
                    <input type="text" name="city" placeholder="Nabua" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Province</label>
                    <input type="text" name="province" placeholder="Camarines Sur" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>

        {{-- Parent/Guardian Information --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Parent/Guardian Information</h3>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Father --}}
                <div class="bg-blue-50 rounded-lg p-4">
                    <h4 class="text-sm font-semibold text-blue-800 mb-3">
                        <i class="bi bi-person mr-1"></i>Father's Information
                    </h4>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" name="fa_full_name" placeholder="Father's Full Name" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Contact Number</label>
                            <input type="text" name="fa_contact_num" placeholder="09XXXXXXXXX" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Occupation</label>
                            <input type="text" name="fa_occupation" placeholder="Occupation" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                {{-- Mother --}}
                <div class="bg-pink-50 rounded-lg p-4">
                    <h4 class="text-sm font-semibold text-pink-800 mb-3">
                        <i class="bi bi-person mr-1"></i>Mother's Information
                    </h4>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Maiden Name</label>
                            <input type="text" name="ma_maiden_name" placeholder="Mother's Maiden Name" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Contact Number</label>
                            <input type="text" name="ma_contact_number" placeholder="09XXXXXXXXX" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Occupation</label>
                            <input type="text" name="ma_occupation" placeholder="Occupation" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Guardian --}}
            <div class="mt-6 bg-gray-50 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-gray-800 mb-3">
                    <i class="bi bi-shield-check mr-1"></i>Guardian Information (if applicable)
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Guardian Name</label>
                        <input type="text" name="guardian" placeholder="Guardian's Full Name" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Relationship</label>
                        <input type="text" name="relationship_w_guardian" placeholder="e.g., Aunt, Uncle, Grandparent" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Contact Number</label>
                        <input type="text" name="guardian_contact_num" placeholder="09XXXXXXXXX" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>
        </div>

        {{-- Requirements Upload --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                <i class="bi bi-cloud-upload mr-2"></i>Upload Requirements
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-400 transition-colors">
                    <i class="bi bi-file-earmark-pdf text-2xl text-gray-400 mb-2"></i>
                    <h4 class="text-sm font-semibold text-gray-700 mb-1">SF9 (Report Card)</h4>
                    <p class="text-xs text-gray-500 mb-3">Upload your Form 138/SF9</p>
                    <input type="file" name="sf9" accept=".pdf,.jpg,.jpeg,.png" class="hidden" id="sf9">
                    <button type="button" onclick="document.getElementById('sf9').click()" class="bg-blue-600 text-white px-3 py-1 text-sm rounded-md hover:bg-blue-700">
                        Choose File
                    </button>
                </div>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-400 transition-colors">
                    <i class="bi bi-file-earmark-text text-2xl text-gray-400 mb-2"></i>
                    <h4 class="text-sm font-semibold text-gray-700 mb-1">Birth Certificate</h4>
                    <p class="text-xs text-gray-500 mb-3">PSA Birth Certificate</p>
                    <input type="file" name="birthcertificate" accept=".pdf,.jpg,.jpeg,.png" class="hidden" id="birth">
                    <button type="button" onclick="document.getElementById('birth').click()" class="bg-blue-600 text-white px-3 py-1 text-sm rounded-md hover:bg-blue-700">
                        Choose File
                    </button>
                </div>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-400 transition-colors">
                    <i class="bi bi-image text-2xl text-gray-400 mb-2"></i>
                    <h4 class="text-sm font-semibold text-gray-700 mb-1">2x2 Photo</h4>
                    <p class="text-xs text-gray-500 mb-3">Recent 2x2 ID Photo</p>
                    <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="hidden" id="photo">
                    <button type="button" onclick="document.getElementById('photo').click()" class="bg-blue-600 text-white px-3 py-1 text-sm rounded-md hover:bg-blue-700">
                        Choose File
                    </button>
                </div>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-400 transition-colors">
                    <i class="bi bi-award text-2xl text-gray-400 mb-2"></i>
                    <h4 class="text-sm font-semibold text-gray-700 mb-1">Good Moral Certificate</h4>
                    <p class="text-xs text-gray-500 mb-3">Certificate of Good Moral Character</p>
                    <input type="file" name="completion_certificate" accept=".pdf,.jpg,.jpeg,.png" class="hidden" id="moral">
                    <button type="button" onclick="document.getElementById('moral').click()" class="bg-blue-600 text-white px-3 py-1 text-sm rounded-md hover:bg-blue-700">
                        Choose File
                    </button>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-sm font-medium rounded-lg transition-colors">
                <i class="bi bi-check-circle mr-2"></i>Save Profile
            </button>
        </div>
    </form>
</div>

<script>
    function previewPhoto(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profilePhoto').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection