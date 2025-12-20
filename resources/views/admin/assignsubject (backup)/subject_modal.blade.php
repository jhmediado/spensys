<div id="assignTeacherModal" class="fixed inset-0 z-50 flex items-center justify-center"
    style="background:rgba(0,0,0,0.45); transition: background 0.3s;" aria-modal="true" role="dialog"
    aria-labelledby="modalTitle" aria-describedby="modalDesc" tabindex="-1"
    onmousedown="if(event.target===this) closeAssignModal()">
    <div class="relative bg-white w-[96%] max-w-lg mx-auto p-6 rounded-2xl shadow-2xl transform transition-all duration-300 scale-95 opacity-0 translate-y-8"
        id="modalContent" style="transition: all 0.3s;" role="document" tabindex="0">
        {{-- Header --}}
        <button onclick="closeAssignModal()"
            class="absolute top-5 right-6 text-2xl text-gray-400 hover:text-red-500 focus:outline-none"
            aria-label="Close Modal">
            &times;
        </button>
        <h2 id="modalTitle" class="font-bold text-2xl mb-4 text-gray-800">
            Assign Teachers to <span class="text-blue-800">{{ $subject->name }}</span>
            <span class="ml-2 text-gray-400 font-normal text-base">({{ $subject->code }})</span>
        </h2>
        {{-- Body --}}
        <form action="{{ route('admin.teacher_subjects.assignTeachers', $subject->id) }}" method="POST"
            class="space-y-6 max-h-[60vh] overflow-y-auto pr-2" onsubmit="modalLoadingState(this)" id="assignForm"
            autocomplete="off">
            @csrf
            @method('PUT')

            <label for="teacherSearch" class="block text-sm font-semibold text-gray-700 mb-2">Search Teachers</label>
            <input id="teacherSearch" type="text" placeholder="Search by name or code..."
                class="w-full rounded border px-3 py-2 mb-3 text-sm focus:ring-2 focus:ring-blue-400"
                onkeyup="filterTeachers()" autocomplete="off" />

            <div id="teachersCheckboxList" class="max-h-56 overflow-y-auto space-y-2 border rounded px-2 py-2">
                @foreach ($teachers as $teacher)
                    <label class="flex items-center space-x-2 cursor-pointer teacher-row">
                        <input type="checkbox" name="employee_ids[]" value="{{ $teacher->id }}"
                            class="form-checkbox text-blue-600 rounded focus:ring-2 focus:ring-blue-500"
                            {{ $subject->employees->pluck('id')->contains($teacher->id) ? 'checked' : '' }}>
                        <span>
                            {{ $teacher->first_name }} {{ $teacher->middle_name }} {{ $teacher->last_name }}
                            <span class="text-xs text-gray-400">({{ $teacher->employee_code }})</span>
                        </span>
                    </label>
                @endforeach
            </div>
            <small class="text-gray-500">Select as many teachers as needed. You can search above.</small>

            <div class="flex items-center justify-end gap-2 sticky bottom-0 bg-white py-2">
                <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-full shadow hover:bg-blue-700 transition focus:ring-2 focus:ring-blue-500"
                    id="submitAssignBtn">
                    <span>Update</span>
                    <svg id="modalLoadingSpinner" class="hidden ml-2 w-4 h-4 text-white inline-block animate-spin"
                        viewBox="0 0 24 24">
                        <circle class="opacity-20" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4" fill="none" />
                        <path d="M4 12a8 8 0 018-8" stroke="currentColor" stroke-width="4" stroke-linecap="round" />
                    </svg>
                </button>
                <button type="button" onclick="closeAssignModal()"
                    class="px-4 py-2 text-gray-500 hover:underline transition">Cancel</button>
            </div>
        </form>
    </div>
</div>
<script>
    // Animate modal in
    setTimeout(() => {
        let box = document.getElementById('modalContent');
        if (box) {
            box.classList.remove('scale-95', 'opacity-0', 'translate-y-8');
            box.classList.add('scale-100', 'opacity-100', 'translate-y-0');
        }
        // Trap focus in modal
        if (typeof trapFocusInModal === "function") trapFocusInModal();
    }, 10);

    // // Teacher search (live filter)
    // window.filterTeachers = function filterTeachers() {
    //     var search = document.getElementById('teacherSearch');
    //     if (!search) return;
    //     var searchValue = search.value.toLowerCase();
    //     document.querySelectorAll('#teachersCheckboxList .teacher-row').forEach(function(row) {
    //         var content = row.textContent.toLowerCase();
    //         if (content.includes(searchValue)) {
    //             row.style.display = '';
    //         } else {
    //             row.style.display = 'none';
    //         }
    //     });
    // };
</script>
