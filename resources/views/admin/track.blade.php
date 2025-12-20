@extends('layouts.app')

@section('content')
<div class="w-full h-full py-6 px-6 sm:px-8 lg:px-10"
     x-data="{
        showModal: false,
        showCreateModal: false,
        showEditModal: false,
        trackId: null,
        trackName: '',
        openModal(id) { this.trackId = id; this.showModal = true },
        closeModal() { this.showModal = false; this.trackId = null },
        openEditModal(id, name) { this.trackId = id; this.trackName = name; this.showEditModal = true },
        closeEditModal() { this.showEditModal = false; this.trackId = null; this.trackName = '' }
     }">

    {{-- Toolbar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">TRACKS</h1>
        
        {{-- Create Button --}}
        <button @click="showCreateModal = true"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded shadow transition">
            <svg class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" />
            </svg>
            Add New Track
        </button>
    </div>

    @if (session('success'))
        <div class="mb-4 text-green-700 bg-green-100 border border-green-300 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Table --}}
    @if ($academictrack->count())
        <div class="overflow-x-auto bg-white rounded-lg shadow border border-gray-200">
            <table class="w-full text-sm text-gray-700">
                <thead class="bg-gray-100 text-xs uppercase font-semibold text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left w-16">ID</th>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-center w-40">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($academictrack as $track)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3">{{ $track->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $track->name }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center space-x-3">
                                    <button @click="openEditModal({{ $track->id }}, '{{ $track->name }}')"
                                        class="p-2 text-green-600 hover:text-green-800 hover:bg-green-50 rounded-full transition-all duration-200 flex items-center justify-center"
                                        title="Edit Track">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536M9 11l3 3L4 21H1v-3l8-8z" />
                                        </svg>
                                    </button>
                                    <button type="button" @click="openModal({{ $track->id }})"
                                        class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-full transition-all duration-200 flex items-center justify-center"
                                        title="Delete Track">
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
    @else
        <p class="text-gray-500 text-lg mt-12 text-center">No tracks found.</p>
    @endif

    {{-- Hidden Delete Form --}}
    <form id="deleteForm" method="post" x-ref="deleteForm" style="display:none">
        @csrf
        @method('DELETE')
    </form>

    {{-- Create Modal --}}
    <div x-show="showCreateModal" x-transition class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-40" style="display:none">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Add New Track</h2>
            <form action="{{ route('admin.tracks.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Track Name</label>
                    <input type="text" name="name" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex justify-end gap-4">
                    <button @click="showCreateModal = false" type="button" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Create</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="showEditModal" x-transition class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-40" style="display:none">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Edit Track</h2>
            <form :action="'{{ url('admin/tracks') }}/' + trackId" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Track Name</label>
                    <input type="text" name="name" :value="trackName" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex justify-end gap-4">
                    <button @click="closeEditModal()" type="button" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Update</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div x-show="showModal" x-transition class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-40" style="display:none">
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-sm text-center">
            <h2 class="text-xl font-semibold mb-2 text-gray-800">Confirm Deletion</h2>
            <p class="mb-4 text-gray-600">Are you sure you want to delete this track?</p>
            <div class="flex justify-center gap-4">
                <button @click="closeModal" type="button" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Cancel</button>
                <button @click="$refs.deleteForm.action = '{{ url('admin/tracks') }}/' + trackId; $refs.deleteForm.submit();" type="button" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection
