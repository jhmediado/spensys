<x-guest-layout>
  <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8" style="background-color: #ffffff; background-image: url('https://www.transparenttextures.com/patterns/batthern.png');">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl p-6 mx-4 sm:mx-auto">
      <div class="text-center">
        <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS Logo" class="mx-auto h-20 w-20 rounded-full">
        <h2 class="mt-6 text-3xl font-extrabold text-gray-900">Student Registration</h2>
        <p class="mt-2 text-sm text-gray-600">Nabua National High School Enrollment</p>
      </div>

      @if(!$admissionOpen)
        <div class="bg-red-50 border border-red-200 rounded-md p-4">
          <div class="flex">
            <i class="bi bi-exclamation-triangle text-red-400"></i>
            <div class="ml-3">
              <h3 class="text-sm font-medium text-red-800">Admission Closed</h3>
              <p class="mt-1 text-sm text-red-700">Enrollment is currently closed. Please check back later.</p>
            </div>
          </div>
        </div>
      @endif

      @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-4" x-data="{show: true}" x-show="show">
          <div class="flex">
            <i class="bi bi-exclamation-triangle text-red-400"></i>
            <div class="ml-3 flex-1">
              <h3 class="text-sm font-medium text-red-800">Registration Error</h3>
              <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
            <button @click="show = false" class="text-red-400 hover:text-red-600">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>
        </div>
      @endif

      @if($admissionOpen)
        <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-6" x-data="registrationForm" x-init="init()">
          @csrf
          <input type="hidden" name="current_step" x-model="step">
          
          <!-- Step 1: Personal Information -->
          <div x-show="step === 1" x-transition>
            <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
            
            <div class="grid grid-cols-1 gap-4">
              <div>
                <label for="lrn" class="block text-sm font-medium text-gray-700">LRN</label>
                <input id="lrn" name="lrn" type="text" maxlength="12" required value="{{ old('lrn') }}"
                  class="mt-1 block w-full px-3 py-2 border {{ $errors->has('lrn') ? 'border-red-500' : 'border-gray-300' }} rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Enter 12-digit LRN"
                  x-on:input="if($event.target.value.length > 12) $event.target.value = $event.target.value.slice(0,12)"
                  x-on:keypress="if(!/[0-9]/.test($event.key)) $event.preventDefault()">
                @error('lrn') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Username</label>
                <input id="name" name="name" type="text" required value="{{ old('name') }}"
                  class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Enter Username">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label for="first_name" class="block text-sm font-medium text-gray-700">First Name</label>
                  <input id="first_name" name="first_name" type="text" required value="{{ old('first_name') }}"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="First Name">
                  @error('first_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                  <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
                  <input id="last_name" name="last_name" type="text" required value="{{ old('last_name') }}"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Last Name">
                  @error('last_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
              </div>

              <div>
                <label for="middle_name" class="block text-sm font-medium text-gray-700">Middle Name (Optional)</label>
                <input id="middle_name" name="middle_name" type="text" value="{{ old('middle_name') }}"
                  class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Middle Name">
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label for="suffix" class="block text-sm font-medium text-gray-700">Suffix</label>
                  <select id="suffix" name="suffix" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select Suffix</option>
                    <option value="Jr." {{ old('suffix') == 'Jr.' ? 'selected' : '' }}>Jr.</option>
                    <option value="Sr." {{ old('suffix') == 'Sr.' ? 'selected' : '' }}>Sr.</option>
                    <option value="II" {{ old('suffix') == 'II' ? 'selected' : '' }}>II</option>
                    <option value="III" {{ old('suffix') == 'III' ? 'selected' : '' }}>III</option>
                    <option value="IV" {{ old('suffix') == 'IV' ? 'selected' : '' }}>IV</option>
                    <option value="V" {{ old('suffix') == 'V' ? 'selected' : '' }}>V</option>
                  </select>
                </div>

                <div>
                  <label for="sex" class="block text-sm font-medium text-gray-700">Sex</label>
                  <select id="sex" name="sex" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Select</option>
                    <option value="Male" {{ old('sex') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('sex') == 'Female' ? 'selected' : '' }}>Female</option>
                  </select>
                  @error('sex') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label for="date_of_birth" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                  <input id="date_of_birth" name="date_of_birth" type="date" required value="{{ old('date_of_birth') }}"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                  @error('date_of_birth') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                  <label for="age" class="block text-sm font-medium text-gray-700">Age</label>
                  <input id="age" name="age" type="number" required readonly value="{{ old('age') }}"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100">
                  @error('age') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
              </div>
            </div>

            <div class="flex justify-between mt-6">
              <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">Back to Login</a>
              <button type="button" @click="validateStep(1)" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">Next</button>
            </div>
          </div>

          <!-- Step 2: Academic Information -->
          <div x-show="step === 2" x-transition>
            <h3 class="text-lg font-medium text-gray-900 mb-4">Academic Information</h3>
            
            <div class="space-y-4">
              <div>
                <label for="grade_level" class="block text-sm font-medium text-gray-700">Grade Level</label>
                <select id="grade_level" name="grade_level" x-model="selectedGradeLevel" @change="selectedTrack=''; selectedCluster=''" required autocomplete="off" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                  <option value="">Select Grade Level</option>
                  <option value="11" {{ old('grade_level') == '11' ? 'selected' : '' }}>Grade 11</option>
                  <option value="12" {{ old('grade_level') == '12' ? 'selected' : '' }}>Grade 12</option>
                </select>
                @error('grade_level') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div x-show="selectedGradeLevel">
                <label for="track" class="block text-sm font-medium text-gray-700">Track</label>
                <select id="track" name="track" x-model="selectedTrack" @change="selectedCluster=''" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                  <option value="">Select Track</option>
                  @foreach($tracks as $track)
                    <option value="{{ $track->id }}">{{ $track->name }}</option>
                  @endforeach
                </select>
                @error('track') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div x-show="selectedTrack">
                <label for="cluster" class="block text-sm font-medium text-gray-700">Cluster</label>
                <select id="cluster" name="cluster" x-model="selectedCluster" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                  <option value="">Select Cluster</option>
                  <template x-for="cluster in filteredClusters" :key="cluster.id">
                    <option :value="cluster.id" x-text="cluster.name"></option>
                  </template>
                </select>
                @error('cluster') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div x-show="selectedCluster">
                <label for="elective" class="block text-sm font-medium text-gray-700">Elective</label>
                <select id="elective" name="elective" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                  <option value="">Select Elective (Optional)</option>
                  <template x-for="elective in filteredElectives" :key="elective.id">
                    <option :value="elective.id" x-text="elective.name"></option>
                  </template>
                </select>
                <p class="mt-1 text-xs text-gray-500" x-show="filteredElectives.length === 0">No electives available for this selection</p>
                @error('elective') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>
            </div>

            <div class="flex justify-between mt-6">
              <button type="button" @click="step--" class="text-sm text-gray-600 hover:text-gray-900">Back</button>
              <button type="button" @click="validateStep(2)" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">Next</button>
            </div>
          </div>

          <!-- Step 3: Account Information -->
          <div x-show="step === 3" x-transition>
            <h3 class="text-lg font-medium text-gray-900 mb-4">Account Information</h3>
            
            <div class="space-y-4">
              <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}"
                  class="mt-1 block w-full px-3 py-2 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }} rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                  placeholder="Enter Email">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <div class="relative">
                  <input id="password" name="password" type="password" required
                    class="mt-1 block w-full px-3 py-2 pr-10 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Enter Password">
                  <button type="button" onclick="togglePasswordField('password', 'password_toggle')" 
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i id="password_toggle" class="bi bi-eye"></i>
                  </button>
                </div>
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                <div class="relative">
                  <input id="password_confirmation" name="password_confirmation" type="password" required
                    class="mt-1 block w-full px-3 py-2 pr-10 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Confirm Password">
                  <button type="button" onclick="togglePasswordField('password_confirmation', 'password_confirmation_toggle')" 
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <i id="password_confirmation_toggle" class="bi bi-eye"></i>
                  </button>
                </div>
              </div>
            </div>

            <div class="flex justify-between mt-6">
              <button type="button" @click="step--" class="text-sm text-gray-600 hover:text-gray-900">Back</button>
              <button type="button" @click="submitRegistration()" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700">Submit Registration</button>
            </div>
          </div>

          <!-- Progress Bar -->
          <div class="mt-6">
            <div class="flex items-center">
              <div class="flex items-center text-sm font-medium" :class="step >= 1 ? 'text-blue-600' : 'text-gray-500'">
                <span class="flex items-center justify-center w-8 h-8 border-2 rounded-full" :class="step >= 1 ? 'border-blue-600 bg-blue-600 text-white' : 'border-gray-300'">1</span>
                <span class="ml-2">Personal</span>
              </div>
              <div class="flex-1 h-1 mx-4 bg-gray-200 rounded">
                <div class="h-1 bg-blue-600 rounded transition-all" :style="`width: ${step >= 2 ? '100%' : '0%'}`"></div>
              </div>
              <div class="flex items-center text-sm font-medium" :class="step >= 2 ? 'text-blue-600' : 'text-gray-500'">
                <span class="flex items-center justify-center w-8 h-8 border-2 rounded-full" :class="step >= 2 ? 'border-blue-600 bg-blue-600 text-white' : 'border-gray-300'">2</span>
                <span class="ml-2">Academic</span>
              </div>
              <div class="flex-1 h-1 mx-4 bg-gray-200 rounded">
                <div class="h-1 bg-blue-600 rounded transition-all" :style="`width: ${step >= 3 ? '100%' : '0%'}`"></div>
              </div>
              <div class="flex items-center text-sm font-medium" :class="step >= 3 ? 'text-blue-600' : 'text-gray-500'">
                <span class="flex items-center justify-center w-8 h-8 border-2 rounded-full" :class="step >= 3 ? 'border-blue-600 bg-blue-600 text-white' : 'border-gray-300'">3</span>
                <span class="ml-2">Account</span>
              </div>
            </div>
          </div>
        </form>
      @endif
    </div>
  </div>

  <script>
    document.addEventListener('alpine:init', () => {
      Alpine.data('registrationForm', () => ({
        step: {{ old('current_step', 1) }},
        selectedTrack: '{{ old('track', '') }}',
        selectedCluster: '{{ old('cluster', '') }}',
        selectedGradeLevel: '{{ old('grade_level', '') }}',
        clusters: @json($clusters),
        electives: @json($electives ?? []),

        get filteredClusters() {
          if (!this.selectedTrack) return [];
          return this.clusters.filter(c => c.track_id == this.selectedTrack);
        },

        get filteredElectives() {
          if (!this.selectedGradeLevel || !this.selectedTrack || !this.selectedCluster) return [];
          return this.electives.filter(e => {
            return String(e.grade_level) === String(this.selectedGradeLevel) && 
                   e.track_id == this.selectedTrack && 
                   e.cluster_id == this.selectedCluster;
          });
        },

        init() {
          // Age calculation
          const dobInput = document.getElementById('date_of_birth');
          const ageInput = document.getElementById('age');
          
          if (dobInput && ageInput) {
            dobInput.addEventListener('change', () => {
              const dob = new Date(dobInput.value);
              const today = new Date();
              let age = today.getFullYear() - dob.getFullYear();
              const monthDiff = today.getMonth() - dob.getMonth();
              
              if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                age--;
              }
              
              ageInput.value = age >= 0 ? age : '';
            });
          }
        },

        fillDemo() {
          const firstNames = ['Juan', 'Maria', 'Jose', 'Ana', 'Carlos', 'Sofia', 'Miguel', 'Isabella', 'Luis', 'Carmen'];
          const lastNames = ['Santos', 'Garcia', 'Cruz', 'Reyes', 'Flores', 'Torres', 'Rivera', 'Gonzales', 'Mendoza', 'Ramos'];
          const middleNames = ['De Leon', 'Villanueva', 'Fernandez', 'Martinez', 'Rodriguez', 'Hernandez', 'Lopez', 'Perez'];
          const suffixes = ['', 'Jr.', 'Sr.', 'II', 'III'];
          const sexes = ['Male', 'Female'];
          
          const randomLRN = Math.floor(Math.random() * 900000000000) + 100000000000;
          const randomFirst = firstNames[Math.floor(Math.random() * firstNames.length)];
          const randomLast = lastNames[Math.floor(Math.random() * lastNames.length)];
          const randomMiddle = middleNames[Math.floor(Math.random() * middleNames.length)];
          const randomSuffix = suffixes[Math.floor(Math.random() * suffixes.length)];
          const randomSex = sexes[Math.floor(Math.random() * sexes.length)];
          const randomYear = Math.floor(Math.random() * 3) + 2005; // 2005-2007
          const randomMonth = String(Math.floor(Math.random() * 12) + 1).padStart(2, '0');
          const randomDay = String(Math.floor(Math.random() * 28) + 1).padStart(2, '0');
          const randomEmail = `${randomFirst.toLowerCase()}${Math.floor(Math.random() * 999)}@student.com`;
          const randomUsername = `${randomFirst.toLowerCase()}_${randomLast.toLowerCase()}${Math.floor(Math.random() * 99)}`;
          
          // Personal Info
          const lrn = document.getElementById('lrn');
          const name = document.getElementById('name');
          const firstName = document.getElementById('first_name');
          const lastName = document.getElementById('last_name');
          const middleName = document.getElementById('middle_name');
          const suffix = document.getElementById('suffix');
          const sex = document.getElementById('sex');
          const dob = document.getElementById('date_of_birth');
          
          if (lrn) lrn.value = randomLRN.toString();
          if (name) name.value = randomUsername;
          if (firstName) firstName.value = randomFirst;
          if (lastName) lastName.value = randomLast;
          if (middleName) middleName.value = randomMiddle;
          if (suffix) suffix.value = randomSuffix;
          if (sex) sex.value = randomSex;
          if (dob) {
            dob.value = `${randomYear}-${randomMonth}-${randomDay}`;
            dob.dispatchEvent(new Event('change'));
          }
          
          // Academic Info
          const gradeLevel = document.getElementById('grade_level');
          const track = document.getElementById('track');
          const elective = document.getElementById('elective');
          const randomGrade = Math.random() > 0.5 ? '11' : '12';
          const randomTrack = Math.floor(Math.random() * 4) + 1;
          
          if (gradeLevel) gradeLevel.value = randomGrade;
          if (track) {
            track.value = randomTrack.toString();
            this.selectedTrack = randomTrack.toString();
          }
          if (elective && elective.options.length > 1) {
            const randomElectiveIndex = Math.floor(Math.random() * (elective.options.length - 1)) + 1;
            elective.value = elective.options[randomElectiveIndex].value;
          }
          
          // Account Info
          const email = document.getElementById('email');
          const password = document.getElementById('password');
          const passwordConfirm = document.getElementById('password_confirmation');
          
          if (email) email.value = randomEmail;
          if (password) password.value = 'password123';
          if (passwordConfirm) passwordConfirm.value = 'password123';
        },

        submitRegistration() {
          if (confirm('Are you sure you want to submit your registration?')) {
            document.querySelector('form').submit();
          }
        },

        validateStep(currentStep) {
          const stepEl = document.querySelector(`[x-show*="step === ${currentStep}"]`);
          if (!stepEl) return;

          const requiredFields = stepEl.querySelectorAll('[required]');
          let valid = true;

          requiredFields.forEach(field => {
            field.classList.remove('border-red-500');
            if (!field.value.trim()) {
              valid = false;
              field.classList.add('border-red-500');
            }
          });

          // LRN validation
          if (currentStep === 1) {
            const lrnField = document.getElementById('lrn');
            if (lrnField && lrnField.value && !/^\d{12}$/.test(lrnField.value)) {
              valid = false;
              lrnField.classList.add('border-red-500');
              alert('LRN must be exactly 12 digits.');
              return; // Stay on current step
            }
          }

          // Password confirmation
          if (currentStep === 3) {
            const password = document.getElementById('password');
            const confirm = document.getElementById('password_confirmation');
            if (password.value !== confirm.value) {
              valid = false;
              confirm.classList.add('border-red-500');
              password.classList.add('border-red-500');
              alert('Passwords do not match.');
              return; // Stay on current step
            }
          }

          if (valid) {
            this.step++;
          } else {
            alert('Please fill all required fields correctly.');
          }
        }
      }));
    });
  </script>
  
  <script>
  // Make function globally available
  window.togglePasswordField = function(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const toggleIcon = document.getElementById(iconId);
    
    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      toggleIcon.className = 'bi bi-eye-slash';
    } else {
      passwordInput.type = 'password';
      toggleIcon.className = 'bi bi-eye';
    }
  };
  </script>
</x-guest-layout>