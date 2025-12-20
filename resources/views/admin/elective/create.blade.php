@extends('layouts.app')

@section('content')
    <!-- Alpine.js (from CDN), only include if not already loaded in layout -->
    <script src="https://unpkg.com/alpinejs" defer></script>

    <!-- Alpine component definition: this must be defined BEFORE it's used! -->
    <script>
        function electiveForm({
            tracks,
            allClusters,
            allElectives,
            old
        }) {
            return {
                // Initial full lists provided by PHP
                tracks: tracks,
                allClusters: allClusters,

                // These are the _visible_ clusters, filtered by track
                clusters: [],

                allElectives: allElectives,
                filteredPrereqs: [],

                // Inputs
                prerequisites: Array.isArray(old.prerequisites) ?
                    old.prerequisites.map(Number) :
                    [],
                trackId: old.track_id || '',
                clusterId: old.cluster_id || '',
                prereqSearch: '',

                initialize() {
                    this.updateClusters();
                    this.filterPrereqs();
                },

                updateClustersAndPrereqs() {
                    this.updateClusters();
                    if (!this.clusters.find(c => String(c.id) === String(this.clusterId))) {
                        this.clusterId = '';
                    }
                    this.filterPrereqs();
                },

                updateClusters() {
                    if (!this.trackId) {
                        this.clusters = this.allClusters;
                    } else {
                        this.clusters = this.allClusters.filter(
                            c => String(c.track_id) === String(this.trackId)
                        );
                    }
                },

                filterPrereqs() {
                    this.filteredPrereqs = this.allElectives.filter(e =>
                        (!this.trackId || String(e.track_id) === String(this.trackId)) &&
                        (!this.clusterId || String(e.cluster_id) === String(this.clusterId)) &&
                        (!this.prereqSearch || e.name.toLowerCase().includes(this.prereqSearch.toLowerCase()))
                    );
                }
            }
        }
    </script>

    <!-- Pass PHP data into JavaScript for Alpine -->
    <script>
        window.electiveData = {
            tracks: @json($tracks),
            clusters: @json($clusters),
            electives: @json($electives),
        };
    </script>

    <div x-data="electiveForm({
        tracks: window.electiveData.tracks,
        allClusters: window.electiveData.clusters,
        allElectives: window.electiveData.electives,
        old: {
            track_id: '{{ old('track_id') }}',
            cluster_id: '{{ old('cluster_id') }}',
            prerequisites: @json(old('prerequisites', [])),
        }
    })" x-init="initialize()" class="max-w-2xl mx-auto px-4 py-8">
        <h2 class="text-3xl font-bold mb-8 text-center text-gray-700">Add New Elective</h2>
        <form method="POST" action="{{ route('electives.store') }}"
            class="bg-white rounded-2xl shadow-md p-8 ring-1 ring-gray-100 space-y-6">
            @csrf

            <div>
                <h3 class="text-lg font-semibold mb-6 border-b pb-2 text-blue-600 tracking-wide">Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-2">
                    <!-- Elective Name -->
                    <div>
                        <label class="block font-semibold mb-1">
                            Elective Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name"
                            class="w-full border-2 rounded px-3 py-2 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                            required value="{{ old('name') }}" autofocus>
                        @error('name')
                            <div class="mt-1 text-red-600 text-xs">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Track -->
                    <div>
                        <label class="block font-semibold mb-1">
                            Track <span class="text-red-500">*</span>
                        </label>
                        <select name="track_id"
                            class="w-full border-2 rounded px-3 py-2 focus:outline-none focus:border-blue-500" required
                            x-model="trackId" @change="updateClustersAndPrereqs()">
                            <option value="">Select Track…</option>
                            <template x-for="track in tracks" :key="track.id">
                                <option :value="track.id" x-text="track.name"></option>
                            </template>
                        </select>
                        @error('track_id')
                            <div class="mt-1 text-red-600 text-xs">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Cluster -->
                    <div>
                        <label class="block font-semibold mb-1">
                            Cluster <span class="text-red-500">*</span>
                        </label>
                        <select name="cluster_id"
                            class="w-full border-2 rounded px-3 py-2 focus:outline-none focus:border-blue-500" required
                            x-model="clusterId" @change="filterPrereqs()">
                            <option value="">Select Cluster…</option>
                            <template x-for="cluster in clusters" :key="cluster.id">
                                <option :value="cluster.id" x-text="cluster.name"></option>
                            </template>
                        </select>
                        @error('cluster_id')
                            <div class="mt-1 text-red-600 text-xs">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Academic Year -->
                    <div>
                        <label class="block font-semibold mb-1">
                            Academic Year <span class="text-red-500">*</span>
                        </label>
                        <select name="academic_year_id"
                            class="w-full border-2 rounded px-3 py-2 focus:outline-none focus:border-blue-500" required>
                            <option value="">Select Year…</option>
                            @foreach ($academicYears as $year)
                                <option value="{{ $year->id }}"
                                    {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>
                                    {{ $year->year_label }}
                                </option>
                            @endforeach
                        </select>
                        @error('academic_year_id')
                            <div class="mt-1 text-red-600 text-xs">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- PREREQUISITES -->
            <div class="pt-5 border-t">
                <h3 class="text-lg font-semibold mb-2 text-blue-600 tracking-wide">
                    Prerequisites <span class="font-normal text-gray-500 text-sm">(optional)</span>
                </h3>
                <input type="text" x-model="prereqSearch" @input="filterPrereqs()" placeholder="Search electives..."
                    class="border px-2 py-1 rounded w-full mb-2">

                <select multiple size="5" name="prerequisites[]"
                    class="w-full border-2 rounded-md px-3 py-2 bg-gray-50 focus:outline-none focus:border-blue-500">
                    <template x-for="elective in filteredPrereqs" :key="elective.id">
                        <option :value="elective.id" x-text="elective.name"
                            :selected="prerequisites.includes(Number(elective.id))">
                        </option>
                    </template>
                </select>
                <div class="flex items-center gap-2 text-gray-500 text-xs mt-2">
                    Hold <kbd class="bg-gray-100 px-1 rounded border text-gray-600">Ctrl</kbd> /
                    <kbd class="bg-gray-100 px-1 rounded border text-gray-600">Cmd</kbd> + Click to select multiple.
                </div>
                @error('prerequisites')
                    <div class="mt-1 text-red-600 text-xs">{{ $message }}</div>
                @enderror
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-end gap-4 border-t mt-8">
                <button type="submit"
                    class="w-full sm:w-auto bg-green-600 shadow text-white font-bold px-8 py-2 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-offset-2 transition">
                    Create Elective
                </button>
                <a href="{{ route('electives.index') }}"
                    class="w-full sm:w-auto px-6 py-2 rounded-lg bg-gray-100 text-gray-600 text-center hover:text-blue-700 hover:bg-gray-200 transition font-semibold">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
