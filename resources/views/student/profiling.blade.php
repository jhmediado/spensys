@extends('layouts.app')

@section('content')
<div class="w-full space-y-2">

   {{-- 🔔 Error and Success Alerts --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-300 rounded-lg px-4 py-3 mb-6 text-red-700 font-semibold shadow-sm">
            <ul class="list-disc list-inside pl-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 🧾 Header --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 sm:mb-8 gap-3">
        <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-[#2E6B3A]">Student Profiling</h1>
        <a href="{{ route('student.profiling.pdf') }}"
            class="inline-flex items-center px-4 sm:px-6 py-2 sm:py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow transition-all duration-150 text-sm sm:text-base self-start">
            <svg class="h-4 sm:h-5 w-4 sm:w-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Export PDF
        </a>
    </div>

    {{-- 🧍 Main Form --}}
    <form action="{{ route('student.profiling.update') }}" method="POST" enctype="multipart/form-data" class="space-y-2">
        @csrf

        {{-- 👤 PROFILE + PERSONAL DETAILS --}}
        <div class="flex flex-col lg:flex-row gap-4 sm:gap-6">

            {{-- Profile Card --}}
            <div class="w-full lg:w-1/3 xl:w-1/4 bg-white rounded-2xl shadow-md border border-gray-200 p-4 sm:p-6 pt-16 sm:pt-24 flex flex-col items-center text-center relative">

                {{-- Profile Photo --}}
                <div class="relative mb-4">
                    <img 
                        id="profile-photo-preview"
                        src="{{ $student->profile_photo_url 
                            ? Storage::url($student->profile_photo_url) 
                            : asset('image/default-avatar.png') }}"
                        alt="Student Profile Photo"
                        class="w-28 h-28 lg:w-40 lg:h-40 rounded-full border-4 border-blue-200 object-cover shadow-md bg-gray-100"
                    />

                    {{-- "Change" Button --}}
                    <button 
                        type="button"
                        onclick="document.getElementById('profile_photo').click()"
                        class="absolute bottom-1 right-1 bg-blue-600 hover:bg-blue-700 text-white text-xs px-2 py-1 rounded-full shadow transition-all">
                        Change
                    </button>
                </div>

                {{-- Student Basic Info --}}
                <h3 class="text-2xl font-semibold text-blue-800 leading-tight">
                    {{ $student->first_name }} {{ $student->last_name }}
                </h3>
                <p class="text-lg text-gray-500 mb-2">LRN: {{ $student->LRN }}</p>

                {{-- Academic Summary --}}
                <div class="text-lg text-gray-700 space-y-1">
                    <p><span class="font-semibold text-blue-700">Grade:</span> {{ $student->current_grade_level ?? 'N/A' }}</p>
                    <p><span class="font-semibold text-blue-700">Section:</span> {{ $student->currentSectionAssignment->section->name ?? 'Unassigned' }}</p>
                    <p>
                        <span class="font-semibold text-blue-700">Track:</span>
                        {{ $currentEnrollment?->track?->name ?? 'N/A' }}
                    </p>
                    <p>
                        <span class="font-semibold text-blue-700">Cluster:</span>
                        {{ $currentEnrollment?->cluster?->name ?? 'N/A' }}
                    </p>
                    <p>
                        <span class="font-semibold text-blue-700">Status:</span>
                        <span class="{{ $currentEnrollment?->is_enrolled ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold' }}">
                            {{ $currentEnrollment?->is_enrolled ? 'Enrolled' : 'Not Enrolled' }}
                        </span>
                    </p>
                </div>

                <!-- {{-- Status Badge --}} -->
                <!-- <div class="mt-4">
                    @php
                        $status = strtolower($student->learners_status ?? 'active');
                        $color = match($status) {
                            'enrolled' => 'bg-green-100 text-green-700',
                            'pending' => 'bg-yellow-100 text-yellow-700',
                            'transferee' => 'bg-blue-100 text-blue-700',
                            default => 'bg-gray-100 text-gray-700',
                        };
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $color }}">
                        {{ ucfirst($status) }}
                    </span>
                </div> -->

                {{-- Optional: Meta Info --}}
                <p class="text-xs text-gray-400 mt-4">Last updated {{ $student->updated_at->diffForHumans() }}</p>

                {{-- Hidden file input --}}
                <input 
                    type="file"
                    name="profile_photo"
                    id="profile_photo"
                    accept="image/jpeg,image/png,image/jpg"
                    class="hidden"
                    onchange="previewProfilePhoto(event)"
                >
            </div>

            {{-- Personal Details --}}
            <div class="flex-1 bg-white rounded-2xl shadow-md border border-gray-200 p-4 sm:p-6">
                <h2 class="text-lg sm:text-xl lg:text-2xl font-bold text-blue-800 mb-2">Personal Details</h2>
                <p class="text-sm text-gray-500 mb-4">Fields marked <span class="text-red-500">*</span> are required.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <x-label-input label="LRN" name="LRN" :value="$student->LRN" readonly />
                    <x-label-input label="Grade Level" name="grade_level" :value="$student->current_grade_level" readonly />
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Track</label>
                        <select name="track_id" id="track_id" class="w-full rounded-md border-gray-300 focus:ring focus:ring-blue-200">
                            <option value="">-- Select Track --</option>
                            @foreach(\App\Models\Track::all() as $track)
                                <option value="{{ $track->id }}" @selected($currentEnrollment?->track_id == $track->id)>
                                    {{ $track->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Cluster</label>
                        <select name="cluster_id" id="cluster_id" class="w-full rounded-md border-gray-300 focus:ring focus:ring-blue-200">
                            <option value="">-- Select Cluster --</option>
                            @foreach(\App\Models\Cluster::all() as $cluster)
                                <option value="{{ $cluster->id }}" data-track="{{ $cluster->track_id }}" @selected($currentEnrollment?->cluster_id == $cluster->id)>
                                    {{ $cluster->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <x-label-input label="Section" name="section" :value="$student->currentSectionAssignment->section->name ?? 'N/A'" readonly />
                    <x-label-input label="First Name" name="first_name" :value="$student->first_name" required />
                    <x-label-input label="Middle Name" name="middle_name" :value="$student->middle_name" />
                    <x-label-input label="Last Name" name="last_name" :value="$student->last_name" required />
                    <x-label-input label="Suffix" name="suffix" :value="$student->suffix" placeholder="Jr, III, etc." />
                    <x-label-input label="Date of Birth" name="date_of_birth" :value="$student->date_of_birth" type="date" required />
                    <x-label-input label="Age" name="age" :value="$student->age" readonly />
                    <x-label-input label="Place of Birth" name="place_of_birth" :value="$student->place_of_birth" required />
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Sex <span class="text-red-500">*</span></label>
                        <select name="sex" class="w-full rounded-md border-gray-300 focus:ring focus:ring-blue-200" required>
                            <option value="">-- Select --</option>
                            <option value="Male" @selected($student->sex == 'Male')>Male</option>
                            <option value="Female" @selected($student->sex == 'Female')>Female</option>
                        </select>
                    </div>
                    <x-label-input label="Religion" name="religion" :value="$student->religion" required />
                </div>
            </div>
        </div>

        {{-- 📞 CONTACT DETAILS --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-4 sm:p-6">
            <h2 class="text-lg sm:text-xl lg:text-2xl font-bold text-blue-800 mb-2">Personal Contact Details</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mt-4">
                <x-label-input label="Contact Number" name="contact_number" :value="$student->contact_number" placeholder="09XXXXXXXXX" />
                <x-label-input label="Email" name="email" :value="$student->user->email ?? ''" readonly />
            </div>
        </div>

        {{-- 🏠 ADDRESS + SCHOOL BACKGROUND --}}
        <div class="flex flex-col lg:flex-row gap-4 sm:gap-6">
            {{-- Address --}}
            <div class="flex-1 bg-white rounded-2xl shadow-md border border-gray-200 p-4 sm:p-6">
                <h2 class="text-lg sm:text-xl lg:text-2xl font-bold text-blue-800 mb-3">Personal Address</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <x-label-input label="House Address" name="house_address" :value="$student->house_address" />
                    <x-label-input label="Barangay" name="barangay" :value="$student->barangay" />
                    <x-label-input label="City/Municipality" name="city" :value="$student->city" />
                    <x-label-input label="Province" name="province" :value="$student->province" />
                    <x-label-input label="Zipcode" name="zipcode" :value="$student->zipcode" />
                </div>
            </div>

            {{-- School Background --}}
            <div class="flex-1 bg-white rounded-2xl shadow-md border border-gray-200 p-4 sm:p-6">
                <h2 class="text-lg sm:text-xl lg:text-2xl font-bold text-blue-800 mb-3">Personal School Background</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <x-label-input label="JHS School ID" name="jhs_school_id" :value="$student->jhs_school_id" />
                    <x-label-input label="JHS School Name" name="jhs_school_name" :value="$student->jhs_school_name" />
                    <x-label-input label="JHS Type" name="jhs_type" :value="$student->jhs_type" />
                    <x-label-input label="JHS Address" name="jhs_address" :value="$student->jhs_address" />
                    <x-label-input label="JHS Average" name="jhs_average" :value="$student->jhs_average" />
                    <x-label-input label="JHS Completion" name="jhs_completion" :value="$student->jhs_completion" />
                    <x-label-input label="Year Attended" name="jhs_last_school_year_attended" :value="$student->jhs_last_school_year_attended" />
                </div>
            </div>
        </div>

        {{-- 👨‍👩‍👧 PARENTS + GUARDIAN --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-6">
            <h2 class="font-semibold text-gray-900 mb-3">Parent/Guardian Information</h2>

            {{-- Father + Mother --}}
            <div class="flex flex-col md:flex-row gap-2 mb-3">
                {{-- Father --}}
                <div class="flex-1 bg-blue-50 rounded-lg p-3 border border-blue-200">
                    <h3 class="text-sm font-semibold text-blue-700 mb-2">Father's Information</h3>
                    <div class="grid grid-cols-1 gap-3">
                        <x-label-input label="Father's Name" name="fa_full_name" :value="$student->parents->fa_full_name" />
                        <x-label-input label="Father's Contact" name="fa_contact_num" :value="$student->parents->fa_contact_num" />
                        <x-label-input label="Father's Occupation" name="fa_occupation" :value="$student->parents->fa_occupation" />
                    </div>
                </div>

                {{-- Mother --}}
                <div class="flex-1 bg-pink-50 rounded-lg p-3 border border-pink-200">
                    <h3 class="text-sm font-semibold text-pink-700 mb-2">Mother's Information</h3>
                    <div class="grid grid-cols-1 gap-3">
                        <x-label-input label="Mother's Maiden Name" name="ma_maiden_name" :value="$student->parents->ma_maiden_name" />
                        <x-label-input label="Mother's Contact" name="ma_contact_number" :value="$student->parents->ma_contact_number" />
                        <x-label-input label="Mother's Occupation" name="ma_occupation" :value="$student->parents->ma_occupation" />
                    </div>
                </div>
            </div>

            {{-- Guardian --}}
            <div class="bg-green-50 rounded-lg p-3 border border-green-200">
                <h3 class="text-sm font-semibold text-green-700 mb-2">Guardian Information (if applicable)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <x-label-input label="Guardian's Name" name="guardian" :value="$student->parents->guardian" />
                    <x-label-input label="Relationship with Guardian" name="relationship_w_guardian" :value="$student->parents->relationship_w_guardian" />
                    <x-label-input label="Guardian Contact" name="guardian_contact_num" :value="$student->parents->guardian_contact_num" />
                </div>
            </div>
        </div>

        {{-- 📎 UPLOAD REQUIREMENTS --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
            <h2 class="font-semibold text-gray-900 mb-3 flex items-center gap-2">
                <i class="bi bi-cloud-upload text-blue-600"></i>
                Upload Requirements
            </h2>

                    @php
                        // Dynamic requirements logic
                        if ($student->grade_level == '12' && strtolower($student->learners_status) == 'transferee') {
                            $requirementTypes = [
                                ['sf9', 'SF9 (Report Card)'],
                                ['birthcertificate', 'Birth Certificate'],
                                ['photo', '2 pcs. 1.5 × 1.5-inch Photo with Name Tag'],
                            ];
                        } else {
                            $requirementTypes = [
                                ['sf9', 'SF9 (Report Card)'],
                                ['birthcertificate', 'Birth Certificate'],
                                ['completion_certificate', 'Completion Certificate'],
                                ['photo', '1.5 × 1.5-inch Picture with Name Tag'],
                            ];
                        }
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-8">
                        @foreach ($requirementTypes as [$type, $label])
                            @php
                                $file = $student->requirements->firstWhere('type', $type);
                                $fileUrl = $file
                                    ? Storage::disk(config('filesystems.default'))->url($file->file_path)
                                    : '';
                                $lower = $file ? strtolower($file->file_path) : '';
                                $isImg = $file && Str::endsWith($lower, ['jpg', 'jpeg', 'png']);
                                $isPdf = $file && Str::endsWith($lower, ['pdf']);
                                $accept =
                                    $type === 'photo' ? 'image/jpeg,image/png,image/jpg' : 'application/pdf';
                                $isPassed = $file && $file->is_passed;
                            @endphp

                            <div>
                                <label class="block font-semibold text-gray-800 mb-1" for="{{ $type }}">
                                    {{ $label }} <span class="text-red-500">*</span>
                                    @if($type !== 'photo')
                                        <span class="text-sm text-white bg-red-600 px-2 py-1 rounded font-medium ml-2">PDF ONLY</span>
                                    @else
                                        <span class="text-sm text-white bg-green-600 px-2 py-1 rounded font-medium ml-2">IMAGE ONLY</span>
                                    @endif
                                </label>
                                <div class="flex items-start gap-3 mb-2">
                                    @if ($file)
                                        <span
                                            class="inline-block rounded px-2 py-1 bg-green-100 text-green-800 text-xs font-medium">Uploaded</span>
                                        <div class="flex flex-col">
                                            @if ($isImg)
                                                <img src="{{ $fileUrl }}" alt="{{ $label }} Preview"
                                                    class="w-14 h-14 rounded shadow border object-cover"
                                                    style="background: #eee;"
                                                    onerror="this.style.display='none';this.nextElementSibling.style.display='block';" />
                                                <span style="display:none;" class="text-xs text-red-700 mt-1">Image not
                                                    available</span>
                                            @elseif ($isPdf)
                                                <a href="{{ $fileUrl }}" target="_blank"
                                                    class="text-indigo-700 underline text-xs">View PDF</a>
                                            @else
                                                <a href="{{ $fileUrl }}" target="_blank"
                                                    class="text-indigo-700 underline text-xs">Download</a>
                                            @endif
                                            <a href="{{ $fileUrl }}" target="_blank"
                                                class="text-blue-700 underline text-xs mt-0.5">View / Download</a>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-600 italic">No file uploaded yet.</span>
                                    @endif
                                </div>

                                {{-- thumbnail or preview --}}
                                <div class="mb-2 preview-container min-h-[20px]"
                                    id="{{ $type }}-preview-container"></div>

                                <input type="file"
                                    class="block w-full border border-gray-300 rounded px-2 py-1 text-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 mt-1"
                                    name="{{ $type }}" id="{{ $type }}" accept="{{ $accept }}"
                                    {{ $isPassed ? 'disabled' : '' }}>

                                @if ($isPassed)
                                    <p class="text-sm text-green-600 mt-1 italic">Approved document. Upload is locked.</p>
                                @endif

                                @error($type)
                                    <span class="text-red-600 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-500 mt-3">
                        <strong>File Requirements:</strong><br>
                        • Documents (SF9, Birth Certificate, Completion Certificate): <span class="text-blue-600 font-medium">PDF format only</span><br>
                        • Photo: <span class="text-green-600 font-medium">JPG, JPEG, PNG format only</span>
                    </p>
                </div>
            

        {{-- Submit --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-blue-700 flex items-center gap-1">
                    <i class="bi bi-check-circle"></i> <span>Save Profile</span>
                </button>
            </div>
        </div>
    </form>
</div>

    <style>
    /* 🔴 Shake animation for validation errors */
    @keyframes shake {
    0%, 100% { transform: translateX(0); }
    20%, 60% { transform: translateX(-8px); }
    40%, 80% { transform: translateX(8px); }
    }

    .animate-shake {
    animation: shake 0.4s ease-in-out;
    }
    </style>
    <script>
        function isImage(filename) {
            return (/\.(gif|jpe?g|tiff?|png|webp|bmp)$/i).test(filename);
        }

        function isPDF(filename) {
            return (/\.(pdf)$/i).test(filename);
        }
        ['sf9', 'birthcertificate', 'completion_certificate', 'photo'].forEach(function(type) {
            const input = document.getElementById(type);
            if (input) {
                input.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    const preview = document.getElementById(type + '-preview-container');
                    preview.innerHTML = '';
                    if (file) {
                        if (isImage(file.name)) {
                            const img = document.createElement('img');
                            img.style.cssText =
                                'width:56px;height:56px;border-radius:0.5rem;object-fit:cover;border:1px solid #d1d5db;background:#eee;';
                            img.alt = type + ' preview';
                            img.title = file.name;
                            img.src = URL.createObjectURL(file);
                            preview.appendChild(img);
                        } else if (isPDF(file.name)) {
                            const link = document.createElement('a');
                            link.href = URL.createObjectURL(file);
                            link.target = '_blank';
                            link.className = 'inline-block text-indigo-700 underline text-xs';
                            link.innerText = 'Preview PDF';
                            preview.appendChild(link);
                        } else {
                            const msg = document.createElement('span');
                            msg.className = "text-xs text-red-600";
                            msg.innerText = 'Unsupported file!';
                            preview.appendChild(msg);
                        }
                    }
                });
            }
        });
        function previewProfilePhoto(event) {
            const reader = new FileReader();
            reader.onload = function() {
                document.getElementById('profile-photo-preview').src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        // Track-Cluster dependency
        document.getElementById('track_id').addEventListener('change', function() {
            const trackId = this.value;
            const clusterSelect = document.getElementById('cluster_id');
            const clusterOptions = clusterSelect.querySelectorAll('option');
            
            clusterOptions.forEach(option => {
                if (option.value === '') {
                    option.style.display = 'block';
                } else {
                    const optionTrack = option.getAttribute('data-track');
                    option.style.display = (trackId === '' || optionTrack === trackId) ? 'block' : 'none';
                }
            });
            
            clusterSelect.value = '';
        });

        // ✅ Handle success, error, and validation error toasts
        document.addEventListener('DOMContentLoaded', () => {
            @if(session('success'))
                showToast("{{ session('success') }}", 'success');
            @endif

            @if(session('error'))
                showToast("{{ session('error') }}", 'error');
            @endif

            @if ($errors->any())
                const errors = @json($errors->all());
                const firstErrors = errors.slice(0, 2).join(' • ');
                const message = `⚠️ ${errors.length} error${errors.length > 1 ? 's' : ''}: ${firstErrors}${errors.length > 2 ? '…' : ''}`;

                showToast(message, 'error');

                // Scroll and animate first invalid field
                setTimeout(() => {
                    const firstInvalid = document.querySelector('.border-red-500');
                    if (firstInvalid) {
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstInvalid.classList.add('animate-shake');
                        firstInvalid.focus({ preventScroll: true });
                    }
                }, 700);
            @endif
        });

    </script>
@endsection
