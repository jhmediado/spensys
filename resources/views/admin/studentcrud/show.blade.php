@extends('layouts.app')

@section('content')
<div class="w-full space-y-4">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Student Profile</h1>
        <div class="flex gap-3">
            <a href="{{ route('admin.students.edit', $student) }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                <i class="bi bi-pencil mr-2"></i>Edit Profile
            </a>
            <a href="{{ route('admin.students.index') }}" 
               class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i>Back to List
            </a>
        </div>
    </div>

    <!-- Student Info Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-start gap-6">
            <!-- Profile Photo -->
            <div class="flex-shrink-0">
                @if($student->profile_photo_url)
                    <img src="{{ Storage::url($student->profile_photo_url) }}" 
                         alt="Profile Photo" 
                         class="w-32 h-32 rounded-full object-cover border-4 border-gray-200">
                @else
                    <div class="w-32 h-32 bg-gray-200 rounded-full flex items-center justify-center">
                        <span class="text-4xl text-gray-500">{{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}</span>
                    </div>
                @endif
            </div>

            <!-- Basic Info -->
            <div class="flex-1">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">
                    {{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }} {{ $student->suffix }}
                </h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><span class="font-semibold">LRN:</span> {{ $student->LRN }}</div>
                    <div><span class="font-semibold">Grade:</span> {{ $student->current_grade_level ?? 'N/A' }}</div>
                    <div><span class="font-semibold">Track:</span> {{ $currentEnrollment?->track?->name ?? ($student->track?->name ?? 'N/A') }}</div>
                    <div><span class="font-semibold">Cluster:</span> {{ $currentEnrollment?->cluster?->name ?? ($student->cluster?->name ?? 'N/A') }}</div>
                    @if($currentEnrollment && (!$currentEnrollment->track_id || !$currentEnrollment->cluster_id))
                    <div class="col-span-2 mt-2 p-2 bg-yellow-100 text-xs">
                        <strong>Missing Track/Cluster Data:</strong><br><br>
                        <form method="POST" action="{{ route('admin.students.fix-enrollment', $student) }}" class="inline">
                            @csrf
                            <select name="track_id" required class="text-xs p-1 mr-1">
                                <option value="">Select Track</option>
                                @foreach(\App\Models\Track::all() as $track)
                                    <option value="{{ $track->id }}">{{ $track->name }}</option>
                                @endforeach
                            </select>
                            <select name="cluster_id" required class="text-xs p-1 mr-1">
                                <option value="">Select Cluster</option>
                                @foreach(\App\Models\Cluster::all() as $cluster)
                                    <option value="{{ $cluster->id }}">{{ $cluster->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="bg-blue-500 text-white px-2 py-1 rounded text-xs">Fix Track/Cluster</button>
                        </form>
                    </div>
                    @endif
                    <div><span class="font-semibold">Section:</span> {{ $student->currentSectionAssignment?->section?->name ?? 'Unassigned' }}</div>
                    <div><span class="font-semibold">Email:</span> {{ $student->user?->email ?? 'N/A' }}</div>
                </div>
                
                @if(isset($debugInfo))
                <div class="mt-4 p-3 bg-gray-100 rounded text-xs">
                    <strong>Debug Info:</strong><br>
                    Student ID: {{ $debugInfo['student_id'] }}<br>
                    Current Academic Year: {{ $debugInfo['current_academic_year'] ?? 'None' }}<br>
                    Enrollments Count: {{ $debugInfo['enrollments_count'] }}<br>
                    Student Track ID: {{ $debugInfo['student_track_id'] ?? 'None' }}<br>
                    Student Cluster ID: {{ $debugInfo['student_cluster_id'] ?? 'None' }}<br>
                    Current Enrollment: {{ $debugInfo['current_enrollment'] ? 'Found' : 'None' }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Personal Details -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Personal Information</h3>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="font-semibold">Date of Birth:</span> {{ $student->date_of_birth ? date('F j, Y', strtotime($student->date_of_birth)) : 'N/A' }}</div>
            <div><span class="font-semibold">Age:</span> {{ $student->age ?? 'N/A' }}</div>
            <div><span class="font-semibold">Sex:</span> {{ $student->sex ?? 'N/A' }}</div>
            <div><span class="font-semibold">Religion:</span> {{ $student->religion ?? 'N/A' }}</div>
            <div><span class="font-semibold">Contact Number:</span> {{ $student->contact_number ?? 'N/A' }}</div>
            <div><span class="font-semibold">Place of Birth:</span> {{ $student->place_of_birth ?? 'N/A' }}</div>
        </div>
    </div>

    <!-- Address Information -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Address Information</h3>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><span class="font-semibold">House Address:</span> {{ $student->house_address ?? 'N/A' }}</div>
            <div><span class="font-semibold">Barangay:</span> {{ $student->barangay ?? 'N/A' }}</div>
            <div><span class="font-semibold">City:</span> {{ $student->city ?? 'N/A' }}</div>
            <div><span class="font-semibold">Province:</span> {{ $student->province ?? 'N/A' }}</div>
            <div><span class="font-semibold">Zipcode:</span> {{ $student->zipcode ?? 'N/A' }}</div>
        </div>
    </div>

    <!-- Parent/Guardian Information -->
    @if($student->parents)
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Parent/Guardian Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Father -->
            <div class="bg-blue-50 p-4 rounded-lg">
                <h4 class="font-semibold text-blue-800 mb-2">Father's Information</h4>
                <div class="space-y-1 text-sm">
                    <div><span class="font-semibold">Name:</span> {{ $student->parents->fa_full_name ?? 'N/A' }}</div>
                    <div><span class="font-semibold">Contact:</span> {{ $student->parents->fa_contact_num ?? 'N/A' }}</div>
                    <div><span class="font-semibold">Occupation:</span> {{ $student->parents->fa_occupation ?? 'N/A' }}</div>
                </div>
            </div>

            <!-- Mother -->
            <div class="bg-pink-50 p-4 rounded-lg">
                <h4 class="font-semibold text-pink-800 mb-2">Mother's Information</h4>
                <div class="space-y-1 text-sm">
                    <div><span class="font-semibold">Maiden Name:</span> {{ $student->parents->ma_maiden_name ?? 'N/A' }}</div>
                    <div><span class="font-semibold">Contact:</span> {{ $student->parents->ma_contact_number ?? 'N/A' }}</div>
                    <div><span class="font-semibold">Occupation:</span> {{ $student->parents->ma_occupation ?? 'N/A' }}</div>
                </div>
            </div>

            <!-- Guardian -->
            <div class="bg-green-50 p-4 rounded-lg">
                <h4 class="font-semibold text-green-800 mb-2">Guardian Information</h4>
                <div class="space-y-1 text-sm">
                    <div><span class="font-semibold">Name:</span> {{ $student->parents->guardian ?? 'N/A' }}</div>
                    <div><span class="font-semibold">Relationship:</span> {{ $student->parents->relationship_w_guardian ?? 'N/A' }}</div>
                    <div><span class="font-semibold">Contact:</span> {{ $student->parents->guardian_contact_num ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Requirements Section -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Upload Requirements</h3>
        @php
            $requirementTypes = [
                ['sf9', 'SF9 (Report Card)', 'PDF'],
                ['birthcertificate', 'Birth Certificate', 'PDF'],
                ['completion_certificate', 'Completion Certificate', 'PDF'],
                ['photo', '1.5 × 1.5-inch Picture with Name Tag', 'IMAGE']
            ];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($requirementTypes as [$type, $label, $fileType])
                @php
                    $file = $student->requirements->firstWhere('type', $type);
                    $fileUrl = $file ? asset('storage/' . $file->file_path) : '';
                    $isPassed = $file && $file->is_passed;
                @endphp
                <div class="border rounded-lg p-4 {{ $isPassed ? 'bg-green-50 border-green-200' : 'bg-gray-50 border-gray-200' }}">
                    <div class="flex justify-between items-start mb-2">
                        <h4 class="font-semibold text-gray-900">{{ $label }}</h4>
                        <span class="text-xs px-2 py-1 rounded {{ $fileType === 'PDF' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                            {{ $fileType }} ONLY
                        </span>
                    </div>
                    @if ($file)
                        <div class="flex items-center gap-2 mb-2">
                            <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded">Uploaded</span>
                            @if($isPassed)
                                <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded">Approved</span>
                            @endif
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ $fileUrl }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm underline">
                                View / Download
                            </a>
                        </div>
                    @else
                        <p class="text-gray-500 text-sm">No file uploaded yet</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection