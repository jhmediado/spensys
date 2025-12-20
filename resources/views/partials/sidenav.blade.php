<aside 
    class="flex flex-col min-h-screen bg-slate-900 border-r border-blue-200
           w-full lg:w-72 xl:w-80 p-6 text-white font-inter
           fixed lg:static top-0 left-0 z-40
           overflow-y-auto overflow-x-hidden shadow-2xl
           transition-all duration-300 ease-in-out box-border
           [scrollbar-width:none] [-ms-overflow-style:none]"
    id="sidebar"
>

    {{-- Close Button (Mobile Only) --}}
    <div class="lg:hidden flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS Logo" class="w-8 h-8 rounded-full object-cover">
            <span class="text-white font-semibold">Menu</span>
        </div>
        <button 
            @click="mobileSidebarOpen = false"
            class="w-8 h-8 bg-slate-800 hover:bg-slate-700 rounded-full flex items-center justify-center text-white transition-colors"
        >
            <i class="bi bi-x text-lg"></i>
        </button>
    </div>

    {{-- Brand Section --}}
    <div class="flex flex-col items-center text-center space-y-4 mb-8 flex-shrink-0">
        <div class="relative">
            <img src="{{ asset('image/nnhslogo.png') }}" alt="NNHS Logo"
                class="h-16 lg:h-20 w-16 lg:w-20 rounded-full border-4 border-blue-400/50 shadow-xl object-cover ring-2 ring-blue-400/30">
        </div>
        <div>
            <h2 class="font-display text-xl lg:text-2xl font-bold text-white tracking-wide">SPENSYS</h2>
            <p class="text-blue-400 text-xs lg:text-sm font-medium">Nabua NHS Portal</p>
        </div>
    </div>

    <div class="w-full h-px bg-gradient-to-r from-transparent via-blue-400/50 to-transparent mb-6"></div>

    @php
        $isCurrent = function($routes) {
            $routes = is_array($routes) ? $routes : [$routes];
            foreach($routes as $route) {
                if(request()->routeIs($route)) {
                    return 'bg-blue-600 text-white shadow-lg';
                }
            }
            return 'hover:bg-blue-600/20 hover:text-blue-300 transition-all duration-200';
        };
    @endphp

    {{-- ADMIN SIDEBAR --}}
    @if (auth()->check() && auth()->user()->role->name === 'admin')
    <ul class="space-y-1 text-sm font-medium leading-relaxed flex-1 overflow-y-auto px-4 lg:px-0">

        {{-- Dashboard --}}
        <li>
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-4 px-4 py-3 rounded-xl {{ $isCurrent(['admin.dashboard']) }}">
                <div class="w-8 h-8 bg-blue-100/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-speedometer2 text-blue-400"></i>
                </div>
                <span>Dashboard</span>
            </a>
        </li>

        {{-- User Management --}}
        <li x-data="{ open: true }">
            <button @click="open = !open"
                class="flex justify-between items-center w-full px-4 py-2.5 rounded-xl hover:bg-blue-600/20 transition-all duration-200">
                <span class="flex items-center gap-3 text-sm font-medium">
                    <div class="w-7 h-7 bg-purple-100/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-people text-purple-400 text-sm"></i>
                    </div>
                    <span>User Manage</span>
                </span>
                <i class="bi bi-chevron-right transition-transform duration-200" :class="open ? 'rotate-90' : ''"></i>
            </button>

            <ul x-show="open" x-transition class="pl-8 mt-2 space-y-1 text-xs border-l border-blue-400/20 ml-4">
                <div class="border-t border-blue-400/20 pt-2 mt-2">
                    <p class="text-xs uppercase tracking-wide text-blue-300 mb-2 font-semibold px-2">Faculty</p>
                </div>
                <li><a href="{{ route('admin.teachers.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['admin.teachers.*']) }}"><i class="bi bi-clipboard-data text-xs"></i> All Teachers</a></li>
                <li><a href="{{ route('teacher-subject-assignments.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['teacher-subject-assignments.*']) }}"><i class="bi bi-journal-text text-xs"></i> Assign Subjects</a></li>
                <li><a href="{{ route('schedule.builder.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['schedule.builder.*']) }}"><i class="bi bi-calendar-week text-xs"></i> Teaching Schedule</a></li>

                <div class="border-t border-blue-400/20 pt-2 mt-3">
                    <p class="text-xs uppercase tracking-wide text-blue-300 mb-2 font-semibold px-2">Students</p>
                </div>
                <li><a href="{{ route('admin.students.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['admin.students.index']) }}"><i class="bi bi-mortarboard text-xs"></i> All Students</a></li>
                <li><a href="{{ route('admin.enrollment.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['admin.enrollment.*']) }}"><i class="bi-file-earmark-text text-xs"></i> Enrollment Requests</a></li>
                <li><a href="{{ route('admin.rejected.index') }}"class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['admin.rejected.*']) }}"><i class="bi bi-x-circle text-xs"></i>Rejected Students</a></li>
                <li><a href="{{ route('admin.students.archived') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['admin.students.archived']) }}"><i class="bi bi-archive text-xs"></i> Graduated Students</a></li>
                
                <div class="border-t border-blue-400/20 pt-2 mt-3">
                    <p class="text-xs uppercase tracking-wide text-blue-300 mb-2 font-semibold px-2">Verification</p>
                </div>
                <li><a href="{{ route('admin.users.verification') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['admin.users.verification']) }}"><i class="bi bi-shield-check text-xs"></i> Verify Users</a></li>
            </ul>
        </li>

        {{-- SHS Management --}}
        <li x-data="{ open: true }">
            <button @click="open = !open"
                class="flex justify-between items-center w-full px-4 py-2.5 rounded-xl hover:bg-blue-600/20 transition-all duration-200">
                <span class="flex items-center gap-3 text-sm font-medium">
                    <div class="w-7 h-7 bg-green-100/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-mortarboard text-green-400 text-sm"></i>
                    </div>
                    <span>SHS Manage</span>
                </span>
                <i class="bi bi-chevron-right transition-transform duration-200" :class="open ? 'rotate-90' : ''"></i>
            </button>

            <ul x-show="open" x-transition class="pl-8 mt-2 space-y-1 text-xs border-l border-blue-400/20 ml-4">
                <div class="border-t border-blue-400/20 pt-2 mt-2">
                    <p class="text-xs uppercase tracking-wide text-blue-300 mb-2 font-semibold px-2">Academic Setup</p>
                </div>
                <li><a href="{{ route('admin.academicyear.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['admin.academicyear.index']) }}"><i class="bi bi-calendar-event text-xs"></i> Academic Year</a></li>
                
                <div class="border-t border-blue-400/20 pt-2 mt-3">
                    <p class="text-xs uppercase tracking-wide text-blue-300 mb-2 font-semibold px-2">Sectioning</p>
                </div>
                <li><a href="{{ route('admin.sectioning.grade.view', ['gradeLevel'=>11]) }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['admin.sectioning.grade.view']) }}"><i class="bi bi-folder text-xs"></i> Grade 11</a></li>
                <li><a href="{{ route('admin.sectioning.grade.view', ['gradeLevel'=>12]) }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['admin.sectioning.grade.view']) }}"><i class="bi bi-folder text-xs"></i> Grade 12</a></li>
                <li><a href="{{ route('sectionsubjectassign.sectionsubjectassign.sections.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['sectionsubjectassign.sectionsubjectassign.sections.index']) }}"><i class="bi bi-puzzle text-xs"></i> Subject Allocation</a></li>

                <div class="border-t border-blue-400/20 pt-2 mt-3">
                    <p class="text-xs uppercase tracking-wide text-blue-300 mb-2 font-semibold px-2">Curriculum</p>
                </div>
                <li><a href="{{ route('admin.tracks.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['admin.tracks.index']) }}"><i class="bi bi-compass text-xs"></i> Track</a></li>
                <li><a href="{{ route('admin.clusters.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['admin.clusters.index']) }}"><i class="bi bi-building text-xs"></i> Clusters</a></li>
                <li><a href="{{ route('core-subjects.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['core-subjects.index']) }}"><i class="bi bi-book text-xs"></i> Core Subjects</a></li>
                <li><a href="{{ route('electives.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['electives.index']) }}"><i class="bi bi-book-half text-xs"></i> Electives</a></li>
                <li><a href="{{ route('assigned-subjects.index') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-md text-xs {{ $isCurrent(['assigned-subjects.index']) }}"><i class="bi bi-puzzle text-xs"></i> Assign to Clusters</a></li>
            </ul>
        </li>
    </ul>

    {{-- TEACHER SIDEBAR --}}
    @elseif(auth()->check() && auth()->user()->role->name === 'teacher')   
    <ul class="space-y-1 text-sm font-medium leading-relaxed flex-1">

        {{-- Dashboard --}}
        <li>
            <a href="{{ route('teacher.dashboard') }}"
                class="flex items-center gap-3 px-4 py-2.5 rounded-xl {{ request()->routeIs('teacher.dashboard') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-blue-600/20 hover:text-blue-300' }}">
                <div class="w-7 h-7 bg-blue-100/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-speedometer2 text-blue-400 text-sm"></i>
                </div>
                <span>Dashboard</span>
            </a>
        </li>

        {{-- My Schedule --}}
        <li>
            <a href="{{ route('teacher.schedule') }}"
                class="flex items-center gap-3 px-4 py-2.5 rounded-xl {{ request()->routeIs('teacher.schedule') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-blue-600/20 hover:text-blue-300' }}">
                <div class="w-7 h-7 bg-green-100/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-calendar-week text-green-400 text-sm"></i>
                </div>
                <span>My Schedule</span>
            </a>
        </li>

        {{-- Advisory Section --}}
        <li x-data="{ open: {{ request()->routeIs('teacher.advisory-list', 'teacher.consolidated-grades') ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="flex justify-between items-center w-full px-4 py-3 rounded-xl hover:bg-blue-600/20 transition-all duration-200">
                <span class="flex items-center gap-4 text-base font-medium">
                    <div class="w-8 h-8 bg-purple-100/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-file-earmark-text text-purple-400"></i>
                    </div>
                    <span>Advisory</span>
                </span>
                <i class="bi bi-chevron-right transition-transform duration-200" :class="open ? 'rotate-90' : ''"></i>
            </button>

            <ul x-show="open" x-transition x-cloak class="pl-12 mt-2 space-y-1 text-sm">
                @php
                    $isAdviser = \App\Models\Section::where('adviser_id', auth()->user()->employee->id ?? null)->exists();
                @endphp

                @if($isAdviser)
                    <li>
                        <a href="{{ route('teacher.advisory-list') }}"
                            class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('teacher.advisory-list') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-blue-600/20' }}">
                            <i class="bi bi-people text-xs"></i> Advisory Students
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('teacher.consolidated-grades') }}"
                            class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('teacher.consolidated-grades') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-blue-600/20' }}">
                            <i class="bi bi-bar-chart text-xs"></i> Consolidated Grades
                        </a>
                    </li>
                @else
                    <li class="text-gray-400 italic pl-2 text-sm">You are not assigned as an adviser.</li>
                @endif
            </ul>
        </li>

        {{-- Grading --}}
        <li x-data="{ open: {{ request()->routeIs('teacher.gradeinput.sections') ? 'true' : 'false' }} }">
            <button @click="open = !open"
                class="flex justify-between items-center w-full px-4 py-3 rounded-xl hover:bg-blue-600/20 transition-all duration-200">
                <span class="flex items-center gap-4 text-base font-medium">
                    <div class="w-8 h-8 bg-orange-100/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-calculator text-orange-400"></i>
                    </div>
                    <span>Grading</span>
                </span>
                <i class="bi bi-chevron-right transition-transform duration-200" :class="open ? 'rotate-90' : ''"></i>
            </button>

            <ul x-show="open" x-transition x-cloak class="pl-12 mt-2 space-y-1 text-sm">
                <li>
                    <a href="{{ route('teacher.gradeinput.sections') }}"
                        class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('teacher.gradeinput.sections') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-blue-600/20' }}">
                        <i class="bi bi-calculator text-xs"></i> Class Grades
                    </a>
                </li>
            </ul>
        </li>
    </ul>

    {{-- STUDENT SIDEBAR --}}
    @elseif(auth()->check() && auth()->user()->role->name === 'student')

    @php
        $student = auth()->user()->student;
        $isEnrolled = $student->is_passed ?? false;
    @endphp
    
    <ul class="space-y-1 text-sm font-medium leading-relaxed flex-1">

        {{-- Dashboard --}}
        <li>
            <a href="{{ $isEnrolled ? route('student.dashboard') : '#' }}"
            class="flex items-center gap-3 px-4 py-2.5 rounded-xl 
            {{ request()->routeIs('student.dashboard') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-blue-600/20 hover:text-blue-300' }}
            {{ !$isEnrolled ? 'opacity-50 cursor-not-allowed' : '' }}">
                <div class="w-7 h-7 bg-blue-100/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-speedometer2 text-blue-400 text-sm"></i>
                </div>
                <span>Dashboard</span>
                @if(!$isEnrolled)
                    <i class="bi bi-lock ml-auto text-gray-400"></i>
                @endif
            </a>
        </li>

        {{-- My Profile --}}
        <li>
            <a href="/student/profiling"
            class="flex items-center gap-3 px-4 py-2.5 rounded-xl 
            {{ request()->is('student/profiling') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-blue-600/20 hover:text-blue-300' }}">
                <div class="w-7 h-7 bg-purple-100/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-person text-purple-400 text-sm"></i>
                </div>
                <span>My Profile</span>
            </a>
        </li>

        {{-- My Subjects --}}
        <li x-data="{ open: {{ request()->routeIs('student.my-subjects') ? 'true' : 'false' }} }">
            <button @click="open = !open"
                    class="flex justify-between items-center w-full px-4 py-2.5 rounded-xl 
                    {{ !$isEnrolled ? 'opacity-50 cursor-not-allowed' : 'hover:bg-blue-600/20' }} transition-all duration-200"
                    {{ !$isEnrolled ? 'disabled' : '' }}>
                <span class="flex items-center gap-3 text-sm font-medium">
                    <div class="w-7 h-7 bg-green-100/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-book text-green-400 text-sm"></i>
                    </div>
                    <span>My Subjects</span>
                </span>
                <i class="bi bi-chevron-right transition-transform duration-200" :class="open ? 'rotate-90' : ''"></i>
            </button>

            <ul x-show="open" x-transition x-cloak class="pl-12 mt-2 space-y-1 text-sm">
                <li>
                    <a href="{{ $isEnrolled ? route('student.my-subjects') : '#' }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg 
                    {{ request()->routeIs('student.my-subjects') ? 'bg-blue-600 text-white shadow-lg' : 'hover:bg-blue-600/20' }}
                    {{ !$isEnrolled ? 'opacity-50 cursor-not-allowed' : '' }}">
                        <i class="bi bi-book text-xs"></i> All Subjects
                        @if(!$isEnrolled) <i class="bi bi-lock ml-1 text-gray-400 text-xs"></i> @endif
                    </a>    
                </li>
                <li>
                    <a href="{{ $isEnrolled ? route('student.schedule.show') : '#' }}"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg 
                    {{ !$isEnrolled ? 'opacity-50 cursor-not-allowed' : 'hover:bg-blue-600/20' }}">
                    <i class="bi bi-calendar-week text-xs"></i> Schedules
                    @if(!$isEnrolled) <i class="bi bi-lock ml-1 text-gray-400 text-xs"></i> @endif
                    </a>
                </li>
            </ul>
        </li>

        {{-- Awards --}}
        <li>
            <a href="{{ $isEnrolled ? route('student.student_awards.index') : '#' }}"
            class="flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-blue-600/20 transition-all duration-200
            {{ !$isEnrolled ? 'opacity-50 cursor-not-allowed' : '' }}">
                <div class="w-7 h-7 bg-yellow-100/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-award text-yellow-400 text-sm"></i>
                </div>
                <span>Awards</span>
                @if(!$isEnrolled)
                    <i class="bi bi-lock ml-auto text-gray-400"></i>
                @endif
            </a>
        </li>

    </ul>

    @endif

    {{-- Settings + Logout --}}
    <div class="mt-auto pt-6 border-t border-blue-400/30 space-y-2 flex-shrink-0">
        @if(auth()->check() && auth()->user()->role->name === 'admin')
            <a href="{{ route('settings.index') }}"
            class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-blue-600/20 transition-all duration-200">
                <div class="w-8 h-8 bg-gray-100/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-gear text-gray-400"></i>
                </div>
                <span>Settings</span>
            </a>
        @else
            <a href="{{ auth()->check() && auth()->user()->role->name === 'student' ? '/student/settings' : route('profile.edit') }}"
            class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-blue-600/20 transition-all duration-200">
                <div class="w-8 h-8 bg-gray-100/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-gear text-gray-400"></i>
                </div>
                <span>Settings</span>
            </a>
        @endif

        <form action="{{ route('logout') }}" method="POST" onsubmit="handleLogout(event)">
            @csrf
            <button type="submit"
                class="flex items-center gap-4 px-4 py-3 rounded-xl hover:bg-red-600/20 text-red-400 hover:text-red-300 transition-all duration-200 w-full">
                <div class="w-8 h-8 bg-red-100/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-box-arrow-right text-red-400"></i>
                </div>
                <span>Logout</span>
            </button>
        </form>
        
        <script>
        function handleLogout(event) {
            event.preventDefault();
            
            // Try the normal logout first
            fetch('{{ route('logout') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({})
            }).then(response => {
                if (response.ok) {
                    window.location.href = '/';
                } else {
                    // Fallback: try simple logout
                    return fetch('/logout-simple', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                        }
                    });
                }
            }).then(response => {
                window.location.href = '/';
            }).catch(error => {
                // Final fallback: just redirect
                console.error('Logout error:', error);
                window.location.href = '/';
            });
        }
        </script>
    </div>
</aside>