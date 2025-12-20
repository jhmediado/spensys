<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#F5F0E5] py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border-t-4 border-blue-600 p-8 space-y-6">
            <!-- Logo and Header -->
            <div class="text-center">
                <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS Logo"
                    class="w-16 h-16 mx-auto mb-3 rounded-full border-2 border-blue-600 shadow">
                <h2 class="text-2xl font-bold text-blue-600 mb-1">Account Pending Verification</h2>
                <p class="text-sm text-blue-600/80">
                    Your account is pending admin verification. You will receive an email notification once your account has been approved by the administrator.
                </p>
            </div>

            <!-- Buttons -->
            <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 bg-[#D2A940] hover:bg-[#D2A940]/90 text-white font-semibold rounded-lg shadow-sm transition text-center">
                        ← Log Out
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="text-center text-xs text-blue-600/70 mt-6 border-t border-[#D2A940]/30 pt-4">
                <p>© {{ date('Y') }} SpenSys Enrollment System — Nabua National High School</p>
            </div>
        </div>
    </div>
</x-guest-layout>