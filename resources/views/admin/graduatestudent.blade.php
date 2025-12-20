@extends('layouts.app')

@section('content')
<div class="w-full space-y-2">

<!-- Header -->
<div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-lg p-3">
  <div class="flex items-center justify-between">
    <div class="flex items-center gap-2">
      <div class="bg-white/20 p-2 rounded-lg">
        <i class="bi bi-mortarboard text-white"></i>
      </div>
      <div>
        <h1 class="text-lg font-bold text-white">Graduated Students</h1>
        <p class="text-blue-100 text-xs">List of all graduated students in the system</p>
      </div>
    </div>
    <div class="text-right text-white">
      <p class="text-xs opacity-90">Total: {{ $students->total() }}</p>
      <p class="text-xs opacity-75">{{ now()->format('M j, Y') }}</p>
    </div>
  </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-3">
  <div class="flex flex-wrap items-center gap-3">
    <!-- Year Filter -->
    <form method="GET" class="flex items-center gap-2">
      <label class="text-xs font-medium text-gray-600">Year:</label>
      <select name="year" onchange="this.form.submit()" class="px-2 py-1 border border-gray-300 rounded text-xs focus:ring-2 focus:ring-blue-500">
        <option value="">All Years</option>
        @for($year = now()->year; $year >= 2020; $year--)
          <option value="{{ $year }}" @selected(request('year') == $year)>{{ $year }}</option>
        @endfor
      </select>
      @foreach(request()->except(['year', 'page']) as $key => $val)
        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
      @endforeach
    </form>

    <!-- Track Filter -->
    <form method="GET" class="flex items-center gap-2">
      <label class="text-xs font-medium text-gray-600">Track:</label>
      <select name="track" onchange="this.form.submit()" class="px-2 py-1 border border-gray-300 rounded text-xs focus:ring-2 focus:ring-blue-500">
        <option value="">All Tracks</option>
        <option value="Academic" @selected(request('track') == 'Academic')>Academic</option>
        <option value="TVL" @selected(request('track') == 'TVL')>TVL</option>
      </select>
      @foreach(request()->except(['track', 'page']) as $key => $val)
        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
      @endforeach
    </form>

    <!-- Search -->
    <form method="GET" class="flex-1">
      <div class="relative">
        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
          <i class="bi bi-search text-gray-400 text-sm"></i>
        </div>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search students..." 
               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 placeholder-gray-400">
      </div>
      @foreach(request()->except(['search', 'page']) as $key => $val)
        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
      @endforeach
    </form>
  </div>
</div>

<!-- Table -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'LRN', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-gray-700">
              LRN
              @if(request('sort') === 'LRN')
                <i class="bi bi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
              @endif
            </a>
          </th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'last_name', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-gray-700">
              Full Name
              @if(request('sort') === 'last_name')
                <i class="bi bi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
              @endif
            </a>
          </th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sex</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Track/Strand</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'updated_at', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-gray-700">
              Graduated On
              @if(request('sort') === 'updated_at')
                <i class="bi bi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
              @endif
            </a>
          </th>
          <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        @forelse ($students as $student)
        <tr class="hover:bg-gray-50">
          <td class="px-4 py-3 text-xs text-gray-900">{{ $student->LRN ?? 'N/A' }}</td>
          <td class="px-4 py-3">
            <div class="flex items-center gap-2">
              <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xs">
                {{ substr($student->first_name ?? 'N', 0, 1) }}{{ substr($student->last_name ?? 'A', 0, 1) }}
              </div>
              <div>
                <div class="text-xs font-medium text-gray-900">
                  {{ $student->last_name }}, {{ $student->first_name }} {{ $student->middle_name ?? '' }} {{ $student->suffix ?? '' }}
                </div>
              </div>
            </div>
          </td>
          <td class="px-4 py-3">
            @if($student->sex == 'Male')
              <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium">{{ $student->sex }}</span>
            @elseif($student->sex == 'Female')
              <span class="bg-pink-100 text-pink-800 px-2 py-1 rounded-full text-xs font-medium">{{ $student->sex }}</span>
            @else
              <span class="text-gray-500 text-xs">N/A</span>
            @endif
          </td>
          <td class="px-4 py-3">
            @php
              $enrollment = $student->currentEnrollment ?? $student->enrollments->first();
              $track = $enrollment?->track?->name ?? 'N/A';
              $strand = $enrollment?->cluster?->name ?? 'N/A';
            @endphp
            <div class="text-xs text-gray-900">{{ $track }}</div>
            <div class="text-xs text-gray-500">{{ $strand }}</div>
          </td>
          <td class="px-4 py-3 text-xs text-gray-500">
            {{ $student->updated_at ? \Carbon\Carbon::parse($student->updated_at)->format('M Y') : 'N/A' }}
          </td>
          <td class="px-4 py-3 text-center">
            <div class="flex items-center justify-center space-x-2">
              <!-- View Profile -->
              <a href="{{ route('admin.students.graduated.profile', $student->id) }}" 
                 class="p-1.5 text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded-full transition-all duration-200"
                 title="View Profile">
                <i class="bi bi-eye text-sm"></i>
              </a>
              
              <!-- Restore -->
              <button onclick="confirmRestore({{ $student->id }}, '{{ $student->first_name }} {{ $student->last_name }}')" 
                      class="p-1.5 text-green-600 hover:text-green-800 hover:bg-green-50 rounded-full transition-all duration-200"
                      title="Restore Student">
                <i class="bi bi-arrow-clockwise text-sm"></i>
              </button>
              
              <!-- Delete Permanently -->
              <button onclick="confirmPermanentDelete({{ $student->id }}, '{{ $student->first_name }} {{ $student->last_name }}')" 
                      class="p-1.5 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-full transition-all duration-200"
                      title="Delete Permanently">
                <i class="bi bi-trash text-sm"></i>
              </button>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="px-4 py-8 text-center">
            <div class="flex flex-col items-center">
              <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                <i class="bi bi-mortarboard text-gray-400 text-xl"></i>
              </div>
              <h3 class="text-sm font-semibold text-gray-900 mb-1">No Graduated Students</h3>
              <p class="text-xs text-gray-600">No graduated students found matching your criteria.</p>
            </div>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="bg-gray-50 px-4 py-3 border-t border-gray-200">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-3">
      <div class="text-xs text-gray-600">
        Showing {{ $students->firstItem() ?? 0 }} - {{ $students->lastItem() ?? 0 }} of {{ $students->total() ?? 0 }} results
      </div>
      <div class="flex justify-center">
        {{ $students->links('pagination::tailwind') }}
      </div>
    </div>
  </div>
</div>

</div>

<script>
function confirmRestore(id, name) {
    if (confirm(`Are you sure you want to restore ${name}? This will move the student back to the active list.`)) {
        // Create and submit restore form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/students/${id}/restore`;
        form.innerHTML = `
            @csrf
            @method('PATCH')
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function confirmPermanentDelete(id, name) {
    if (confirm(`Are you sure you want to permanently delete ${name}? This action cannot be undone and will remove all student data.`)) {
        // Create and submit permanent delete form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/students/${id}/permanent-delete`;
        form.innerHTML = `
            @csrf
            @method('DELETE')
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection