@extends('layouts.app')

@section('content')
<div class="space-y-4">

     <!-- Dashboard Header -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-lg shadow-lg p-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-0">
            <div class="flex items-center gap-2">
                <div class="bg-white/20 p-2 rounded-lg">
                    <i class="bi bi-file-earmark-text text-white"></i>
                </div>
                <div>
                    <h1 class="text-base sm:text-lg font-bold text-white">Rejected Students</h1>
                    <p class="text-blue-100 text-xs">Student whose enrollment requests were rejected</p>
                </div>
            </div>
            <div class="text-left sm:text-right text-white">
                <p class="text-xs opacity-90">{{ now()->format('M j, Y') }}</p>
                <p class="text-xs opacity-75">{{ now()->format('g:i A') }}</p>
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded">
            {{ session('error') }}
        </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-lg shadow border overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-3 py-2 text-left">Student</th>
                    <th class="px-3 py-2 text-left">LRN</th>
                    <th class="px-3 py-2 text-left">Track / Cluster</th>
                    <th class="px-3 py-2 text-left">Rejected At</th>
                    <th class="px-3 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($students as $student)
                    <tr class="hover:bg-red-50">
                        <td class="px-3 py-2">
                            {{ $student->last_name }}, {{ $student->first_name }}
                        </td>
                        <td class="px-3 py-2">
                            {{ $student->LRN ?? '-' }}
                        </td>
                        @php
                            $enrollment =
                                $student->currentEnrollment
                                ?? $student->enrollments->sortByDesc('created_at')->first();

                            $trackName = $enrollment?->track?->name ?? '—';
                            $clusterName = $enrollment?->cluster?->name ?? '—';
                        @endphp

                        <td>
                            <div class="text-xs font-medium text-gray-900">{{ $trackName }}</div>
                            <div class="text-xs text-gray-500">{{ $clusterName }}</div>
                        </td>

                        <td class="px-3 py-2">
                            {{ $student->updated_at->format('M d, Y') }}
                        </td>
                       <td class="px-3 py-2 text-center">
                            {{-- Restore --}}
                            <button type="button"
                                onclick="openRestoreModal('{{ route('admin.rejected.restore', $student) }}')"
                                class="px-3 py-1 text-xs bg-yellow-500 hover:bg-yellow-600 text-white rounded">
                                Restore
                            </button>

                            {{-- View --}}
                            <a href="{{ route('admin.enrollment.profile', $student->id) }}"
                            class="px-3 py-1 text-xs bg-blue-500 hover:bg-blue-600 text-white rounded ml-1">
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-400">
                            No rejected students found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="flex justify-between items-center">
        <div class="text-sm text-gray-600">
            Showing {{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }}
            of {{ $students->total() }}
        </div>
        {{ $students->links('pagination::tailwind') }}
    </div>

</div>

<!-- Restore Confirmation Modal -->
<div id="restoreModal"
    class="hidden fixed inset-0 bg-gray-900/70 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-5 w-full max-w-sm">

        <h2 class="text-lg font-semibold text-gray-800 mb-2">
            Restore Enrollment
        </h2>

        <p class="text-sm text-gray-600 mb-4">
            Move this student back to <strong>Pending</strong> status?
        </p>

        <form id="restoreForm" method="POST">
            @csrf
            @method('PATCH')

            <div class="flex justify-end gap-3">
                <button type="button"
                    onclick="closeRestoreModal()"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg">
                    Cancel
                </button>

                <button type="submit"
                    class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg shadow">
                    Restore
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

<script>
    function openRestoreModal(actionUrl) {
        const modal = document.getElementById('restoreModal');
        const form = document.getElementById('restoreForm');

        form.action = actionUrl;
        modal.classList.remove('hidden');
    }

    function closeRestoreModal() {
        document.getElementById('restoreModal').classList.add('hidden');
    }
</script>
