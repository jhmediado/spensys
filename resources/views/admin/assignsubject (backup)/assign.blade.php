@extends('layouts.app')

@section('content')
    <div class="container mx-auto mt-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Subjects</h1>
        @if (session('success'))
            <div class="mb-4 text-green-700 bg-green-100 border border-green-300 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- SUBJECT SEARCH BAR - ADDED -->
        <div class="mb-6 flex items-center">
            <input type="text" id="subjectSearch" onkeyup="filterSubjects()"
                class="w-full max-w-md px-4 py-2 border rounded-xl shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none"
                placeholder="Search for a subject by name or code..." aria-label="Search subjects" />
        </div>
        <!-- END SUBJECT SEARCH BAR -->

        <div class="grid gap-7 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3" id="subjectsGrid">
            @foreach ($subjects as $subject)
                <div class="bg-white border border-gray-200 rounded-2xl shadow-lg p-7 flex flex-col h-full hover:shadow-2xl transition duration-200 group transform hover:-translate-y-1 subject-row"
                    data-search="{{ strtolower($subject->name . ' ' . $subject->code) }}">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <div class="font-bold text-lg text-gray-900 mb-1">{{ $subject->name }}</div>
                            <div class="text-blue-500 mb-4 text-sm font-medium tracking-wider uppercase">
                                {{ $subject->code }}
                            </div>
                        </div>
                        <button
                            onclick="openAssignModal({{ $subject->id }}, '{{ addslashes($subject->name) }}', '{{ $subject->code }}')"
                            class="flex items-center gap-2 px-5 py-2 rounded-full bg-blue-600 text-white shadow-lg hover:bg-blue-700 hover:shadow-xl transition-all duration-150 focus:ring-2 focus:ring-blue-400 focus:outline-none font-semibold text-base"
                            aria-label="Assign Teachers" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Assign
                        </button>
                    </div>
                    @if ($subject->employees->count())
                        <div>
                            <div class="text-xs text-gray-500 uppercase font-semibold tracking-wide mb-1">Current Teachers
                            </div>
                            <ul class="flex flex-col gap-1 mt-1">
                                @foreach ($subject->employees as $teacher)
                                    <li class="flex items-center space-x-2">
                                        <span
                                            class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-700 text-sm font-bold">
                                            {{ mb_substr($teacher->first_name, 0, 1) }}{{ mb_substr($teacher->last_name, 0, 1) }}
                                        </span>
                                        <span class="font-medium text-gray-800">{{ $teacher->first_name }}
                                            {{ $teacher->last_name }}</span>
                                        <span
                                            class="bg-gray-200 text-gray-600 px-2 py-0.5 rounded-full text-xs ml-1 font-mono">{{ $teacher->employee_code }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <div class="mt-4 text-xs italic text-gray-400">No teachers assigned.</div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- MODAL PLACEHOLDER --}}
        <div id="assignTeacherModalPortal"></div>
    </div>

    <script>
        // SUBJECT SEARCH BAR JS - ADDED
        function filterSubjects() {
            var input = document.getElementById('subjectSearch');
            var filter = input.value.toLowerCase();
            var rows = document.querySelectorAll('.subject-row');
            rows.forEach(function(row) {
                var searchData = row.getAttribute('data-search');
                if (searchData.includes(filter)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        // Modal JS (your original untouched code)
        function openAssignModal(subjectId, subjectName, subjectCode) {
            preventBodyScroll(true);

            const portal = document.getElementById('assignTeacherModalPortal');
            portal.innerHTML = `
        <div id="assignTeacherModal"
             class="fixed inset-0 z-50 flex items-center justify-center"
             style="background:rgba(0,0,0,0.45)">
            <div class="relative bg-white w-[96%] max-w-lg mx-auto p-6 rounded-2xl shadow-2xl transform transition-all duration-300 scale-95 opacity-0 translate-y-8"
                 id="modalContent">
                <div class="flex items-center justify-center h-32">
                    <div class="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-blue-600"></div>
                </div>
            </div>
        </div>
    `;
            // Fetch modal content from server
            fetch(`/admin/teacher-subjects/${subjectId}/assign`)
                .then(response => response.text())
                .then(html => {
                    portal.innerHTML = html;
                    setTimeout(() => {
                        // Animate modal in
                        let box = document.getElementById('modalContent');
                        if (box) {
                            box.classList.remove('scale-95', 'opacity-0', 'translate-y-8');
                            box.classList.add('scale-100', 'opacity-100', 'translate-y-0');
                        }
                        // Focus trap for accessibility
                        trapFocusInModal();
                    }, 20);

                    // Esc to close
                    document.addEventListener('keydown', escToCloseHandler);
                });
        }

        // Trap tab key focus inside the modal
        function trapFocusInModal() {
            const modal = document.getElementById('assignTeacherModal');
            if (!modal) return;

            const focusable = modal.querySelectorAll(
                'button, [href], select, textarea, input:not([type=hidden]), [tabindex]:not([tabindex="-1"])');
            if (focusable.length) {
                // Focus first element
                focusable[0].focus();

                // Trap focus in modal
                modal.onkeydown = function(e) {
                    if (e.key === "Tab") {
                        let first = focusable[0];
                        let last = focusable[focusable.length - 1];
                        if (e.shiftKey) { // backwards
                            if (document.activeElement === first) {
                                e.preventDefault();
                                last.focus();
                            }
                        } else { // forwards
                            if (document.activeElement === last) {
                                e.preventDefault();
                                first.focus();
                            }
                        }
                    }
                };
            }
        }

        // Remove scroll lock and events on close
        function closeAssignModal() {
            let portal = document.getElementById('assignTeacherModalPortal');
            let box = document.getElementById('modalContent');
            if (box) {
                box.classList.remove('scale-100', 'opacity-100', 'translate-y-0');
                box.classList.add('scale-95', 'opacity-0', 'translate-y-8');
                setTimeout(() => {
                    portal.innerHTML = '';
                    preventBodyScroll(false);
                    document.removeEventListener('keydown', escToCloseHandler);
                }, 250);
            } else {
                portal.innerHTML = '';
                preventBodyScroll(false);
                document.removeEventListener('keydown', escToCloseHandler);
            }
        }

        // Handle Escape key for closing modal
        function escToCloseHandler(e) {
            if (e.key === 'Escape') {
                closeAssignModal();
            }
        }

        function preventBodyScroll(flag) {
            document.body.style.overflow = flag ? 'hidden' : '';
        }

        // Loading animation on modal form submit
        function modalLoadingState(form) {
            let submitBtn = document.getElementById('submitAssignBtn');
            let spinner = document.getElementById('modalLoadingSpinner');
            if (submitBtn && spinner) {
                submitBtn.disabled = true;
                spinner.classList.remove('hidden');
            }
        }

        window.filterTeachers = function() {
            var search = document.getElementById('teacherSearch');
            if (!search) return;
            var searchValue = search.value.toLowerCase();
            document.querySelectorAll('#teachersCheckboxList .teacher-row').forEach(function(row) {
                var content = row.textContent.toLowerCase();
                if (content.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
@endsection
