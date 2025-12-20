<header 
    class="bg-white/95 backdrop-blur-xl shadow-lg border-b border-blue-200 sticky top-0 z-30 px-4 sm:px-6 py-3 sm:py-4 flex items-center justify-between"
>

    <!-- LEFT SIDE: Logo + Title -->
    <div class="flex items-center space-x-2 sm:space-x-4">
        <!-- Hamburger Button -->
        <button 
            @click="mobileSidebarOpen = !mobileSidebarOpen"
            class="lg:hidden text-gray-700 hover:text-blue-600 focus:outline-none transition-colors duration-200 p-2"
        >
            <i class="bi bi-list text-xl sm:text-2xl" x-show="!mobileSidebarOpen"></i>
            <i class="bi bi-x text-xl sm:text-2xl" x-show="mobileSidebarOpen"></i>
        </button>

        <!-- School Logo -->
        <div class="flex items-center gap-2 sm:gap-3">
            <img 
                src="{{ asset('image/nnhslogo.png') }}" 
                alt="NNHS Logo" 
                class="h-8 w-8 sm:h-10 sm:w-10 lg:h-12 lg:w-12 rounded-lg sm:rounded-xl object-cover shadow-md border-2 border-blue-200"
            >
            <div>
                <h1 class="text-sm sm:text-base lg:text-xl font-bold text-gray-900 tracking-tight">Nabua SHS Portal</h1>
                <p class="text-xs sm:text-sm text-gray-600 font-medium hidden sm:block">Excellence in Education</p>
            </div>
        </div>
    </div>

    <!-- RIGHT SIDE: User Info + Profile -->
    <div class="flex items-center space-x-2 sm:space-x-4">
        <!-- Welcome Message -->
        <div class="hidden md:block text-right">
            @php
                $user = auth()->user();
            @endphp

            @if($user->hasRole('Teacher'))
                <div class="text-xs sm:text-sm font-semibold text-gray-900">{{ $user->employee->first_name ?? $user->email }}</div>
                <div class="text-xs text-gray-600">Teacher</div>
            @elseif($user->hasRole('Student'))
                <div class="text-xs sm:text-sm font-semibold text-gray-900">{{ $user->student->first_name ?? $user->email }}</div>
                <div class="text-xs text-gray-600">Student</div>
            @else
                <div class="text-xs sm:text-sm font-semibold text-gray-900">{{ $user->role->name }}</div>
                <div class="text-xs text-gray-600">Administrator</div>
            @endif
        </div>

        <!-- Profile Avatar -->
        <div class="relative">
            <div class="flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 rounded-xl bg-gradient-to-br from-gray-100 via-gray-200 to-gray-300 shadow-xl hover:shadow-2xl transition-all duration-300 cursor-pointer border-2 border-gray-400 hover:border-gray-500 ring-2 ring-gray-300 hover:ring-gray-400">
                <i class="bi bi-person-fill text-black text-lg sm:text-xl lg:text-2xl"></i>
            </div>
            <!-- Enhanced Online Status Indicator -->
            <div class="absolute -bottom-0.5 -right-0.5 w-4 h-4 sm:w-5 sm:h-5 lg:w-6 lg:h-6 bg-green-400 border-3 border-white rounded-full shadow-lg animate-pulse">
                <div class="absolute inset-1 bg-green-500 rounded-full"></div>
            </div>
        </div>
    </div>
</header>