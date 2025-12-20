@extends('layouts.app')

@section('content')
<div class="w-full h-full py-6 px-6 sm:px-8 lg:px-10"
     x-data="{
        showModal: false,
        subjectId: null,
        openModal(id) {
            this.subjectId = id;
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
            this.subjectId = null;
        }
     }">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Core Subjects</h1>

        <a href="{{ route('core-subjects.create') }}"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded shadow transition">
            <svg class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" />
            </svg>
            Add Core Subject
        </a>
    </div>

    {{-- 🔔 Removed old success box and replaced with toast --}}
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                showToast("{{ session('success') }}", "{{ session('toast_type', 'success') }}");
            });
        </script>
    @endif


    {{-- Info + Count --}}
    <div class="flex items-center justify-between mb-4">
        <p class="text-sm text-gray-500">
            Showing <span class="font-semibold">{{ $coreSubjects->count() }}</span>
            {{ Str::plural('subject', $coreSubjects->count()) }}
        </p>
    </div>

    {{-- Table --}}
   <div class="overflow-x-auto bg-white border border-gray-200 rounded-lg shadow">
    <table class="w-full text-sm text-gray-700">
        <thead class="bg-gray-100 text-xs font-semibold uppercase text-gray-600">
            <tr>
                <th class="px-4 py-3 text-left whitespace-nowrap">Code</th>
                <th class="px-4 py-3 text-left whitespace-nowrap">Title (English)</th>
                <th class="px-4 py-3 text-center whitespace-nowrap">Active</th>
                <th class="px-4 py-3 text-center w-40">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($coreSubjects as $subject)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-700">{{ $subject->code }}</td>
                    <td class="px-4 py-3 text-gray-900 font-medium">{{ $subject->title }}</td>
                    {{-- ✅ Active Toggle with Toast --}}
                    <td class="px-4 py-3 text-center">
                        <div x-data="{ active: {{ $subject->is_active ? 'true' : 'false' }} }">
                            <button 
                                @click="
                                    fetch('{{ route('core-subjects.toggle', $subject) }}', {
                                        method: 'PATCH',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Accept': 'application/json',
                                            'Content-Type': 'application/json'
                                        },
                                        body: JSON.stringify({ is_active: active ? 0 : 1 })
                                    })
                                    .then(res => res.json())
                                    .then(data => {
                                        active = (data.is_active == 1);
                                        showToast(
                                            active 
                                                ? 'Core subject activated successfully!' 
                                                : 'Core subject deactivated successfully!',
                                            'success'
                                        );
                                    })
                                    .catch(() => showToast('Failed to update subject status', 'error'));
                                "
                                :class="active ? 'bg-green-500 hover:bg-green-600' : 'bg-red-500 hover:bg-red-600'"
                                class="px-2 py-1 text-xs font-semibold rounded text-white transition w-12">
                                <span x-text="active ? 'Yes' : 'No'"></span>
                            </button>
                        </div>
                    </td>

                    {{-- ✅ Actions --}}
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-start space-x-3">
                            <a href="{{ route('core-subjects.edit', $subject) }}"
                                class="p-2 text-green-600 hover:text-green-800 hover:bg-green-50 rounded-full transition-all duration-200 flex items-center justify-center"
                                title="Edit Core Subject">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.232 5.232l3.536 3.536M9 11l3 3L4 21H1v-3l8-8z" />
                                </svg>
                            </a>
                            <button type="button" @click="openModal({{ $subject->id }})"
                                class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-full transition-all duration-200 flex items-center justify-center"
                                title="Delete Core Subject">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-gray-400 text-sm">
                        No core subjects found.<br>
                        <span class="text-xs text-gray-300">Start by adding your first subject.</span>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

    {{-- Pagination --}}
    <div class="mt-4 flex justify-center">
        {{ $coreSubjects->links('vendor.pagination.tailwind') }}
    </div>

    {{-- Delete Form --}}
    <form id="deleteForm" method="post" x-ref="deleteForm" style="display:none">
        @csrf
        @method('DELETE')
    </form>

    {{-- Delete Modal --}}
    <div x-show="showModal"
         x-transition
         class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-40"
         style="display:none">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-sm text-center">
            <h2 class="text-xl font-semibold mb-2 text-gray-800">Are you sure?</h2>
            <p class="mb-4 text-gray-600">This will permanently delete the subject.</p>
            <div class="flex justify-center gap-4">
                <button @click="closeModal"
                        type="button"
                        class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                    Cancel
                </button>
                <button
                    @click="
                        $refs.deleteForm.action = '/core-subjects/' + subjectId;
                        $refs.deleteForm.submit();
                    "
                    type="button"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
