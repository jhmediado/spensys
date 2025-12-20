@extends('layouts.app')

@section('content')
<div class="w-full h-full py-6 px-6 sm:px-8 lg:px-10"
     x-data="{
        showModal: false,
        clusterId: null,
        openModal(id) { this.clusterId = id; this.showModal = true },
        closeModal() { this.showModal = false; this.clusterId = null }
     }">

    {{-- Toolbar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        {{-- Academic Year Selector --}}
        <form method="GET" action="{{ route('admin.clusters.index') }}" class="flex items-center">
            <label for="academic_year_id" class="mr-2 font-semibold text-gray-700">Academic Year:</label>
            <select name="academic_year_id" id="academic_year_id" onchange="this.form.submit()"
                class="border border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                @foreach ($academicYears as $ay)
                    <option value="{{ $ay->id }}" {{ $ay->id == $selectedAcademicYearId ? 'selected' : '' }}>
                        {{ $ay->year_label }}
                    </option>
                @endforeach
            </select>
        </form>

        {{-- Create Button --}}
        <a href="{{ route('admin.clusters.create') }}"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded shadow transition">
            <svg class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" />
            </svg>
            Create New Cluster
        </a>
    </div>

    {{-- Heading --}}
    <h1 class="text-2xl font-bold text-gray-800 mb-4 text-center sm:text-left">
        Clusters for Academic Year:
        <span class="text-indigo-700 font-semibold">
            {{ $currentAcademicYear ? $currentAcademicYear->year_label : 'None' }}
        </span>
    </h1>

    {{-- Table --}}
    @if ($clusters->count())
        <div class="overflow-x-auto bg-white rounded-lg shadow border border-gray-200">
            <table class="w-full text-sm text-gray-700">
                <thead class="bg-gray-100 text-xs uppercase font-semibold text-gray-600">
                    <tr>
                        <!-- <th class="px-4 py-3 text-left w-16">ID</th> -->
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Track</th>
                        <th class="px-4 py-3 text-left">Grade Levels</th>
                        <th class="px-4 py-3 text-center w-24">Active</th>
                        <th class="px-4 py-3 text-center w-40">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($clusters as $cluster)
                        <tr class="hover:bg-gray-50 transition">
                            <!-- <td class="px-4 py-3">{{ $cluster->id }}</td> -->
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $cluster->name }}</td>
                            <td class="px-4 py-3">{{ $cluster->track ? $cluster->track->name : '—' }}</td>
                            <td class="px-4 py-3">
                                @forelse ($cluster->gradeLevels as $gl)
                                    <span class="inline-block px-2 py-1 mr-1 bg-indigo-100 text-indigo-700 text-xs rounded">
                                        G{{ $gl->grade_level }}
                                    </span>
                                @empty
                                    <span class="text-gray-400 text-xs">—</span>
                                @endforelse
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div x-data="{ active: {{ $cluster->is_active ? 'true' : 'false' }} }">
                                    <button @click="
                                        fetch('{{ route('admin.clusters.toggle', $cluster) }}', {
                                            method: 'PATCH',
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                'Accept': 'application/json',
                                                'Content-Type': 'application/json'
                                            },
                                            body: JSON.stringify({ is_active: active ? 0 : 1 })
                                        })
                                        .then(res => res.json())
                                        .then(data => active = (data.is_active == 1))
                                    "
                                    :class="active ? 'bg-green-500 hover:bg-green-600' : 'bg-red-500 hover:bg-red-600'"
                                    class="px-2 py-1 text-xs font-semibold rounded text-white transition w-12">
                                        <span x-text="active ? 'Yes' : 'No'"></span>
                                    </button>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-start space-x-3">
                                    <a href="{{ route('admin.clusters.edit', $cluster) }}"
                                        class="p-2 text-green-600 hover:text-green-800 hover:bg-green-50 rounded-full transition-all duration-200 flex items-center justify-center"
                                        title="Edit Cluster">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536M9 11l3 3L4 21H1v-3l8-8z" />
                                        </svg>
                                    </a>
                                    <button type="button" @click="openModal({{ $cluster->id }})"
                                        class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-full transition-all duration-200 flex items-center justify-center"
                                        title="Delete Cluster">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4 flex justify-center">
            {{ $clusters->links('vendor.pagination.tailwind') }}
        </div>
    @else
        <p class="text-gray-500 text-lg mt-12 text-center">No clusters found for this academic year.</p>
    @endif

    {{-- Hidden Delete Form --}}
    <form id="deleteForm" method="post" x-ref="deleteForm" style="display:none">
        @csrf
        @method('DELETE')
    </form>

    {{-- Alpine Delete Modal --}}
    <div x-show="showModal"
         x-transition
         class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-40"
         style="display:none">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-sm text-center">
            <h2 class="text-xl font-semibold mb-2 text-gray-800">Confirm Deletion</h2>
            <p class="mb-4 text-gray-600">Are you sure you want to delete this cluster?</p>
            <div class="flex justify-center gap-4">
                <button @click="closeModal" type="button"
                    class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Cancel</button>
                <button
                    @click="
                        $refs.deleteForm.action = '/admin/clusters/' + clusterId;
                        $refs.deleteForm.submit();
                    "
                    type="button" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
