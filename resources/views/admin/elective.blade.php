@extends('layouts.app')

@section('content')
    <div class="w-full h-full py-6 px-6 sm:px-8 lg:px-10">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Electives</h2>
            <a href="{{ route('electives.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition text-sm font-medium shadow">
                <svg class="w-4 h-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" />
                </svg>
                Add Elective
            </a>
        </div>

       <form id="filter-form" method="GET" action="{{ route('electives.index') }}"
    class="mb-6 flex flex-col sm:flex-row flex-wrap gap-3 items-end justi">

    {{-- Search --}}
    <div class="flex flex-col">
        <label for="search" class="text-sm font-medium text-gray-700 mb-1">Search</label>
        <input type="text" name="search" id="search" placeholder="Search electives..."
            class="border border-gray-300 rounded px-3 py-2 text-sm flex-1" value="{{ $search ?? '' }}">
    </div>

    {{-- Track --}}
    <div class="flex flex-col">
        <label for="track-select" class="text-sm font-medium text-gray-700 mb-1">Track</label>
        <select name="track_id" id="track-select" class="border border-gray-300 rounded px-3 py-2 text-sm">
            <option value="">All</option>
            @foreach ($tracks as $track)
                <option value="{{ $track->id }}" {{ $trackId == $track->id ? 'selected' : '' }}>
                    {{ $track->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Cluster (filtered per track) --}}
    <div class="flex flex-col">
        <label for="cluster-select" class="text-sm font-medium text-gray-700 mb-1">Cluster</label>
        <select name="cluster_id" id="cluster-select" class="border border-gray-300 rounded px-3 py-2 text-sm">
            <option value="">All</option>
            @foreach ($clusters as $cluster)
                <option data-track="{{ $cluster->track_id }}" value="{{ $cluster->id }}" {{ $clusterId == $cluster->id ? 'selected' : '' }}>
                    {{ $cluster->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Manual Filter Button --}}
    <div class="flex items-end">
        <button type="submit"
            class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm font-medium shadow">
            Apply Filters
        </button>
    </div>
</form>


        {{-- Success Message --}}
        <!-- @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm shadow-sm">
                {{ session('success') }}
            </div>
        @endif -->

        {{-- Table --}}
        <div class="overflow-x-auto bg-white border border-gray-200 rounded-lg shadow">
            <table class="w-full text-sm text-gray-700">
                <thead class="bg-gray-100 text-xs font-semibold uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Track</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Cluster</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Academic Year</th>
                        <th class="px-4 py-3 text-left">Prerequisites</th>
                        <th class="px-4 py-3 text-left whitespace-nowrap">Active</th>
                        <th class="px-4 py-3 text-center w-40">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($electives as $elective)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-semibold text-gray-900">{{ $elective->name }}</td>
                            <td class="px-4 py-3">{{ $elective->track->name }}</td>
                            <td class="px-4 py-3">{{ optional($elective->cluster)->name ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $elective->academicYear->year_label }}</td>
                            <td class="px-4 py-3">
                                @if ($elective->prerequisites->count())
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($elective->prerequisites as $pre)
                                            <span class="inline-block bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">
                                                {{ $pre->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div x-data="{ active: {{ $elective->is_active ? 'true' : 'false' }} }">
                                    <button 
                                        @click="
                                            fetch('{{ route('admin.electives.toggle', $elective) }}', {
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
                                                    active ? 'Elective activated successfully!' : 'Elective deactivated successfully!',
                                                    'success'
                                                );
                                            })
                                            .catch(() => showToast('Failed to update elective status', 'error'));
                                        "
                                        :class="active ? 'bg-green-500 hover:bg-green-600' : 'bg-red-500 hover:bg-red-600'"
                                        class="px-2 py-1 text-xs font-semibold rounded text-white transition w-12">
                                        <span x-text="active ? 'Yes' : 'No'"></span>
                                    </button>
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex items-center justify-start space-x-3">
                                    <a href="{{ route('electives.edit', $elective) }}"
                                        class="p-2 text-green-600 hover:text-green-800 hover:bg-green-50 rounded-full transition-all duration-200 flex items-center justify-center"
                                        title="Edit Elective">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536M9 11l3 3L4 21H1v-3l8-8z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('electives.destroy', $elective) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this elective?');"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-full transition-all duration-200 flex items-center justify-center"
                                            title="Delete Elective">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-400 text-sm">
                                No electives found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4 flex justify-center">
            {{ $electives->links('vendor.pagination.tailwind') }}
        </div>

    </div>
@endsection
@section('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // ✅ Show toast if there's a session success message
            @if (session('success'))
                showToast("{{ session('success') }}", 'success');
            @endif
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('filter-form');
            const trackSelect = document.getElementById('track-select');
            const clusterSelect = document.getElementById('cluster-select');
            const allClusterOptions = Array.from(clusterSelect.options);

            // Dynamically updates cluster dropdown based on the selected track
            function updateClusterOptions(trackId) {
                // Keep only "All" option
                clusterSelect.querySelectorAll('option[value!=""]').forEach(opt => opt.remove());

                // Add valid clusters
                allClusterOptions.forEach(opt => {
                    const clusterTrack = opt.dataset.track;
                    if (!opt.value) return; // skip 'All'
                    if (!trackId || clusterTrack === trackId) {
                        clusterSelect.appendChild(opt.cloneNode(true));
                    }
                });
            }

            // Auto‑reload when Track changes (updates clusters server‑side)
            trackSelect.addEventListener('change', function () {
                form.submit(); // reloads data so clusters align server‑side
            });

            // Auto‑reload when Cluster changes
            clusterSelect.addEventListener('change', function () {
                form.submit();
            });

            // Keep clusters aligned after load
            updateClusterOptions(trackSelect.value);
        });
    </script>
@endsection