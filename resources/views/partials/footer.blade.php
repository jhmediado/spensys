<!-- Modern Footer -->
<footer class="bg-slate-900 text-white">
    <div class="px-4 sm:px-6 py-4 sm:py-6">
        <div class="max-w-7xl mx-auto">
            <!-- Top Section -->
            <div class="flex flex-col lg:flex-row items-center justify-between mb-4 sm:mb-6 pb-3 sm:pb-4 border-b border-gray-700/50">
                <!-- Logo & School Info -->
                <div class="flex items-center gap-2 sm:gap-3 mb-3 sm:mb-4 lg:mb-0">
                    <div class="relative">
                        <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS Logo" class="w-8 sm:w-10 h-8 sm:h-10 rounded-full object-cover ring-2 ring-blue-400/50 shadow-lg">
                        <div class="absolute -top-1 -right-1 w-2 sm:w-3 h-2 sm:h-3 bg-green-500 rounded-full border-2 border-white animate-pulse"></div>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-white">Nabua National High School</h3>
                        <p class="text-blue-400 text-xs font-medium">Excellence in Education Since 1956</p>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="flex items-center gap-2 sm:gap-4 text-center">
                    <div class="bg-gray-800/50 rounded-lg px-2 sm:px-3 py-1 border border-gray-700/50">
                        <div class="text-xs sm:text-sm font-bold text-white">2,500+</div>
                        <div class="text-xs text-gray-400">Students</div>
                    </div>
                    <div class="bg-gray-800/50 rounded-lg px-2 sm:px-3 py-1 border border-gray-700/50">
                        <div class="text-xs sm:text-sm font-bold text-white">150+</div>
                        <div class="text-xs text-gray-400">Teachers</div>
                    </div>
                    <div class="bg-gray-800/50 rounded-lg px-2 sm:px-3 py-1 border border-gray-700/50">
                        <div class="text-xs sm:text-sm font-bold text-white">69</div>
                        <div class="text-xs text-gray-400">Years</div>
                    </div>
                </div>
            </div>
            
            <!-- Main Footer Content -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-4 sm:mb-6">
                <!-- About Section -->
                <div>
                    <h4 class="text-white font-semibold mb-2 sm:mb-3 flex items-center gap-2 text-sm sm:text-base">
                        <i class="bi bi-info-circle text-blue-400"></i>
                        About SpenSys
                    </h4>
                    <p class="text-gray-400 text-xs sm:text-sm leading-relaxed mb-2 sm:mb-3">
                        Modern enrollment system for student registration and academic management.
                    </p>
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <i class="bi bi-shield-check text-green-400"></i>
                        <span>Secure & Reliable</span>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-semibold mb-2 sm:mb-3 flex items-center gap-2 text-sm sm:text-base">
                        <i class="bi bi-link-45deg text-blue-400"></i>
                        Quick Links
                    </h4>
                    <ul class="space-y-1 sm:space-y-2">
                        @auth
                            @if(auth()->user()->role->name === 'student')
                                <li><a href="{{ route('student.dashboard') }}" class="text-gray-400 hover:text-blue-400 transition-colors text-sm flex items-center gap-2 group">
                                    <i class="bi bi-speedometer2 text-xs group-hover:translate-x-1 transition-transform"></i>Dashboard
                                </a></li>
                                <li><a href="/student/profiling" class="text-gray-400 hover:text-blue-400 transition-colors text-sm flex items-center gap-2 group">
                                    <i class="bi bi-person text-xs group-hover:translate-x-1 transition-transform"></i>My Profile
                                </a></li>
                            @elseif(auth()->user()->role->name === 'teacher')
                                <li><a href="{{ route('teacher.dashboard') }}" class="text-gray-400 hover:text-blue-400 transition-colors text-sm flex items-center gap-2 group">
                                    <i class="bi bi-speedometer2 text-xs group-hover:translate-x-1 transition-transform"></i>Dashboard
                                </a></li>
                                <li><a href="{{ route('teacher.dashboard') }}" class="text-gray-400 hover:text-blue-400 transition-colors text-sm flex items-center gap-2 group">
                                    <i class="bi bi-people text-xs group-hover:translate-x-1 transition-transform"></i>Students
                                </a></li>
                            @elseif(auth()->user()->role->name === 'admin')
                                <li><a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-blue-400 transition-colors text-sm flex items-center gap-2 group">
                                    <i class="bi bi-speedometer2 text-xs group-hover:translate-x-1 transition-transform"></i>Dashboard
                                </a></li>
                                <li><a href="{{ route('admin.students.index') }}" class="text-gray-400 hover:text-blue-400 transition-colors text-sm flex items-center gap-2 group">
                                    <i class="bi bi-people text-xs group-hover:translate-x-1 transition-transform"></i>Manage Students
                                </a></li>
                            @endif
                        @else
                            <li><a href="{{ route('landing') }}" class="text-gray-400 hover:text-blue-400 transition-colors text-sm flex items-center gap-2 group">
                                <i class="bi bi-house text-xs group-hover:translate-x-1 transition-transform"></i>Home
                            </a></li>
                            <li><a href="{{ route('auth') }}" class="text-gray-400 hover:text-blue-400 transition-colors text-sm flex items-center gap-2 group">
                                <i class="bi bi-box-arrow-in-right text-xs group-hover:translate-x-1 transition-transform"></i>Login
                            </a></li>
                        @endauth
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="text-white font-semibold mb-2 sm:mb-3 flex items-center gap-2 text-sm sm:text-base">
                        <i class="bi bi-geo-alt text-blue-400"></i>
                        Contact Info
                    </h4>
                    <div class="space-y-1 sm:space-y-2 text-xs sm:text-sm">
                        <div class="flex items-center gap-2 text-gray-400">
                            <i class="bi bi-building text-blue-400"></i>
                            <span>San Miguel, Nabua</span>
                        </div>
                        <div class="flex items-center gap-2 text-gray-400">
                            <i class="bi bi-telephone text-blue-400"></i>
                            <span>(054) 288-1234</span>
                        </div>
                        <div class="flex items-center gap-2 text-gray-400">
                            <i class="bi bi-envelope text-blue-400"></i>
                            <span class="break-all">info@nnhs.edu.ph</span>
                        </div>
                    </div>
                </div>
                
                <!-- System Info -->
                <div>
                    <h4 class="text-white font-semibold mb-2 sm:mb-3 flex items-center gap-2 text-sm sm:text-base">
                        <i class="bi bi-gear text-blue-400"></i>
                        System Info
                    </h4>
                    <div class="bg-gray-800/30 rounded-lg p-2 sm:p-3 border border-gray-700/30">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-gray-400 text-xs">Version</span>
                            <span class="text-white font-mono text-xs">v1.0.0</span>
                        </div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-gray-400 text-xs">Status</span>
                            <div class="flex items-center gap-1">
                                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                <span class="text-green-400 text-xs">Online</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-400 text-xs">Uptime</span>
                            <span class="text-blue-400 text-xs">99.9%</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Bottom Section -->
            <div class="flex flex-col md:flex-row items-center justify-between pt-3 sm:pt-4 border-t border-gray-700/50">
                <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-3 mb-3 md:mb-0">
                    <p class="text-gray-400 text-xs sm:text-sm text-center sm:text-left">
                        © {{ date('Y') }} SpenSys Enrollment System
                    </p>
                    <div class="flex items-center gap-2">
                        <div class="w-1 h-1 bg-gray-600 rounded-full hidden sm:block"></div>
                        <span class="text-gray-500 text-xs">Developed for NNHS</span>
                    </div>
                </div>
                
                <!-- Tech Stack -->
                <div class="flex items-center gap-2">
                    <span class="text-gray-500 text-xs">Powered by:</span>
                    <div class="flex items-center gap-1">
                        <div class="bg-red-500/20 text-red-400 px-1.5 sm:px-2 py-1 rounded text-xs font-mono">Laravel</div>
                        <div class="bg-blue-500/20 text-blue-400 px-1.5 sm:px-2 py-1 rounded text-xs font-mono">Tailwind</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>