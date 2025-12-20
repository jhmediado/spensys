<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#F5F0E5] py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border-t-4 border-[#2E6B3A] p-8 space-y-6">
            <!-- Logo & Header -->
            <div class="text-center">
                <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS Logo" class="w-16 h-16 mx-auto mb-3 rounded-full border-2 border-[#2E6B3A] shadow">
                <h2 class="text-2xl font-bold text-[#2E6B3A] mb-1">Forgot Your Password?</h2>
                <p class="text-sm text-[#2E6B3A]/80">
                    No problem! Enter your email address below and we’ll send you a link to reset your password.
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Form -->
            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-[#2E6B3A]" />
                    <x-text-input 
                        id="email" 
                        class="block mt-1 w-full border-gray-300 focus:border-[#2E6B3A] focus:ring-[#2E6B3A]" 
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        required 
                        autofocus 
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600" />
                </div>

                <!-- Submit and Back Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 mt-6">
                    <x-primary-button class="bg-[#2E6B3A] hover:bg-[#245B30] text-white font-semibold px-5 py-2.5 rounded-lg transition">
                        {{ __('Send Reset Link') }}
                    </x-primary-button>

                    <!-- Back to Login -->
                    <a href="{{ route('login') }}"
                        class="px-5 py-2.5 bg-[#D2A940]/90 hover:bg-[#D2A940] text-[#2E6B3A] font-semibold rounded-lg shadow-sm transition text-center w-full sm:w-auto">
                        ← Back to Login
                    </a>
                </div>
            </form>

            <!-- Footer Note -->
            <div class="text-center text-xs text-[#2E6B3A]/70 mt-6 border-t border-[#D2A940]/30 pt-4">
                <p>© {{ date('Y') }} SpenSys Enrollment System — Nabua National High School</p>
            </div>
        </div>
    </div>
</x-guest-layout>
