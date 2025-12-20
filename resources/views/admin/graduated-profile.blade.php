@extends('layouts.app')

@section('title', 'Graduated Student Profile')

@section('content')
<div class="w-full space-y-2">

<!-- Header -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-3">
  <div class="flex items-center justify-between">
    <div class="flex items-center gap-2">
      <div class="bg-white/20 p-2 rounded-lg">
        <i class="bi bi-mortarboard text-white"></i>
      </div>
      <div>
        <h1 class="text-lg font-bold text-white">Graduated Student Profile</h1>
        <p class="text-blue-100 text-xs">{{ $student->first_name }} {{ $student->last_name }}</p>
      </div>
    </div>
    <a href="{{ route('admin.students.archived') }}" class="bg-white/20 hover:bg-white/30 text-white px-3 py-1.5 rounded text-xs font-medium flex items-center gap-1">
      <i class="bi bi-arrow-left text-white"></i>
      <span class="text-white">Back</span>
    </a>
  </div>
</div>

<!-- Student Info -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <div class="flex items-center justify-between mb-2">
    <h2 class="font-semibold text-gray-900">Personal Information</h2>
    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-semibold">Graduated</span>
  </div>
  
  <div class="grid md:grid-cols-2 gap-4">
    <div class="space-y-3">
      <div>
        <label class="text-xs font-medium text-gray-600">Full Name</label>
        <p class="text-sm text-gray-900">{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }} {{ $student->suffix }}</p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">LRN</label>
        <p class="text-sm text-gray-900">{{ $student->LRN }}</p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">Date of Birth</label>
        <p class="text-sm text-gray-900">{{ $student->date_of_birth }}</p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">Sex</label>
        <p class="text-sm text-gray-900">{{ $student->sex }}</p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">Age</label>
        <p class="text-sm text-gray-900">{{ $student->age ?? 'N/A' }}</p>
      </div>
    </div>
    
    <div class="space-y-3">
      <div>
        <label class="text-xs font-medium text-gray-600">Contact Number</label>
        <p class="text-sm text-gray-900">{{ $student->contact_number ?? 'N/A' }}</p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">Email</label>
        <p class="text-sm text-gray-900">{{ $student->user->email ?? 'N/A' }}</p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">Address</label>
        <p class="text-sm text-gray-900">
          @if($student->house_address || $student->barangay || $student->city || $student->province)
            {{ $student->house_address }}{{ $student->house_address ? ', ' : '' }}{{ $student->barangay }}{{ $student->barangay ? ', ' : '' }}{{ $student->city }}{{ $student->city ? ', ' : '' }}{{ $student->province }}
          @else
            N/A
          @endif
        </p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">Graduation Date</label>
        <p class="text-sm text-gray-900">{{ $student->updated_at ? \Carbon\Carbon::parse($student->updated_at)->format('F j, Y') : 'N/A' }}</p>
      </div>
    </div>
  </div>
</div>

<!-- Academic Info -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <h2 class="font-semibold text-gray-900 mb-2">Academic Information</h2>
  @php
    $enrollment = $student->currentEnrollment ?? $student->enrollments->first();
  @endphp
  <div class="grid md:grid-cols-3 gap-4">
    <div>
      <label class="text-xs font-medium text-gray-600">Track</label>
      <p class="text-sm text-gray-900">{{ $enrollment->track->name ?? 'N/A' }}</p>
    </div>
    <div>
      <label class="text-xs font-medium text-gray-600">Strand</label>
      <p class="text-sm text-gray-900">{{ $enrollment->cluster->name ?? 'N/A' }}</p>
    </div>
    <div>
      <label class="text-xs font-medium text-gray-600">Grade Level</label>
      <p class="text-sm text-gray-900">Grade {{ $enrollment->grade_level ?? $student->current_grade_level ?? 'N/A' }}</p>
    </div>
  </div>
</div>

<!-- Parent Information -->
@if($student->parents)
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <h2 class="font-semibold text-gray-900 mb-2">Parent/Guardian Information</h2>
  <div class="grid md:grid-cols-2 gap-4">
    <div class="space-y-3">
      <div>
        <label class="text-xs font-medium text-gray-600">Father's Name</label>
        <p class="text-sm text-gray-900">{{ $student->parents->fa_full_name ?? 'N/A' }}</p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">Father's Contact</label>
        <p class="text-sm text-gray-900">{{ $student->parents->fa_contact_num ?? 'N/A' }}</p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">Father's Occupation</label>
        <p class="text-sm text-gray-900">{{ $student->parents->fa_occupation ?? 'N/A' }}</p>
      </div>
    </div>
    <div class="space-y-3">
      <div>
        <label class="text-xs font-medium text-gray-600">Mother's Name</label>
        <p class="text-sm text-gray-900">{{ $student->parents->ma_maiden_name ?? 'N/A' }}</p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">Mother's Contact</label>
        <p class="text-sm text-gray-900">{{ $student->parents->ma_contact_number ?? 'N/A' }}</p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">Mother's Occupation</label>
        <p class="text-sm text-gray-900">{{ $student->parents->ma_occupation ?? 'N/A' }}</p>
      </div>
    </div>
  </div>
</div>
@endif

<!-- Additional Information -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <h2 class="font-semibold text-gray-900 mb-2">Additional Information</h2>
  <div class="grid md:grid-cols-2 gap-4">
    <div class="space-y-3">
      <div>
        <label class="text-xs font-medium text-gray-600">Place of Birth</label>
        <p class="text-sm text-gray-900">{{ $student->place_of_birth ?? 'N/A' }}</p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">Religion</label>
        <p class="text-sm text-gray-900">{{ $student->religion ?? 'N/A' }}</p>
      </div>
    </div>
    <div class="space-y-3">
      <div>
        <label class="text-xs font-medium text-gray-600">IP/IC</label>
        <p class="text-sm text-gray-900">{{ $student->ip_ic ?? 'N/A' }}</p>
      </div>
      <div>
        <label class="text-xs font-medium text-gray-600">Zip Code</label>
        <p class="text-sm text-gray-900">{{ $student->zipcode ?? 'N/A' }}</p>
      </div>
    </div>
  </div>
</div>

</div>
@endsection