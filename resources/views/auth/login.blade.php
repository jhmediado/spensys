<x-guest-layout>
  <div class="min-h-screen flex items-center justify-center relative overflow-hidden"
    style="background-color: #ffffff; background-image: url('https://www.transparenttextures.com/patterns/batthern.png');">

    {{-- ==================== DESKTOP VERSION ==================== --}}
    <div class="hidden lg:flex relative w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden">
      
      {{-- LEFT SIDE - LOGIN FORM --}}
      <div class="w-1/2 flex flex-col justify-center items-center px-12 py-16">
        <div class="w-full max-w-sm">
          <div class="text-center mb-8">
            <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS Logo" class="w-20 h-20 mx-auto mb-4 rounded-full shadow-lg">
            <h2 class="font-display text-3xl font-bold text-gray-900 mb-2">
              Welcome to <span class="gradient-text">SpenSys</span>
            </h2>
            <p class="text-gray-600 text-sm">
              Nabua National High School Enrollment Platform
            </p>
          </div>

          <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf
            
            <div>
              <label for="login_email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
              <input id="login_email" type="email" name="email" required 
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                placeholder="Enter your email">
            </div>
            
            <div>
              <label for="login_password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
              <div class="relative">
                <input id="login_password" type="password" name="password" required 
                  class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" 
                  placeholder="Enter your password">
                <button type="button" onclick="togglePassword('login_password', 'login_toggle')" 
                  class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                  <i id="login_toggle" class="bi bi-eye text-lg"></i>
                </button>
              </div>
              <div class="mt-2 flex items-center justify-end">
                @if (Route::has('password.request'))
                  <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-500 font-medium">
                    Forgot password?
                  </a>
                @endif
              </div>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="bi bi-check-circle-fill text-green-500 mr-2"></i>
                        <span class="text-green-700 text-sm font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if ($errors->has('email'))
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="bi bi-exclamation-circle-fill text-red-500 mr-2"></i>
                        <span class="text-red-700 text-sm font-medium">{{ __('Incorrect email or password. Please try again.') }}</span>
                    </div>
                </div>
            @endif

            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition-all duration-200 shadow-md hover:shadow-lg">
              <i class="bi bi-box-arrow-in-right mr-2"></i>Sign In
            </button>
          </form>
        </div>
      </div>
      
      {{-- RIGHT SIDE - WELCOME PANEL --}}
      <div class="w-1/2 bg-gradient-to-br from-blue-600 to-blue-800 flex flex-col justify-center items-center px-12 py-16 text-white">
        <div class="text-center">
          <div class="mb-8">
            <div class="w-24 h-24 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="bi bi-mortarboard text-4xl text-white"></i>
            </div>
            <h3 class="text-3xl font-bold mb-4">New Student?</h3>
            <p class="text-blue-100 mb-8 leading-relaxed">
              Join thousands of students at Nabua National High School. Start your enrollment journey today!
            </p>
          </div>
          
          <a href="{{ route('register') }}" 
             class="inline-flex items-center px-8 py-4 bg-white text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
            <i class="bi bi-person-plus mr-2"></i>
            Create Account
          </a>
          
          <div class="mt-8 text-sm text-blue-200">
            <p>Already registered? Just sign in above</p>
          </div>
        </div>
      </div>
    </div>

    {{-- ==================== MOBILE VERSION ==================== --}}
    <div class="lg:hidden w-full max-w-sm bg-white rounded-2xl shadow-2xl p-6 mx-4 sm:mx-auto">
      <div class="text-center mb-8">
        <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS Logo" class="w-20 h-20 mx-auto mb-4 rounded-full shadow-lg">
        <h2 class="font-display text-2xl font-bold text-gray-900 mb-2">
          Welcome to <span class="gradient-text">SpenSys</span>
        </h2>
        <p class="text-gray-600 text-sm">Nabua NHS Enrollment Platform</p>
      </div>

      <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        
        <div>
          <label for="mobile_email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
          <input id="mobile_email" type="email" name="email" required 
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
            placeholder="Enter your email">
        </div>
        
        <div>
          <label for="mobile_password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
          <div class="relative">
            <input id="mobile_password" type="password" name="password" required 
              class="w-full px-4 py-3 pr-12 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
              placeholder="Enter your password">
            <button type="button" onclick="togglePassword('mobile_password', 'mobile_toggle')" 
              class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
              <i id="mobile_toggle" class="bi bi-eye"></i>
            </button>
          </div>

        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                <div class="flex items-center">
                    <i class="bi bi-check-circle-fill text-green-500 mr-2"></i>
                    <span class="text-green-700 text-sm">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->has('email'))
            <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                <div class="flex items-center">
                    <i class="bi bi-exclamation-circle-fill text-red-500 mr-2"></i>
                    <span class="text-red-700 text-sm">{{ __('Incorrect email or password. Please try again.') }}</span>
                </div>
            </div>
        @endif

        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
          <i class="bi bi-box-arrow-in-right mr-2"></i>Sign In
        </button>
      </form>
      
      <div class="mt-6 text-center">
        <p class="text-sm text-gray-600 mb-4">Don't have an account?</p>
        <a href="{{ route('register') }}"
          class="w-full inline-flex items-center justify-center px-6 py-3 border-2 border-blue-600 text-blue-600 rounded-lg font-semibold hover:bg-blue-600 hover:text-white transition-all">
          <i class="bi bi-person-plus mr-2"></i>Create Account
        </a>
      </div>
      
      @if (Route::has('password.request'))
        <div class="mt-4 text-center">
          <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-500">
            Forgot your password?
          </a>
        </div>
      @endif

      {{-- BACK TO LANDING PAGE (Mobile) --}}
      <div class="mt-6 text-center">
        <a href="{{ url('/') }}" 
          class="inline-flex items-center justify-center gap-2 text-sm text-gray-600 font-medium border border-gray-300 px-4 py-2 rounded-lg hover:bg-gray-50 transition">
          <i class="bi bi-arrow-left"></i>
          Back to Home
        </a>
      </div>
    </div>

    {{-- BACK TO LANDING PAGE BUTTON (Desktop) --}}
    <a href="{{ url('/') }}" 
      class="absolute top-6 left-6 flex items-center gap-2 text-gray-700 hover:text-blue-600 font-medium bg-white/90 backdrop-blur-sm px-4 py-2 rounded-lg shadow-lg hover:shadow-xl transition-all border border-gray-200">
      <i class="bi bi-arrow-left"></i>
      <span class="font-medium">Back to Home</span>
    </a>

    <x-ai-chat />
  </div>

  <script>
    // Password toggle function
    function togglePassword(inputId, iconId) {
      const passwordInput = document.getElementById(inputId);
      const toggleIcon = document.getElementById(iconId);
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.className = 'bi bi-eye-slash';
      } else {
        passwordInput.type = 'password';
        toggleIcon.className = 'bi bi-eye';
      }
    }
    
    // Make function globally available
    window.togglePassword = togglePassword;
  </script>
</x-guest-layout>