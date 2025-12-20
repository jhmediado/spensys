@extends('layouts.app')

@section('content')
    <div class="max-w-auto mx-auto px-6 py-8 lg:px-10">

        {{-- 🧾 Header --}}
        {{-- 🔔 Error Toast --}}
        @if ($errors->any())
            <div class="hidden" id="error-summary"></div>
        @endif

        {{-- 🧍 Main Form --}}
        <form action="{{ route('admin.students.update', $student->id) }}" method="POST" enctype="multipart/form-data"
            class="flex flex-col gap-10">
            @csrf
            @method('PUT')

            {{-- 👤 PROFILE + PERSONAL DETAILS --}}
            <div class="flex flex-col md:flex-row gap-6">

                {{-- Profile Card (Read-Only) --}}
                <div
                    class="w-full md:w-1/3 lg:w-1/4 bg-white rounded-2xl shadow-md border border-gray-200 p-6 pt-24 flex flex-col items-center text-center relative mx-auto select-none">

                    {{-- Profile Photo --}}
                    <div class="relative mb-4">
                        <img id="profile-photo-preview" src="{{ $student->profile_photo_url
        ? Storage::url($student->profile_photo_url)
        : asset('image/default-avatar.png') }}" alt="Student Profile Photo"
                            class="w-28 h-28 lg:w-40 lg:h-40 rounded-full border-4 border-blue-200 object-cover shadow-md bg-gray-100 cursor-default" />
                        {{-- Removed Change button --}}
                    </div>

                    {{-- Student Info --}}
                    <h3 class="text-2xl font-semibold text-blue-800 leading-tight">
                        {{ $student->first_name }} {{ $student->last_name }}
                    </h3>
                    <p class="text-lg text-gray-500 mb-2">LRN: {{ $student->LRN }}</p>

                    {{-- Academic Summary --}}
                    <div class="text-lg text-gray-700 space-y-1">
                        <p><span class="font-semibold text-blue-700">Grade:</span>
                            {{ $student->current_grade_level ?? 'N/A' }}</p>
                        <p><span class="font-semibold text-blue-700">Section:</span>
                            {{ $student->currentSectionAssignment->section->name ?? 'Unassigned' }}</p>
                        <p>
                            <span class="font-semibold text-blue-700">Track:</span>
                            {{ $student->currentEnrollment?->track?->name ?? 'N/A' }}
                        </p>
                        <p>
                            <span class="font-semibold text-blue-700">Cluster:</span>
                            {{ $student->currentEnrollment?->cluster?->name ?? 'N/A' }}
                        </p>
                    </div>

                    {{-- Last Updated --}}
                    <p class="text-xs text-gray-400 mt-4">Last updated {{ $student->updated_at->diffForHumans() }}</p>

                    {{-- Hidden input removed --}}
                </div>

                {{-- Personal Details --}}
                <div class="flex-1 bg-white rounded-2xl shadow-md border border-gray-200 p-6">
                    <h2 class="text-2xl font-bold text-blue-800 mb-2">Personal & Academic Details</h2>
                    <p class="text-sm text-gray-500 mb-4">Fields marked <span class="text-red-500">*</span> are required.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-label-input label="LRN" name="LRN" :value="$student->LRN" readonly />
                        <x-label-input label="Grade Level" name="grade_level" :value="$student->current_grade_level"
                            readonly />

                        {{-- Track --}}
                        <div>
                            <label for="track_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Track <span class="text-red-500">*</span>
                            </label>
                            <select name="track_id" id="track_id" class="block w-full px-4 py-2 rounded-lg border bg-white 
                                {{ $errors->has('track_id') ? 'border-red-500' : 'border-gray-300' }}
                                focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                                <option value="">-- Select Track --</option>
                                @foreach ($tracks as $track)
                                    <option value="{{ $track->id }}" {{ old('track_id', $student->track_id ?? $student->currentEnrollment?->track_id) == $track->id ? 'selected' : '' }}>
                                        {{ $track->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('track_id')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Cluster --}}
                        <div>
                            <label for="cluster_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Cluster <span class="text-red-500">*</span>
                            </label>
                            <select name="cluster_id" id="cluster_id" class="block w-full px-4 py-2 rounded-lg border bg-white 
                                {{ $errors->has('cluster_id') ? 'border-red-500' : 'border-gray-300' }}
                                focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                                <option value="">-- Select Cluster --</option>
                                @foreach ($clusters as $cluster)
                                    <option value="{{ $cluster->id }}" {{ old('cluster_id', $student->cluster_id ?? $student->currentEnrollment?->cluster_id) == $cluster->id ? 'selected' : '' }}>
                                        {{ $cluster->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cluster_id')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Section --}}
                        <div>
                            <label for="section_id" class="block text-sm font-medium text-gray-700 mb-1">Section</label>
                            <select name="section_id" id="section_id" class="block w-full px-4 py-2 rounded-lg border bg-white 
                                {{ $errors->has('section_id') ? 'border-red-500' : 'border-gray-300' }}
                                focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                                <option value="">-- No Section Assigned --</option>
                                @foreach ($sections as $section)
                                    <option value="{{ $section->id }}" {{ old('section_id', optional($student->currentSectionAssignment)->section_id) == $section->id ? 'selected' : '' }}>
                                        {{ $section->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('section_id')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <x-label-input label="First Name" name="first_name" :value="$student->first_name" required />
                        <x-label-input label="Middle Name" name="middle_name" :value="$student->middle_name" />
                        <x-label-input label="Last Name" name="last_name" :value="$student->last_name" required />
                        <x-label-input label="Suffix" name="suffix" :value="$student->suffix" />
                        <x-label-input label="Date of Birth" name="date_of_birth" :value="$student->date_of_birth"
                            type="date" required />
                        <x-label-input label="Age" name="age" :value="$student->age" readonly />
                        <x-label-input label="Place of Birth" name="place_of_birth" :value="$student->place_of_birth"
                            required />
                        <div>
                            <label class="block text-gray-700 font-medium mb-1">Sex <span
                                    class="text-red-500">*</span></label>
                            <select name="sex" class="w-full rounded-md border-gray-300 focus:ring focus:ring-blue-200"
                                required>
                                <option value="">-- Select --</option>
                                <option value="Male" @selected($student->sex == 'Male')>Male</option>
                                <option value="Female" @selected($student->sex == 'Female')>Female</option>
                            </select>
                        </div>
                        <x-label-input label="Religion" name="religion" :value="$student->religion" required />
                    </div>
                </div>
            </div>

            {{-- CONTACT --}}
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
                <h2 class="text-2xl font-bold text-blue-800 mb-2">Personal Contact Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <x-label-input label="Contact Number" name="contact_number" :value="$student->contact_number" />
                    <x-label-input label="Email" name="email" :value="$student->user->email ?? ''" readonly />
                </div>
            </div>

            {{-- ADDRESS --}}
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
                <h2 class="text-2xl font-bold text-blue-800 mb-3">Personal Address</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-label-input label="House Address" name="house_address" :value="$student->house_address" />
                    <x-label-input label="Barangay" name="barangay" :value="$student->barangay" />
                    <x-label-input label="City/Municipality" name="city" :value="$student->city" />
                    <x-label-input label="Province" name="province" :value="$student->province" />
                    <x-label-input label="Zipcode" name="zipcode" :value="$student->zipcode" />
                </div>
            </div>

            {{-- PARENTS --}}
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
                <h2 class="text-2xl font-bold text-purple-800 mb-6">Parent / Guardian Details</h2>

                <div class="flex flex-col md:flex-row gap-6 mb-6">
                    {{-- Father --}}
                    <div class="flex-1 bg-purple-50 rounded-xl p-5 border border-purple-200">
                        <h3 class="text-lg font-semibold text-purple-700 mb-3">Father</h3>
                        <div class="grid grid-cols-1 gap-3">
                            <x-label-input label="Father's Name" name="fa_full_name"
                                :value="$student->parents?->fa_full_name" />
                            <x-label-input label="Father's Contact" name="fa_contact_num"
                                :value="$student->parents?->fa_contact_num" />
                            <x-label-input label="Father's Occupation" name="fa_occupation"
                                :value="$student->parents?->fa_occupation" />
                        </div>
                    </div>

                    {{-- Mother --}}
                    <div class="flex-1 bg-purple-50 rounded-xl p-5 border border-purple-200">
                        <h3 class="text-lg font-semibold text-purple-700 mb-3">Mother</h3>
                        <div class="grid grid-cols-1 gap-3">
                            <x-label-input label="Mother's Maiden Name" name="ma_maiden_name"
                                :value="$student->parents?->ma_maiden_name" />
                            <x-label-input label="Mother's Contact" name="ma_contact_number"
                                :value="$student->parents?->ma_contact_number" />
                            <x-label-input label="Mother's Occupation" name="ma_occupation"
                                :value="$student->parents?->ma_occupation" />
                        </div>
                    </div>
                </div>

                {{-- Guardian --}}
                <div class="bg-purple-50 rounded-xl p-5 border border-purple-200">
                    <h3 class="text-lg font-semibold text-purple-700 mb-3">Guardian</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <x-label-input label="Guardian's Name" name="guardian" :value="$student->parents?->guardian" />
                        <x-label-input label="Relationship with Guardian" name="relationship_w_guardian"
                            :value="$student->parents?->relationship_w_guardian" />
                        <x-label-input label="Guardian Contact" name="guardian_contact_num"
                            :value="$student->parents?->guardian_contact_num" />
                    </div>
                </div>
            </div>

            {{-- REQUIREMENTS --}}
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
                <h2 class="text-2xl font-bold text-blue-800 mb-4">Upload Requirements</h2>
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

            {{-- SUBMIT --}}
            <div class="flex justify-end gap-2 mt-8">
                <a href="{{ route('admin.students.index') }}"
                    class="px-8 py-3 bg-red-700 hover:bg-red-800 text-white font-semibold rounded-lg shadow transition-all">
                    Cancel
                </a>
                <button type="submit"
                    class="px-8 py-3 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-lg shadow transition-all">
                    Update Profile
                </button>
            </div>

        </form>
        {{-- 🧾 Hierarchical Academic History --}}
<div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6 mt-8"
     x-data="{ openYear:null, openGrade:null, openSem:null }">

  <h2 class="text-2xl font-bold text-blue-800 mb-3">🎓 Academic History</h2>
  <p class="text-sm text-gray-500 mb-4">
    Expand an academic year → grade → semester to see detailed subjects and grades.
  </p>

  @php
      $grouped = $student->subjectAssignments
          ->sortBy([
              fn($a)=>$a->academicYear->year_label??'',
              fn($a)=>-1*(int)preg_replace('/\D/','',$a->grade_level??0),
              fn($a)=>str_contains(strtolower($a->semester),'1')?1:2,
          ])
          ->groupBy(fn($a)=>$a->academicYear->year_label??'N/A');
  @endphp

  <div class="space-y-4">
  @foreach($grouped as $year=>$yearAssignments)
    {{-- Academic Year --}}
    <div class="border rounded-lg overflow-hidden">
      <button type="button"
              class="w-full flex justify-between items-center bg-blue-100 hover:bg-blue-200 px-5 py-3 text-left font-semibold text-blue-900 transition"
              @click="openYear=== '{{ $year }}'?openYear=null:openYear='{{ $year }}'">
        <span>{{ $year }}</span>
        <svg x-bind:class="{'rotate-180':openYear==='{{ $year }}'}"
             xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2"
             class="w-5 h-5 transition-transform duration-200"><path stroke-linecap="round"
             stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
      </button>

      <div x-show="openYear==='{{ $year }}'" x-collapse>
        @foreach($yearAssignments->groupBy('grade_level') as $grade=>$gradeAssignments)
          {{-- Grade --}}
          <div class="border-t">
            <button type="button"
                    class="w-full flex justify-between items-center bg-gray-50 hover:bg-gray-100 px-6 py-2 text-left font-semibold text-gray-800 transition"
                    @click="openGrade=== '{{ $year }}-{{ $grade }}'?openGrade=null:openGrade='{{ $year }}-{{ $grade }}'">
              <span>Grade {{ $grade }}</span>
              <svg x-bind:class="{'rotate-180':openGrade==='{{ $year }}-{{ $grade }}'}"
                   xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2"
                   class="w-4 h-4 transition-transform duration-200"><path stroke-linecap="round"
                   stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>

            <div x-show="openGrade==='{{ $year }}-{{ $grade }}'" x-collapse>
              @foreach(
                  $gradeAssignments->groupBy(fn($a)=>str_contains(strtolower($a->semester),'1')?'1st':'2nd')
                  as $sem=>$semAssignments
              )
                {{-- Semester --}}
                <div class="border-t">
                  <button type="button"
                          class="w-full flex justify-between items-center bg-white hover:bg-gray-50 px-8 py-2 text-left font-medium text-blue-700 transition"
                          @click="openSem=== '{{ $year }}-{{ $grade }}-{{ $sem }}'?openSem=null:openSem='{{ $year }}-{{ $grade }}-{{ $sem }}'">
                    <span>{{ $sem }} Semester</span>
                    <svg x-bind:class="{'rotate-180':openSem==='{{ $year }}-{{ $grade }}-{{ $sem }}'}"
                         xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2"
                         class="w-4 h-4 transition-transform duration-200"><path stroke-linecap="round"
                         stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                  </button>

                  {{-- Subjects Table --}}
                  <div x-show="openSem==='{{ $year }}-{{ $grade }}-{{ $sem }}'" x-collapse>
                    <div class="overflow-x-auto border-t">
                      <table class="min-w-full text-sm text-gray-700">
                        <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                          <tr>
                            <th class="px-5 py-2 text-left">Subject</th>
                            @if($sem==='1st')
                              <th class="px-4 py-2 text-center">Q1</th>
                              <th class="px-4 py-2 text-center">Q2</th>
                            @else
                              <th class="px-4 py-2 text-center">Q3</th>
                              <th class="px-4 py-2 text-center">Q4</th>
                            @endif
                            <th class="px-5 py-2 text-center">Average</th>
                          </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                          @foreach($semAssignments as $a)
                            @php
                              // Pick quarters based on sem
                              if($sem==='1st'){
                                  $grades = collect([$a->q1,$a->q2])->filter();
                              } else {
                                  $grades = collect([$a->q3,$a->q4])->filter();
                              }
                              $avg = $grades->count()?number_format($grades->avg(),2):'—';
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                              <td class="px-5 py-1.5 font-medium">
                                {{ $a->subject->name
                                   ?? $a->subject->title
                                   ?? optional($a->subject->subject)->name
                                   ?? optional($a->subject->subject)->title
                                   ?? 'Unknown Subject' }}
                              </td>
                              @if($sem==='1st')
                                <td class="px-4 py-1.5 text-center">{{ $a->q1 ?? '—' }}</td>
                                <td class="px-4 py-1.5 text-center">{{ $a->q2 ?? '—' }}</td>
                              @else
                                <td class="px-4 py-1.5 text-center">{{ $a->q3 ?? '—' }}</td>
                                <td class="px-4 py-1.5 text-center">{{ $a->q4 ?? '—' }}</td>
                              @endif
                              <td class="px-5 py-1.5 text-center font-semibold text-indigo-700">{{ $avg }}</td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endforeach
  </div>
</div>
    </div>

    {{-- 🔴 Shake animation --}}
    <style>
        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            20%,
            60% {
                transform: translateX(-8px);
            }

            40%,
            80% {
                transform: translateX(8px);
            }
        }

        .animate-shake {
            animation: shake 0.4s ease-in-out;
        }
    </style>

    {{-- JS --}}
    <script>
        function previewProfilePhoto(event) {
            const reader = new FileReader();
            reader.onload = function () {
                document.getElementById('profile-photo-preview').src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        document.addEventListener('DOMContentLoaded', () => {
            @if(session('success'))
                showToast("{{ session('success') }}", 'success');
            @endif

            @if(session('error'))
                showToast("{{ session('error') }}", 'error');
            @endif

                @if ($errors->any())
                    const errors = @json($errors->all());
                    const message = `⚠️ ${errors.length} validation error${errors.length > 1 ? 's' : ''} found.`;
                    showToast(message, 'error');
                    setTimeout(() => {
                        const firstInvalid = document.querySelector('.border-red-500');
                        if (firstInvalid) {
                            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            firstInvalid.classList.add('animate-shake');
                            firstInvalid.focus({ preventScroll: true });
                        }
                    }, 800);
                @endif
    });
    </script>
@endsection